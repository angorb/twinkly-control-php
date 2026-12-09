# Twinkly Control

*Control your Twinkly&trade; LED lights with PHP!*

A small PHP library for talking to Twinkly lights over their local HTTP API (`/xled/v1`). It handles logging in to the device, reading its details, and changing the brightness, name, timer and LED mode.

## Requirements

- PHP 8.1 or later
- [Composer](https://getcomposer.org/)
- A Twinkly device on your local network, and its IP address

## Installation

Add the repository to your project's `composer.json`, then require the package:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/angorb/twinkly-control-php" }
    ]
}
```

```sh
composer require angorb/twinkly-control-php:dev-master
```

## Usage

```php
<?php

use Angorb\TwinklyControl\TwinklyControl;

require_once __DIR__ . '/vendor/autoload.php';

// Connect to the device; this logs in and reads its details
$control = new TwinklyControl('192.168.1.50');

// Device details
$state = $control->getDeviceState();
echo $state->number_of_led;    // number of LEDs
echo $state->mac;              // MAC address
echo $state->frame_rate;       // frame rate, as a float

// Calling a method without an argument gets the value...
echo $control->name();         // the tree's "friendly" name

// ...while passing an argument sets it
$control->name('Santa\'s Little Helper');

// Brightness, from 0 to 100 (values outside that range are clamped)
$current = $control->brightness();
$control->brightness(50);

// Timer, in 24-hour time: on at 5 PM, off at 10 PM
$control->timer(1700, 2200);

// Change only one end and keep the other as it is
$control->timer(1800);
$control->timer(null, 2300);

// Turn the timer off
$control->timer(TwinklyControl::DISABLE_TIMER);
```

The `TwinklyControl` object logs out of the device when it is destroyed.

### Device details

`getDeviceState()` returns an `XledDeviceState` with the device's details as read-only properties, such as `product_name`, `device_name`, `hardware_version`, `number_of_led`, `led_profile`, `frame_rate`, `mac` and `uuid`. Fields that only some firmware versions report (`product_version`, `driver_version`, `led_version`, `rssi` and `base_leds_number`) are `null` when the device leaves them out.

The device seems to update these values only when you log in again. RSSI, for example, changes all the time with your Wi-Fi signal, but the reported value stays the same until the next login. Calling `getDeviceState()` asks the device again; create a new `TwinklyControl` to log in again and get fresh values.

### Lower-level requests

`TwinklyControl` is built on `Request`, which wraps the API endpoints one-to-one and returns the decoded JSON response as an array. Use it directly for things `TwinklyControl` doesn't cover yet, such as the LED mode or the firmware version:

```php
use Angorb\TwinklyControl\LedMode;
use Angorb\TwinklyControl\Request;

$request = new Request('192.168.1.50');

$request->setMode(LedMode::Off);    // also Demo, Movie and Realtime
$request->setMode(LedMode::Movie);

$firmware = $request->getFirmwareVersion();
echo $firmware['version'];

$request->logout();
```

### Errors

- `InvalidAddressException` is thrown when the IP address isn't valid.
- `UnexpectedResponseException` is thrown when the device answers with data that doesn't have the expected shape, such as a missing field or a value of the wrong type.
- Network errors come from [Guzzle](https://docs.guzzlephp.org/), which handles the HTTP requests.

## Development

Install the dependencies:

```sh
composer install
```

| Command | What it does |
| --- | --- |
| `composer test:unit` | Runs the tests that don't need a device; the device tests are skipped. |
| `composer test` | Runs every test, including those that talk to a real device. |
| `composer phpstan` | Runs PHPStan static analysis at level 10. |

The device tests connect to the address in `DEVICE_IP`, which defaults to `192.168.1.1` in `phpunit.xml.dist`. Set it to your tree's address:

```sh
DEVICE_IP=192.168.1.50 composer test
```

> **Note:** the device tests change your tree's state. They turn the LEDs off and then to movie mode, change the brightness, and set and then turn off the timer. Only the device name is put back afterward.

## Background

I got bored one night in December 2020 and read an article breaking down the basic REST API Twinkly uses. This was the result of a couple of cocktails and some Netflix, so it's not "enterprise-grade," but it was a fun distraction project. All my testing has been on a single Gen 1 600-LED tree, so your device may behave differently.

In 2021 I cleaned up some bugs (*I blame the eggnog...*) and split the original `TwinklyControl` class in two: `TwinklyControl` represents a specific set of lights, while `Request` only handles the API communication.

The library now requires PHP 8.1, uses real `readonly` properties and enums, and is checked with PHPStan at its strictest level.

## Contributing

If you tinker with this at all, feel free to open a pull request. Changes and improvements are always welcome. And if you build something cool with it, I want to see it!
