<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\Exception\InvalidAddressException;
use Angorb\TwinklyControl\Request;
use Angorb\TwinklyControl\TwinklyControl;
use PHPUnit\Framework\TestCase;

class InvalidAddressExceptionTest extends TestCase
{
    public function testRequestRejectsInvalidAddress(): void
    {
        $this->expectException(InvalidAddressException::class);
        $this->expectExceptionMessage('h is not a valid IP address.');
        new Request('h');
    }

    public function testTwinklyControlRejectsInvalidAddress(): void
    {
        $this->expectException(InvalidAddressException::class);
        new TwinklyControl('999.1.1.1');
    }
}
