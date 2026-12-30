<?php

namespace App;

/**
 * How a menu screen looks. Each design has its styles in resources/views/menu/designs.
 */
enum MenuDesign: string
{
    case Classic = 'classic';
    case Pitch = 'pitch';
    case Nose = 'nose';
    case Cards = 'cards';
    case Panel = 'panel';

    public function label(): string
    {
        return match ($this) {
            self::Classic => __('Classic'),
            self::Pitch => __('Blue pitch'),
            self::Nose => __('Nose'),
            self::Cards => __('Cards'),
            self::Panel => __('Panel'),
        };
    }

    /**
     * The font files in public/fonts, without the weight.
     */
    public function font(): string
    {
        return match ($this) {
            self::Classic, self::Nose => 'noto-serif',
            self::Pitch, self::Cards, self::Panel => 'noto-sans',
        };
    }
}
