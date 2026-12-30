<?php

declare(strict_types=1);

use App\Allergen;
use App\MenuDesign;
use App\Models\MenuItem;
use App\Models\MenuScreen;
use App\Models\MenuSection;
use App\Models\User;
use Livewire\Livewire;

function actingAsMenuAdmin(): void
{
    test()->actingAs(User::factory()->create(['is_admin' => true]));
}

test('guests are sent to the login page', function (): void {
    $this->get(route('menu-management'))->assertRedirect(route('login'));
});

test('users who are not an admin cannot manage the menu', function (): void {
    $this->actingAs(User::factory()->create(['is_admin' => false, 'is_super_admin' => false]));

    $this->get(route('menu-management'))->assertForbidden();
});

test('one tap takes a dish off every screen and another puts it back', function (): void {
    actingAsMenuAdmin();
    $item = MenuItem::factory()->create(['name' => 'Frites']);
    $sections = MenuSection::factory()->count(2)->create();
    $sections->each->appendItem($item);

    $page = Livewire::test('pages::menu-management')->assertSee('Frites')->call('toggleAvailability', $item->id);

    $sections->each(fn (MenuSection $section) => $this->get(route('menu.show', $section->screen->slug))->assertDontSee('Frites'));

    $page->call('toggleAvailability', $item->id);

    $sections->each(fn (MenuSection $section) => $this->get(route('menu.show', $section->screen->slug))->assertSee('Frites'));
});

test('everything can be put back at once', function (): void {
    actingAsMenuAdmin();
    MenuItem::factory()->count(2)->create(['is_available' => false]);

    Livewire::test('pages::menu-management')->call('makeAllAvailable');

    expect(MenuItem::where('is_available', false)->exists())->toBeFalse();
});

test('the availability list shows a dish once and can be searched', function (): void {
    actingAsMenuAdmin();
    $frites = MenuItem::factory()->create(['name' => 'Frites']);
    $kroket = MenuItem::factory()->create(['name' => 'Kroket']);
    MenuSection::factory()->count(2)->create()->each->appendItem($frites);
    MenuSection::first()->appendItem($kroket);

    $page = Livewire::test('pages::menu-management');
    $listedIds = fn () => collect($page->instance()->availabilityGroups)->flatMap(fn (array $group) => $group['items']->modelKeys())->all();

    expect($listedIds())->toBe([$frites->id, $kroket->id]);

    $page->set('search', 'krok');

    expect($listedIds())->toBe([$kroket->id]);
});

test('a dish is added at the bottom of the chosen sections', function (): void {
    actingAsMenuAdmin();
    [$first, $second] = MenuSection::factory()->count(2)->create();
    $first->appendItem(MenuItem::factory()->create(['name' => 'Kroket']));

    Livewire::test('pages::menu-management')
        ->call('createItem', $first->id)
        ->set('itemName', 'Frites')
        ->set('itemPrice', '3,95')
        ->set('itemBunPrice', '4.5')
        ->set('itemSectionIds', [(string) $first->id, (string) $second->id])
        ->call('saveItem')
        ->assertHasNoErrors();

    expect($first->items()->pluck('name')->all())->toBe(['Kroket', 'Frites'])
        ->and($second->items()->sole())->price_cents->toBe(395)->bun_price_cents->toBe(450);
});

test('editing a dish removes it from unticked sections and keeps its place in the others', function (): void {
    actingAsMenuAdmin();
    [$kept, $removed] = MenuSection::factory()->count(2)->create();
    $item = MenuItem::factory()->create(['name' => 'Frites', 'price_cents' => 395]);
    $kept->appendItem($item);
    $kept->appendItem(MenuItem::factory()->create(['name' => 'Kroket']));
    $removed->appendItem($item);

    Livewire::test('pages::menu-management')
        ->call('editItem', $item->id)
        ->assertSet('itemPrice', '3,95')
        ->set('itemPrice', '')
        ->set('itemSectionIds', [(string) $kept->id])
        ->call('saveItem')
        ->assertHasNoErrors();

    expect($kept->items()->pluck('name')->all())->toBe(['Frites', 'Kroket'])
        ->and($removed->items()->exists())->toBeFalse()
        ->and($item->refresh()->price_cents)->toBeNull();
});

test('a dish needs a name, a readable price and a place on the menu', function (): void {
    actingAsMenuAdmin();
    $section = MenuSection::factory()->create();

    Livewire::test('pages::menu-management')
        ->call('createItem', $section->id)
        ->set('itemPrice', 'vijf euro')
        ->set('itemSectionIds', [])
        ->call('saveItem')
        ->assertHasErrors(['itemName', 'itemPrice', 'itemSectionIds']);

    expect(MenuItem::exists())->toBeFalse();
});

