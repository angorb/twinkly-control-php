<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\TwinklyControl;
use Angorb\TwinklyControl\TwinklyClient;

class TwinklyControlTest extends DeviceTestCase
{
    private TwinklyControl $tc;

    protected function setUp(): void
    {
        $client = new TwinklyClient(self::deviceIp());
        $this->tc = new TwinklyControl($client);
    }

    protected function tearDown(): void
    {
        unset($this->tc);
    }

    public function testGetBrightness(): void
    {
        $brightness = $this->tc->brightness();

        self::assertIsInt($brightness);
        self::assertGreaterThanOrEqual(0, $brightness);
        self::assertLessThanOrEqual(100, $brightness);
    }

    public function testZeroBrightness(): void
    {
        $this->tc->brightness(0);
        self::assertSame(0, $this->tc->brightness());
    }

    public function testArbitraryBrightness(): void
    {
        $randomBrightness = \random_int(0, 100);
        $this->tc->brightness($randomBrightness);
        self::assertSame($randomBrightness, $this->tc->brightness());
    }

    public function testFullBrightness(): void
    {
        $this->tc->brightness(100);
        self::assertSame(100, $this->tc->brightness());
    }

    public function testBrightnessIsClamped(): void
    {
        $this->tc->brightness(150);
        self::assertSame(100, $this->tc->brightness());
    }
}
