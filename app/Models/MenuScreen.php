<?php

declare(strict_types=1);

namespace App\Models;

use App\Allergen;
use App\MenuDesign;
use App\MenuLayout;
use Database\Factories\MenuScreenFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MenuScreen extends Model
{
    /** @use HasFactory<MenuScreenFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'layout',
        'design',
        'title',
        'notice',
        'footer',
        'duration_seconds',
        'is_in_rotation',
        'position',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'layout' => MenuLayout::class,
            'design' => MenuDesign::class,
            'duration_seconds' => 'integer',
            'is_in_rotation' => 'boolean',
            'position' => 'integer',
        ];
    }

    /**
     * The slug is set once: it is part of the URL configured in Yodeck, so renaming a screen must not change it.
     */
    protected static function booted(): void
    {
        static::creating(function (MenuScreen $screen): void {
            $screen->slug ??= self::uniqueSlug($screen->name);
        });
    }

    /**
     * @return HasMany<MenuSection, covariant $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(MenuSection::class)->orderBy('position')->orderBy('id');
    }

    /**
     * The allergens in the listed dishes, in the order of the enum, for the legend on the screen.
     *
     * @return list<Allergen>
     */
    public function listedAllergens(): array
    {
        $listed = $this->sections
            ->flatMap(fn (MenuSection $section) => $section->items)
            ->flatMap(fn (MenuItem $item) => $item->allergens ?? []);

        return array_values(array_filter(Allergen::cases(), fn (Allergen $allergen): bool => $listed->contains($allergen)));
    }

    /**
     * Whether a listed dish has no allergens filled in, so guests must not read "no icons" as "none".
     */
    public function hasUnknownAllergens(): bool
    {
        return $this->sections->flatMap->items->contains(fn (MenuItem $item): bool => $item->allergens === null);
    }

    private static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;

        for ($suffix = 2; self::query()->where('slug', $slug)->exists(); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
