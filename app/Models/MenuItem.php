<?php

declare(strict_types=1);

namespace App\Models;

use App\Allergen;
use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * @property Collection<int, Allergen>|null $allergens
 */
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price_cents',
        'bun_price_cents',
        'is_vegetarian',
        'is_new',
        'allergens',
        'is_available',
    ];

    /**
     * Allergens are null until someone filled them in; an empty list means the dish has none.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_cents' => 'integer',
            'bun_price_cents' => 'integer',
            'is_vegetarian' => 'boolean',
            'is_new' => 'boolean',
            'allergens' => AsEnumCollection::of(Allergen::class),
            'is_available' => 'boolean',
        ];
    }

    /**
     * An item can be listed on several screens, so its price only has to be changed once.
     *
     * @return BelongsToMany<MenuSection, covariant $this>
     */
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(MenuSection::class)->withPivot('position');
    }

    public function formattedPrice(): ?string
    {
        return self::formatCents($this->price_cents);
    }

    public function formattedBunPrice(): ?string
    {
        return self::formatCents($this->bun_price_cents);
    }

    private static function formatCents(?int $cents): ?string
    {
        return $cents === null ? null : '€ '.number_format($cents / 100, 2, ',', '.');
    }
}
