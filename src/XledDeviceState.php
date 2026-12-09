<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

/**
 * Device details as returned by the `gestalt` endpoint.
 *
 * Fields that only some firmware versions report are nullable.
 */
class XledDeviceState
{
    public readonly string $product_name;
    public readonly ?string $product_version;
    public readonly string $hardware_version;
    public readonly ?string $driver_version;
    public readonly int $flash_size;
    public readonly int $led_type;
    public readonly ?string $led_version;
    public readonly string $product_code;
    public readonly string $device_name;
    public readonly string $uptime;
    public readonly ?int $rssi;
    public readonly string $hw_id;
    public readonly string $mac;
    public readonly string $uuid;
    public readonly int $max_supported_led;
    public readonly ?int $base_leds_number;
    public readonly int $number_of_led;
    public readonly string $led_profile;
    public readonly float $frame_rate;
    public readonly int $movie_capacity;
    public readonly string $copyright;
    public readonly int $code;

    /**
     * @param array<mixed> $properties Decoded `gestalt` response
     */
    public function __construct(array $properties)
    {
        $this->product_name = ResponseData::string($properties, 'product_name');
        $this->product_version = ResponseData::optionalString($properties, 'product_version');
        $this->hardware_version = ResponseData::string($properties, 'hardware_version');
        $this->driver_version = ResponseData::optionalString($properties, 'driver_version');
        $this->flash_size = ResponseData::int($properties, 'flash_size');
        $this->led_type = ResponseData::int($properties, 'led_type');
        $this->led_version = ResponseData::optionalString($properties, 'led_version');
        $this->product_code = ResponseData::string($properties, 'product_code');
        $this->device_name = ResponseData::string($properties, 'device_name');
        $this->uptime = ResponseData::string($properties, 'uptime');
        $this->rssi = ResponseData::optionalInt($properties, 'rssi');
        $this->hw_id = ResponseData::string($properties, 'hw_id');
        $this->mac = ResponseData::string($properties, 'mac');
        $this->uuid = ResponseData::string($properties, 'uuid');
        $this->max_supported_led = ResponseData::int($properties, 'max_supported_led');
        $this->base_leds_number = ResponseData::optionalInt($properties, 'base_leds_number');
        $this->number_of_led = ResponseData::int($properties, 'number_of_led');
        $this->led_profile = ResponseData::string($properties, 'led_profile');
        $this->frame_rate = ResponseData::float($properties, 'frame_rate');
        $this->movie_capacity = ResponseData::int($properties, 'movie_capacity');
        $this->copyright = ResponseData::string($properties, 'copyright');
        $this->code = ResponseData::int($properties, 'code');
    }
}
