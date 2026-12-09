<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\Timer;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TimerTest extends TestCase
{
    /**
     * @return array<string, array{int, int}>
     */
    public static function timeProvider(): array
    {
        return [
            '12:01 AM' => [1, 60],
            '8:21 AM' => [821, 30060],
            '10:51 AM' => [1051, 39060],
            'high noon' => [1200, 43200],
            '3:45 PM' => [1545, 56700],
            '11:59 PM' => [2359, 86340],
        ];
    }

    /**
     * @dataProvider timeProvider
     */
    public function testGetTime(int $time, int $seconds): void
    {
        self::assertSame($seconds, Timer::getTime($time));
    }

    /**
     * @dataProvider timeProvider
     */
    public function testToTimeIsInverseOfGetTime(int $time, int $seconds): void
    {
        self::assertSame($time, Timer::toTime($seconds));
    }

    public function testNowIsWithinADay(): void
    {
        $now = Timer::now('UTC');
        self::assertGreaterThanOrEqual(0, $now);
        self::assertLessThan(86400, $now);
    }

    public function testEnsureValidKeepsValidTimes(): void
    {
        self::assertSame(0, Timer::ensureValid(0));
        self::assertSame(1545, Timer::ensureValid(1545));
        self::assertSame(2359, Timer::ensureValid(2359));
    }

    public function testEnsureValidClampsOutOfRangeTimes(): void
    {
        self::assertSame(0, Timer::ensureValid(-1));
        self::assertSame(2359, Timer::ensureValid(2400));
    }

    public function testEnsureValidRejectsInvalidMinutes(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Timer::ensureValid(1260);
    }
}
