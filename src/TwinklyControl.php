<?php

namespace Angorb\TwinklyControl;

use Angorb\TwinklyControl\Exception\InvalidAddressException;
use Angorb\TwinklyControl\Exception\InvalidPropertyException;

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

    public function brightness(?int $brightness = null)
    {
        // get brightness
        if (\is_null($brightness)) {
            $brightness = $this->control->getBrightness();
            return $brightness['value'];
        }

        // set brightness
        if ($brightness > 100) {
            $brightness = 100;
        } elseif ($brightness < 0) {
            $brightness = 0;
        }

        $this->control->setBrightness($brightness);
    }

    public function name(?string $name = null)
    {
        // get device name
        if (\is_null($name)) {
            $name = $this->control->getDeviceName();
            return $name['name'];
        }

        // set device name
        if (\false === empty($name)) {
            $this->control->setDeviceName($name);
        }
    }

    public function timer(?int $start_time = null, ?int $stop_time = null)
    {
        // get timer
        if (\is_null($start_time) && \is_null($stop_time)) {
            return $this->control->getTimer(); // TODO return values //
        }

        // disable timer
        if ($start_time === self::DISABLE_TIMER) {
            $this->control->disableTimer();
        }

        // set timer
        if (\is_null($start_time) || \is_null($stop_time)) {
            $currentTimer = $this->control->getTimer();
            $start_time = \is_null($start_time) ? $currentTimer['start_time'] : $start_time;
            $stop_time = \is_null($stop_time) ? $currentTimer['stop_time'] : $stop_time;
        }
        $this->control->setTimer(
            Timer::ensureValid($start_time),
            Timer::ensureValid($stop_time)
        );
    }
}
