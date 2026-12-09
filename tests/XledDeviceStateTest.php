<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\Exception\UnexpectedResponseException;
use Angorb\TwinklyControl\XledDeviceState;
use PHPUnit\Framework\TestCase;

class XledDeviceStateTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private static function gestalt(): array
    {
        return [
            'product_name' => 'Twinkly',
            'product_version' => '55',
            'hardware_version' => '6',
            'flash_size' => 16,
            'led_type' => 6,
            'led_version' => '1',
            'product_code' => 'TW105SEUP06',
            'device_name' => 'Twinkly_33AB6C',
            'uptime' => '60150',
            'rssi' => -61,
            'hw_id' => '0033ab6c',
            'mac' => '5c:cf:7f:33:ab:6c',
            'uuid' => '00000000-0000-0000-0000-000000000000',
            'max_supported_led' => 224,
            'base_leds_number' => 105,
            'number_of_led' => 105,
            'led_profile' => 'RGB',
            'frame_rate' => 23.64,
            'movie_capacity' => 719,
            'copyright' => 'LEDWORKS 2018',
            'code' => 1000,
        ];
    }

    public function testReadsAllFields(): void
    {
        $state = new XledDeviceState(self::gestalt());

        self::assertSame('Twinkly', $state->product_name);
        self::assertSame(105, $state->number_of_led);
        self::assertSame(23.64, $state->frame_rate);
        self::assertSame(-61, $state->rssi);
        self::assertNull($state->driver_version);
        self::assertSame(1000, $state->code);
    }

    public function testAcceptsIntegerFrameRate(): void
    {
        $state = new XledDeviceState(['frame_rate' => 25] + self::gestalt());

        self::assertSame(25.0, $state->frame_rate);
    }

    public function testOptionalFieldsMayBeMissing(): void
    {
        $gestalt = self::gestalt();
        unset($gestalt['product_version'], $gestalt['led_version'], $gestalt['rssi'], $gestalt['base_leds_number']);

        $state = new XledDeviceState($gestalt);

        self::assertNull($state->product_version);
        self::assertNull($state->led_version);
        self::assertNull($state->rssi);
        self::assertNull($state->base_leds_number);
    }

    public function testRejectsMissingRequiredField(): void
    {
        $gestalt = self::gestalt();
        unset($gestalt['mac']);

        $this->expectException(UnexpectedResponseException::class);
        $this->expectExceptionMessage('Expected response field "mac" to be string, got null.');
        new XledDeviceState($gestalt);
    }

    public function testRejectsWrongType(): void
    {
        $this->expectException(UnexpectedResponseException::class);
        new XledDeviceState(['number_of_led' => '105'] + self::gestalt());
    }
}
