<?php

declare(strict_types=1);

use App\Allergen;
use App\MenuDesign;
use App\Models\MenuItem;
use App\Models\MenuScreen;
use App\Models\MenuSection;
use Database\Seeders\MenuSeeder;

/**
 * @param  array<string, mixed>  $attributes
 */
function menuItemOn(MenuScreen $screen, array $attributes): MenuItem
{
    $item = MenuItem::factory()->create($attributes);
    MenuSection::factory()->for($screen, 'screen')->create(['name' => 'Kop '.$item->name])->appendItem($item);

    return $item;
}

test('the menu shows dishes with their dutch prices', function (): void {
    menuItemOn(MenuScreen::factory()->create(), ['name' => 'Kroket', 'price_cents' => 250, 'bun_price_cents' => 1320]);

    $this->get(route('menu.index'))->assertOk()->assertSeeInOrder(['Kroket', '€ 2,50', 'Bolletje', '€ 13,20']);
});

test('an unavailable dish and its then empty heading are not shown', function (): void {
    $screen = MenuScreen::factory()->create();
    menuItemOn($screen, ['name' => 'Frikandel']);
    menuItemOn($screen, ['name' => 'Kroket', 'is_available' => false]);

    $this->get(route('menu.index'))->assertSee('Kop Frikandel')->assertDontSee('Kroket');
    $this->get(route('menu.show', $screen->slug))->assertSee('Kop Frikandel')->assertDontSee('Kroket');
});

test('the rotation skips screens that are switched off or have nothing available', function (): void {
    menuItemOn(MenuScreen::factory()->create(['title' => 'Tweede', 'position' => 2]), []);
    menuItemOn(MenuScreen::factory()->create(['title' => 'Eerste', 'position' => 1]), []);
    menuItemOn(MenuScreen::factory()->create(['title' => 'Uitgezet', 'is_in_rotation' => false]), []);
    menuItemOn(MenuScreen::factory()->create(['title' => 'Uitverkocht']), ['is_available' => false]);

    $this->get(route('menu.index'))
        ->assertSeeInOrder(['Eerste', 'Tweede'])
        ->assertDontSee('Uitgezet')
        ->assertDontSee('Uitverkocht');
});

test('an empty menu still gives a page', function (): void {
    $this->get(route('menu.index'))->assertOk();
});

test('an unknown screen is not found', function (): void {
    $this->get(route('menu.show', 'bestaat-niet'))->assertNotFound();
});

test('an unchanged menu is answered without a body and a changed one is sent again', function (): void {
    $item = menuItemOn(MenuScreen::factory()->create(), ['name' => 'Kroket']);
    $response = $this->get(route('menu.index'));
    $headers = ['If-None-Match' => $response->headers->get('ETag')];

    expect($response->headers->getCookies())->toBeEmpty();
    $this->get(route('menu.index'), $headers)->assertStatus(304);

    $item->update(['is_available' => false]);

    $this->get(route('menu.index'), $headers)->assertOk();
});

test('every design renders the original menu', function (MenuDesign $design): void {
    $this->seed(MenuSeeder::class);

    $this->get(route('menu.index', ['design' => $design->value]))
        ->assertOk()
        ->assertSee('design-'.$design->value.' list', false)
        ->assertSee('Broodje Bal gehakt');
})->with(MenuDesign::cases());

test('the seeder leaves an existing menu alone', function (): void {
    MenuScreen::factory()->create();

    $this->seed(MenuSeeder::class);

    expect(MenuScreen::count())->toBe(1)->and(MenuItem::count())->toBe(0);
});

test('the seeder does not duplicate dishes when all screens were removed', function (): void {
    MenuItem::factory()->create();

    $this->seed(MenuSeeder::class);

    expect(MenuScreen::count())->toBe(0)->and(MenuItem::count())->toBe(1);
});

test('dish text is escaped on the menu', function (): void {
    menuItemOn(MenuScreen::factory()->create(), ['name' => '<script>alert(1)</script>']);

    $this->get(route('menu.index'))->assertDontSee('<script>alert(1)</script>', false);
});

test('a dish shows its allergens with a dutch legend of only those used', function (): void {
    menuItemOn(MenuScreen::factory()->create(), ['allergens' => [Allergen::Milk]]);

    $this->get(route('menu.index'), ['Accept-Language' => 'en'])
        ->assertSee('class="allergen allergen-milk"', false)
        ->assertSee('Melk')
        ->assertDontSee('Schaaldieren')
        ->assertDontSee('Niet bij elk gerecht');
});

test('guests are told to ask when a listed dish has no allergens filled in', function (): void {
    $screen = MenuScreen::factory()->create();
    menuItemOn($screen, ['allergens' => [Allergen::Milk]]);
    menuItemOn($screen, ['allergens' => null]);

    $this->get(route('menu.index'))->assertSee('Niet bij elk gerecht');
});

test('every allergen has an icon', function (Allergen $allergen): void {
    $this->get(route('menu.index'))->assertSee('id="allergen-'.$allergen->value.'"', false);
})->with(Allergen::cases());
