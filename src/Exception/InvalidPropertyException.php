<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Exception;

class InvalidPropertyException extends \Exception
{
    public function __construct(string $name)
    {
        parent::__construct("Property {$name} does not exist.");
    }
}
