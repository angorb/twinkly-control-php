<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

use Angorb\TwinklyControl\Exception\InvalidAddressException;

class TwinklyControl
{
    public const DISABLE_TIMER = -1;

    private Request $control;
    private XledDeviceState $deviceState;

    public function __construct(string $ip)
    {
        if (\false === \filter_var($ip, \FILTER_VALIDATE_IP)) {
            throw new InvalidAddressException($ip);
        }

        $this->control = new Request($ip);
        $this->getDeviceState();
    }

    public function getDeviceState(): XledDeviceState
    {
        $this->deviceState = new XledDeviceState($this->control->getDeviceDetails());
        return $this->deviceState;
    }

    public function __destruct()
    {
        $this->control->logout();
    }

    /**
     * Gets the brightness (0-100) when called without an argument, otherwise sets it.
     */
    public function brightness(?int $brightness = null): ?int
    {
        // get brightness
        if ($brightness === null) {
            return ResponseData::int($this->control->getBrightness(), 'value');
        }

        // set brightness
        $this->control->setBrightness(\max(0, \min(100, $brightness)));
        return null;
    }

    /**
     * Gets the device name when called without an argument, otherwise sets it.
     */
    public function name(?string $name = null): ?string
    {
        // get device name
        if ($name === null) {
            return ResponseData::string($this->control->getDeviceName(), 'name');
        }

        // set device name
        if ($name !== '') {
            $this->control->setDeviceName($name);
        }

        return null;
    }

    /**
     * Gets the timer when called without arguments, otherwise sets it.
     * Pass DISABLE_TIMER as the start time to turn the timer off.
     *
     * @param int|null $start_time Time of day in 24-hour time (e.g. 1545)
     * @param int|null $stop_time Time of day in 24-hour time (e.g. 2300)
     * @return array<mixed>|null
     */
    public function timer(?int $start_time = null, ?int $stop_time = null): ?array
    {
        // get timer
        if ($start_time === null && $stop_time === null) {
            return $this->control->getTimer(); // TODO return values //
        }

        // disable timer
        if ($start_time === self::DISABLE_TIMER || $stop_time === self::DISABLE_TIMER) {
            $this->control->disableTimer();
            return null;
        }

        // set timer, keeping the current value of whichever end was not given
        if ($start_time === null || $stop_time === null) {
            $currentTimer = $this->control->getTimer();
            $start_time ??= Timer::toTime(ResponseData::int($currentTimer, 'time_on'));
            $stop_time ??= Timer::toTime(ResponseData::int($currentTimer, 'time_off'));
        }

        $this->control->setTimer(
            Timer::ensureValid($start_time),
            Timer::ensureValid($stop_time)
        );

        return null;
    }
}
