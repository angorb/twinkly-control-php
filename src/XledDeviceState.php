<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

/**
 * Device details as returned by the `gestalt` endpoint.
 *
 * Fields that only some firmware versions report are nullable.
 */
final readonly class XledDeviceState
{
    public function __construct(
        public string $productName,
        public string $productCode,
        public string $deviceName,
        public string $hardwareVersion,
        public ?string $productVersion,
        public ?string $driverVersion,
        public ?string $ledVersion,
        public int $flashSize,
        public int $ledType,
        public LedProfile $ledProfile,
        /** @var positive-int */
        public int $numberOfLeds,
        /** @var positive-int */
        public int $maxSupportedLeds,
        public ?int $baseLedsNumber,
        /** Frames per second */
        public float $frameRate,
        public int $movieCapacity,
        /** Milliseconds since boot */
        public int $uptimeMs,
        /** Signal strength in dBm */
        public ?int $rssi,
        public string $hwId,
        public string $mac,
        public string $uuid,
    ) {}

    /**
     * @param array<string, mixed> $data Decoded `gestalt` response
     */
    public static function fromGestalt(array $data): self
    {
        return new self(
            productName:      ResponseData::string($data, 'product_name'),
            productCode:      ResponseData::string($data, 'product_code'),
            deviceName:       ResponseData::string($data, 'device_name'),
            hardwareVersion:  ResponseData::string($data, 'hardware_version'),
            productVersion:   ResponseData::optionalString($data, 'product_version'),
            driverVersion:    ResponseData::optionalString($data, 'driver_version'),
            ledVersion:       ResponseData::optionalString($data, 'led_version'),
            flashSize:        ResponseData::int($data, 'flash_size'),
            ledType:          ResponseData::int($data, 'led_type'),
            ledProfile:       LedProfile::from(ResponseData::string($data, 'led_profile')),
            numberOfLeds:     ResponseData::int($data, 'number_of_led'),
            maxSupportedLeds: ResponseData::int($data, 'max_supported_led'),
            baseLedsNumber:   ResponseData::optionalInt($data, 'base_leds_number'),
            frameRate:        ResponseData::float($data, 'frame_rate'),
            movieCapacity:    ResponseData::int($data, 'movie_capacity'),
            uptimeMs:         self::parseUptime(ResponseData::string($data, 'uptime')),
            rssi:             ResponseData::optionalInt($data, 'rssi'),
            hwId:             ResponseData::string($data, 'hw_id'),
            mac:              strtolower(ResponseData::string($data, 'mac')),
            uuid:             ResponseData::string($data, 'uuid'),
        );
    }

    public function isRgbw(): bool
    {
        return $this->ledProfile === LedProfile::Rgbw;
    }

    private static function parseUptime(string $raw): int
    {
        if (!ctype_digit($raw)) {
            throw new \UnexpectedValueException("Invalid uptime: {$raw}");
        }

        return (int) $raw;
    }
}
