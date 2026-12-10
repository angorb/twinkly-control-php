<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Tests;

use Angorb\TwinklyControl\Exception\InvalidAddressException;
use Angorb\TwinklyControl\TwinklyClient;
use PHPUnit\Framework\TestCase;

class InvalidAddressExceptionTest extends TestCase
{
    public function testTwinklyClientRejectsInvalidAddress(): void
    {
        $this->expectException(InvalidAddressException::class);
        $this->expectExceptionMessage('h is not a valid IP address.');
        new TwinklyClient('h');
    }
}
