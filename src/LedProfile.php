<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

enum LedProfile: string
{
    case Rgb = 'RGB';
    case Rgbw = 'RGBW';
    case Aww = 'AWW';
}
