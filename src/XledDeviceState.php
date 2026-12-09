<?php

namespace Angorb\TwinklyControl;

class XledDeviceState
{
    public readonly string $product_name;
    public readonly string $product_version;
    public readonly string $hardware_version;
    public readonly string $driver_version;
    public readonly int $flash_size;
    public readonly int $led_type;
    public readonly string $led_version;
    public readonly string $product_code;
    public readonly string $device_name;
    public readonly string $uptime;
    public readonly int $rssi;
    public readonly string $hw_id;
    public readonly string $mac;
    public readonly string $uuid;
    public readonly int $max_supported_led;
    public readonly int $base_leds_number;
    public readonly int $number_of_led;
    public readonly string $led_profile;
    public readonly int $frame_rate;
    public readonly int $movie_capacity;
    public readonly string $copyright;
    public readonly int $code;

    public function __construct(array $properties)
    {
        foreach ($properties as $name => $value) {
            if (\property_exists($this, $name)) {
                $this->$name = $value;
            }
        }
    }
}