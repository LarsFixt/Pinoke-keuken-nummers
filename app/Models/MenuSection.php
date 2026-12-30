<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MenuSectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MenuSection extends Model
{
    /** @use HasFactory<MenuSectionFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'menu_screen_id',
        'name',
        'note',
        'position',
    ];

    /**
     * @return BelongsTo<MenuScreen, covariant $this>
     */
    public function screen(): BelongsTo
    {
        return $this->belongsTo(MenuScreen::class, 'menu_screen_id');
    }

    /**
     * @return BelongsToMany<MenuItem, covariant $this>
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class)
            ->withPivot('position')
            ->orderByPivot('position')
            ->orderByPivot('id');
    }

    /**
     * Add an item below the ones already in this section.
     */
    public function appendItem(MenuItem $item): void
    {
        $lastPosition = $this->items()->max('menu_item_menu_section.position') ?? -1;

        $this->items()->attach($item, ['position' => $lastPosition + 1]);
    }
}
