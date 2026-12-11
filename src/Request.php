<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

use Angorb\TwinklyControl\Exception\InvalidAddressException;
use Angorb\TwinklyControl\Exception\UnexpectedResponseException;
use GuzzleHttp\Client;

final class Request
{
    public const OK = 1000;
    public const ERROR = 1102;
    private const EXPIRES_THRESHOLD = 60; // seconds before expiry to consider the token expired

    private Client $guzzleClient;
    private string $authToken = '';
    private string $challengeResponse = '';
    private int $expiresAt = 0;

    /**
     * @param string|null $challenge Challenge string to log in with; a random one is used when omitted
     */
    public function __construct(string $ip, ?string $challenge = null)
    {
        if (\false === \filter_var($ip, \FILTER_VALIDATE_IP)) {
            throw new InvalidAddressException($ip);
        }

        // create a new Guzzle client instance for HTTP requests
        $this->guzzleClient = new Client([
            'base_uri' => "http://{$ip}/xled/v1/",
        ]);

        // authenticate and store token
        $this->login($challenge);

        // verify Auth token to prepare for first request
        $this->verify();
    }

    private function login(?string $challenge = null): void
    {
        // if no challenge string is provided, create a random one
        if ($challenge === null || $challenge === '') {
            $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $challenge = \str_shuffle($chars);
        }

        $response = $this->makeRequest('login', [
            'challenge' => \base64_encode($challenge),
        ], \false);

        $this->authToken = ResponseData::string($response, 'authentication_token');
        $this->challengeResponse = ResponseData::string($response, 'challenge-response');
        
        $expiresIn = ResponseData::int($response, 'authentication_token_expires_in');
        $this->expiresAt = ($expiresIn + time()) - self::EXPIRES_THRESHOLD;
    }

    public function logout(): int
    {
        $code = $this->makeRequest('logout')['code'] ?? null;

        return \is_int($code) ? $code : self::ERROR;
    }

    public function verify(): bool
    {
        $response = $this->makeRequest('verify', [
            'challenge-response' => $this->challengeResponse,
        ]);

        return ($response['code'] ?? null) === self::OK;
    }

    /** @return array<mixed> */
    public function getDeviceDetails(): array
    {
        return $this->makeRequest('gestalt', \null, \false);
    }

    /** @return array<mixed> */
    public function getFirmwareVersion(): array
    {
        return $this->makeRequest('fw/version', \null, \false);
    }

    /** @return array<mixed> */
    public function getDeviceName(): array
    {
        return $this->makeRequest('device_name');
    }

    /** @return array<mixed> */
    public function setDeviceName(string $name): array
    {
        $name = \substr($name, 0, 32); // avoid generating an error
        return $this->makeRequest('device_name', ['name' => $name]);
    }

    /** @return array<mixed> */
    public function getTimer(): array
    {
        return $this->makeRequest('timer');
    }

    /**
     * @param int $timeOn Time of day in 24-hour time (e.g. 1545)
     * @param int $timeOff Time of day in 24-hour time (e.g. 2300)
     * @return array<mixed>
     */
    public function setTimer(int $timeOn, int $timeOff): array
    {
        return $this->makeRequest('timer', [
            'time_now' => Timer::now(),
            'time_on' => Timer::getTime($timeOn),
            'time_off' => Timer::getTime($timeOff),
        ]);
    }

    /** @return array<mixed> */
    public function disableTimer(): array
    {
        return $this->makeRequest('timer', [
            'time_now' => Timer::now(),
            'time_on' => -1,
            'time_off' => -1,
        ]);
    }

    /** @return array<mixed> */
    public function setMode(LedMode $mode): array
    {
        return $this->makeRequest('led/mode', ['mode' => $mode->value]);
    }

    /** @return array<mixed> */
    public function getBrightness(): array
    {
        return $this->makeRequest('led/out/brightness');
    }

    /** @return array<mixed> */
    public function setBrightness(int $level = 100): array
    {
        return $this->makeRequest('led/out/brightness', [
            'mode' => 'enabled',
            'value' => $level,
        ]);
    }

    /**
     * @param array<string, mixed>|null $data Sent as a JSON body with POST; GET when empty
     * @return array<mixed>
     */
    private function makeRequest(string $endpoint, ?array $data = null, bool $authenticated = \true): array
    {
        $method = 'GET';
        $options = [];

        if ($data !== null && $data !== []) {
            $method = 'POST';
            $options['json'] = $data;
        }

        if ($authenticated) {
            if (time() >= $this->expiresAt) {
                $this->login();
            }
            $options['headers'] = ['X-Auth-Token' => $this->authToken];
        }

        $response = $this->guzzleClient->request($method, $endpoint, $options);

        try {
            $decoded = \json_decode((string) $response->getBody(), \true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException("Failed to decode JSON from {$endpoint}: " . $e->getMessage(), 0, $e);
        }

        if (!\is_array($decoded)) {
            throw new UnexpectedResponseException("Expected a JSON object from {$endpoint}.");
        }

        return $decoded;
    }
}
