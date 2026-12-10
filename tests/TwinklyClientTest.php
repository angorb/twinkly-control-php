<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\LedMode;
use Angorb\TwinklyControl\Timer;
use Angorb\TwinklyControl\TwinklyClient;

class TwinklyClientTest extends DeviceTestCase
{
    private TwinklyClient $client;

    protected function setUp(): void
    {
        $this->client = new TwinklyClient(self::deviceIp());
    }

    /**
     * @param array<mixed> $response
     */
    private static function assertOk(array $response): void
    {
        self::assertSame(TwinklyClient::OK, $response['code'] ?? null);
    }

    public function testLogout(): void
    {
        self::assertSame(TwinklyClient::OK, $this->client->logout());
    }

    public function testVerify(): void
    {
        self::assertTrue($this->client->verify());
    }

    public function testGetDeviceDetails(): void
    {
        $response = $this->client->getDeviceDetails();

        self::assertOk($response);
        self::assertArrayHasKey('product_name', $response);
    }

    public function testGetFirmwareVersion(): void
    {
        $response = $this->client->getFirmwareVersion();

        self::assertOk($response);
        self::assertIsString($response['version'] ?? null);
    }

    public function testGetDeviceName(): void
    {
        $response = $this->client->getDeviceName();

        self::assertOk($response);
        self::assertIsString($response['name'] ?? null);
    }

    public function testSetDeviceName(): void
    {
        $initialName = $this->client->getDeviceName()['name'] ?? null;
        self::assertIsString($initialName);

        $testName = 'Test Name';
        try {
            self::assertOk($this->client->setDeviceName($testName));
            self::assertSame($testName, $this->client->getDeviceName()['name'] ?? null);
        } finally {
            // reset to pre-test state
            $this->client->setDeviceName($initialName);
        }
    }

    public function testGetTimer(): void
    {
        $response = $this->client->getTimer();

        self::assertCount(3, $response);
    }

    public function testSetTimer(): void
    {
        // TODO undo test effects //
        $response = $this->client->setTimer(600, 2100);

        self::assertCount(1, $response);
        self::assertOk($response);

        $timerCheck = $this->client->getTimer();
        self::assertSame(Timer::getTime(600), $timerCheck['time_on'] ?? null);
        self::assertSame(Timer::getTime(2100), $timerCheck['time_off'] ?? null);
        self::assertLessThanOrEqual(Timer::now(), $timerCheck['time_now'] ?? null);
    }

    public function testDisableTimer(): void
    {
        $response = $this->client->disableTimer();

        self::assertCount(1, $response);
        self::assertOk($response);

        $timerCheck = $this->client->getTimer();
        self::assertSame(-1, $timerCheck['time_on'] ?? null);
        self::assertSame(-1, $timerCheck['time_off'] ?? null);
        self::assertLessThanOrEqual(Timer::now(), $timerCheck['time_now'] ?? null);
    }

    public function testSetMode(): void
    {
        $response = $this->client->setMode(LedMode::Off);
        self::assertCount(1, $response);
        self::assertOk($response);

        $response = $this->client->setMode(LedMode::Movie);
        self::assertCount(1, $response);
        self::assertOk($response);
    }

    public function testGetBrightness(): void
    {
        $response = $this->client->getBrightness();

        self::assertCount(3, $response);
        self::assertOk($response);
        self::assertIsInt($response['value'] ?? null);
    }

    public function testSetBrightness(): void
    {
        $initialBrightness = $this->client->getBrightness()['value'] ?? null;
        self::assertIsInt($initialBrightness);

        do {
            // ensure we get a different value than current state //
            $testBrightnessValue = \random_int(0, 100);
        } while ($testBrightnessValue === $initialBrightness);

        $response = $this->client->setBrightness($testBrightnessValue);

        self::assertCount(1, $response);
        self::assertOk($response);
        self::assertSame($testBrightnessValue, $this->client->getBrightness()['value'] ?? null);
    }
}
