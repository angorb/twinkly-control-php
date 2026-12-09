<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Exception;

class InvalidAddressException extends \Exception
{
    public function __construct(string $address)
    {
        parent::__construct("{$address} is not a valid IP address.");
    }
}
