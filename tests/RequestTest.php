<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\LedMode;
use Angorb\TwinklyControl\Request;
use Angorb\TwinklyControl\Timer;

class RequestTest extends DeviceTestCase
{
    private Request $request;

    protected function setUp(): void
    {
        $this->request = new Request(self::deviceIp());
    }

    /**
     * @param array<mixed> $response
     */
    private static function assertOk(array $response): void
    {
        self::assertSame(Request::OK, $response['code'] ?? null);
    }

    public function testLogout(): void
    {
        self::assertSame(Request::OK, $this->request->logout());
    }

    public function testVerify(): void
    {
        self::assertTrue($this->request->verify());
    }

    public function testGetDeviceDetails(): void
    {
        $response = $this->request->getDeviceDetails();

        self::assertOk($response);
        self::assertArrayHasKey('product_name', $response);
    }

    public function testGetFirmwareVersion(): void
    {
        $response = $this->request->getFirmwareVersion();

        self::assertOk($response);
        self::assertIsString($response['version'] ?? null);
    }

    public function testGetDeviceName(): void
    {
        $response = $this->request->getDeviceName();

        self::assertOk($response);
        self::assertIsString($response['name'] ?? null);
    }

    public function testSetDeviceName(): void
    {
        $initialName = $this->request->getDeviceName()['name'] ?? null;
        self::assertIsString($initialName);

        $testName = 'Test Name';
        try {
            self::assertOk($this->request->setDeviceName($testName));
            self::assertSame($testName, $this->request->getDeviceName()['name'] ?? null);
        } finally {
            // reset to pre-test state
            $this->request->setDeviceName($initialName);
        }
    }

    public function testGetTimer(): void
    {
        $response = $this->request->getTimer();

        self::assertCount(3, $response);
    }

    public function testSetTimer(): void
    {
        // TODO undo test effects //
        $response = $this->request->setTimer(600, 2100);

        self::assertCount(1, $response);
        self::assertOk($response);

        $timerCheck = $this->request->getTimer();
        self::assertSame(Timer::getTime(600), $timerCheck['time_on'] ?? null);
        self::assertSame(Timer::getTime(2100), $timerCheck['time_off'] ?? null);
        self::assertLessThanOrEqual(Timer::now(), $timerCheck['time_now'] ?? null);
    }

    public function testDisableTimer(): void
    {
        $response = $this->request->disableTimer();

        self::assertCount(1, $response);
        self::assertOk($response);

        $timerCheck = $this->request->getTimer();
        self::assertSame(-1, $timerCheck['time_on'] ?? null);
        self::assertSame(-1, $timerCheck['time_off'] ?? null);
        self::assertLessThanOrEqual(Timer::now(), $timerCheck['time_now'] ?? null);
    }

    public function testSetMode(): void
    {
        $response = $this->request->setMode(LedMode::Off);
        self::assertCount(1, $response);
        self::assertOk($response);

        $response = $this->request->setMode(LedMode::Movie);
        self::assertCount(1, $response);
        self::assertOk($response);
    }

    public function testGetBrightness(): void
    {
        $response = $this->request->getBrightness();

        self::assertCount(3, $response);
        self::assertOk($response);
        self::assertIsInt($response['value'] ?? null);
    }

    public function testSetBrightness(): void
    {
        $initialBrightness = $this->request->getBrightness()['value'] ?? null;
        self::assertIsInt($initialBrightness);

        do {
            // ensure we get a different value than current state //
            $testBrightnessValue = \random_int(0, 100);
        } while ($testBrightnessValue === $initialBrightness);

        $response = $this->request->setBrightness($testBrightnessValue);

        self::assertCount(1, $response);
        self::assertOk($response);
        self::assertSame($testBrightnessValue, $this->request->getBrightness()['value'] ?? null);
    }
}
