<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Base class for tests that talk to a real Twinkly device at DEVICE_IP.
 */
abstract class DeviceTestCase extends TestCase
{
    protected static function deviceIp(): string
    {
        $ip = $_ENV['DEVICE_IP'] ?? \getenv('DEVICE_IP');
        if (!\is_string($ip) || $ip === '') {
            self::markTestSkipped('Set DEVICE_IP to run tests against a Twinkly device.');
        }

        return $ip;
    }
}
