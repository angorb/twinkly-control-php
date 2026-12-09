<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

use DateTime;
use DateTimeZone;
use InvalidArgumentException;

class Timer
{
    /**
     * Returns the current time as 'seconds after midnight'
     */
    public static function now(?string $timezone = null): int
    {
        $date = new DateTime(timezone: $timezone === null ? null : new DateTimeZone($timezone));
        $timestamp = $date->getTimestamp() + $date->getOffset();
        return $timestamp % 86400;
    }

    /**
     * Converts an integer representation of 24-hour time to seconds
     * after midnight
     *
     * @param int $time Time of day in 24-hour time (e.g. "3:45 PM" = 1545)
     */
    public static function getTime(int $time): int
    {
        return (\intdiv($time, 100) * 3600) + (($time % 100) * 60);
    }

    /**
     * Converts seconds after midnight to an integer representation of
     * 24-hour time; the inverse of getTime()
     */
    public static function toTime(int $seconds): int
    {
        return (\intdiv($seconds, 3600) * 100) + \intdiv($seconds % 3600, 60);
    }

    /**
     * Clamps a 24-hour time to the range 0000-2359
     *
     * @throws InvalidArgumentException when the minutes are above 59
     */
    public static function ensureValid(int $time): int
    {
        if ($time < 0) {
            return 0;
        }

        if ($time > 2359) {
            return 2359;
        }

        if ($time % 100 > 59) {
            throw new InvalidArgumentException("{$time} is not a valid 24-hour time.");
        }

        return $time;
    }
}