test('dishes can be dragged into another order', function (): void {
    actingAsMenuAdmin();
    $section = MenuSection::factory()->create();
    $items = MenuItem::factory()->count(3)->sequence(['name' => 'A'], ['name' => 'B'], ['name' => 'C'])->create();
    $items->each(fn (MenuItem $item) => $section->appendItem($item));

    Livewire::test('pages::menu-management')->call('sortItem', $items[2]->id, 0, $section->id);

    expect($section->items()->pluck('name')->all())->toBe(['C', 'A', 'B']);
});

test('sections and screens can be moved', function (): void {
    actingAsMenuAdmin();
    [$first, $second] = MenuScreen::factory()->count(2)->sequence(['position' => 0], ['position' => 1])->create();
    $sections = MenuSection::factory()->count(2)->for($first, 'screen')->sequence(['position' => 0], ['position' => 1])->create();

    Livewire::test('pages::menu-management')
        ->call('moveSection', $sections[1]->id, -1)
        ->call('moveScreen', 1);

    expect($first->sections()->pluck('id')->all())->toBe([$sections[1]->id, $sections[0]->id])
        ->and(MenuScreen::orderBy('position')->pluck('id')->all())->toBe([$second->id, $first->id]);
});

test('a section with dishes cannot be deleted', function (): void {
    actingAsMenuAdmin();
    $section = MenuSection::factory()->create();
    $item = MenuItem::factory()->create();
    $section->appendItem($item);

    $page = Livewire::test('pages::menu-management')->call('editSection', $section->id)->call('deleteSection')->assertHasErrors('sectionName');
    expect($section->fresh())->not->toBeNull();

    $item->delete();
    $page->call('deleteSection');
    expect($section->fresh())->toBeNull();
});

test('renaming a screen keeps the address that is set in yodeck', function (): void {
    actingAsMenuAdmin();
    $screen = MenuScreen::factory()->create(['name' => 'Lunch']);

    Livewire::test('pages::menu-management')->call('editScreen')->set('screenName', 'Middag')->call('saveScreen')->assertHasNoErrors();

    expect($screen->refresh())->name->toBe('Middag')->slug->toBe('lunch');
});

test('a new screen gets its own address, a first section and the current design', function (): void {
    actingAsMenuAdmin();
    MenuScreen::factory()->create(['name' => 'Lunch', 'design' => MenuDesign::Pitch]);

    Livewire::test('pages::menu-management')->call('createScreen')->set('screenName', 'Lunch')->call('saveScreen')->assertHasNoErrors();

    $screen = MenuScreen::latest('id')->first();
    expect($screen)->slug->toBe('lunch-2')->design->toBe(MenuDesign::Pitch)
        ->and($screen->sections()->count())->toBe(1);
});

test('deleting a screen keeps dishes that are also on another screen', function (): void {
    actingAsMenuAdmin();
    [$deleted, $other] = MenuScreen::factory()->count(2)->sequence(['position' => 0], ['position' => 1])->create();
    $shared = MenuItem::factory()->create();
    $only = MenuItem::factory()->create();
    $section = MenuSection::factory()->for($deleted, 'screen')->create();
    $section->appendItem($shared);
    $section->appendItem($only);
    MenuSection::factory()->for($other, 'screen')->create()->appendItem($shared);

    Livewire::test('pages::menu-management')->call('editScreen')->call('deleteScreen');

    expect(MenuScreen::pluck('id')->all())->toBe([$other->id])
        ->and(MenuItem::pluck('id')->all())->toBe([$shared->id]);
});

test('a design is applied to all screens', function (): void {
    actingAsMenuAdmin();
    MenuScreen::factory()->count(2)->create();

    Livewire::test('pages::menu-management')->call('applyDesign', 'nose');

    expect(MenuScreen::pluck('design')->unique()->all())->toBe([MenuDesign::Nose]);
});

test('allergens stay unknown until they are checked', function (): void {
    actingAsMenuAdmin();
    $item = MenuItem::factory()->create();
    MenuSection::factory()->create()->appendItem($item);
    $page = Livewire::test('pages::menu-management');

    $page->call('editItem', $item->id)->set('itemAllergens', ['milk'])->call('saveItem')->assertHasNoErrors();
    expect($item->refresh()->allergens)->toBeNull();

    $page->call('editItem', $item->id)->set('itemAllergensKnown', true)->call('saveItem')->assertHasNoErrors();
    expect($item->refresh()->allergens)->toBeEmpty()->not->toBeNull();

    $page->call('editItem', $item->id)->assertSet('itemAllergensKnown', true)->set('itemAllergens', ['milk', 'gluten'])->call('saveItem')->assertHasNoErrors();
    expect($item->refresh()->allergens->all())->toBe([Allergen::Gluten, Allergen::Milk]);
});

test('an unknown allergen is refused', function (): void {
    actingAsMenuAdmin();
    $section = MenuSection::factory()->create();

    Livewire::test('pages::menu-management')
        ->call('createItem', $section->id)
        ->set('itemName', 'Frites')
        ->set('itemAllergensKnown', true)
        ->set('itemAllergens', ['zout'])
        ->call('saveItem')
        ->assertHasErrors('itemAllergens.0');
});
