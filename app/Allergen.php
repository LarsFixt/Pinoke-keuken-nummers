<?php

namespace App;

/**
 * The 14 allergens that EU law requires food businesses to declare.
 */
enum Allergen: string
{
    case Gluten = 'gluten';
    case Milk = 'milk';
    case Egg = 'egg';
    case Fish = 'fish';
    case Crustaceans = 'crustaceans';
    case Molluscs = 'molluscs';
    case Peanut = 'peanut';
    case Nuts = 'nuts';
    case Sesame = 'sesame';
    case Soy = 'soy';
    case Mustard = 'mustard';
    case Celery = 'celery';
    case Lupin = 'lupin';
    case Sulphites = 'sulphites';

    /**
     * The menu on the TV is always in Dutch, whatever language the player's browser asks for.
     */
    public function label(?string $locale = null): string
    {
        return match ($this) {
            self::Gluten => __('Gluten', locale: $locale),
            self::Milk => __('Milk', locale: $locale),
            self::Egg => __('Egg', locale: $locale),
            self::Fish => __('Fish', locale: $locale),
            self::Crustaceans => __('Crustaceans', locale: $locale),
            self::Molluscs => __('Molluscs', locale: $locale),
            self::Peanut => __('Peanut', locale: $locale),
            self::Nuts => __('Nuts', locale: $locale),
            self::Sesame => __('Sesame', locale: $locale),
            self::Soy => __('Soy', locale: $locale),
            self::Mustard => __('Mustard', locale: $locale),
            self::Celery => __('Celery', locale: $locale),
            self::Lupin => __('Lupin', locale: $locale),
            self::Sulphites => __('Sulphites', locale: $locale),
        };
    }
}
