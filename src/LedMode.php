<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

enum LedMode: string
{
    case Off = 'off'; 
    case Demo = 'demo'; 
    case Movie = 'movie'; 
    case Realtime = 'rt';
}