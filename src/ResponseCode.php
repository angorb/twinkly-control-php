<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

enum ResponseCode: int
{
    case Ok = 1000;
    case InvalidValue = 1101;
    case Error = 1102;
    case ValueTooLong = 1103;
    case InvalidJson = 1104;
    case InvalidKey = 1105;
    case Ok1107 = 1107;
    case Ok1108 = 1108;

    public function isOk(): bool
    {
        return in_array($this, [self::Ok, self::Ok1107, self::Ok1108]);
    }
}
