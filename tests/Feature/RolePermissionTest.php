<?php

declare(strict_types=1);

use App\Models\MenuItem;
use App\Models\MenuSection;
use App\Models\User;
use App\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;

/**
 * Every protected screen, so a new one that is missing here is noticed in review.
 */
const PROTECTED_SCREENS = ['dashboard', 'menu-management', 'orders', 'tv-control', 'messages', 'feedback', 'users', 'sponsors.index'];

test('a role opens only its own screens and sees only those in the navigation', function (?Role $role, array $allowed): void {
    $this->actingAs(User::factory()->create(['role' => $role]));

    foreach (PROTECTED_SCREENS as $screen) {
        $this->get(route($screen))->assertStatus(in_array($screen, $allowed, true) ? 200 : 403);
    }

    $navigation = $this->get(route('profile.edit'))->assertOk();

    foreach (array_diff(PROTECTED_SCREENS, ['dashboard']) as $screen) {
        $link = 'href="'.route($screen).'"';
        in_array($screen, $allowed, true) ? $navigation->assertSee($link, false) : $navigation->assertDontSee($link, false);
    }
})->with([
    'no role' => [null, []],
    'kitchen' => [Role::Kitchen, ['dashboard', 'menu-management', 'tv-control']],
    'admin' => [Role::Admin, ['dashboard', 'menu-management', 'orders', 'tv-control', 'messages', 'feedback']],
    'super admin' => [Role::SuperAdmin, PROTECTED_SCREENS],
]);

test('kitchen staff can take a dish off the menu but do not see the editor', function (): void {
    $item = MenuItem::factory()->create();
    MenuSection::factory()->create()->appendItem($item);

    Livewire::actingAs(User::factory()->kitchen()->create())
        ->withQueryParams(['tab' => 'edit'])
        ->test('pages::menu-management')
        ->assertSeeHtml('data-test="availability"')
        ->assertDontSeeHtml('data-test="edit-menu"')
        ->assertDontSee(__('Edit menu'))
        ->call('toggleAvailability', $item->id);

    expect($item->refresh()->is_available)->toBeFalse();
});

test('kitchen staff cannot call the actions of the menu editor', function (string $action, array $arguments): void {
    MenuSection::factory()->create()->appendItem(MenuItem::factory()->create());

    Livewire::actingAs(User::factory()->kitchen()->create())
        ->test('pages::menu-management')
        ->call($action, ...$arguments)
        ->assertForbidden();
})->with([
    ['applyDesign', ['panel']],
    ['createItem', [1]],
    ['editItem', [1]],
    ['saveItem', []],
    ['deleteItem', []],
    ['sortItem', [1, 0, 1]],
    ['createSection', []],
    ['editSection', [1]],
    ['saveSection', []],
    ['deleteSection', []],
    ['moveSection', [1, 1]],
    ['createScreen', []],
    ['editScreen', []],
    ['saveScreen', []],
    ['moveScreen', [1]],
    ['deleteScreen', []],
]);

test('a super admin gives a user a role and takes it away', function (): void {
    $user = User::factory()->create();

    $page = Livewire::actingAs(User::factory()->superAdmin()->create())->test('pages::users')
        ->call('changeRole', $user->id, 'kitchen');

    expect($user->refresh()->role)->toBe(Role::Kitchen);

    $page->call('changeRole', $user->id, '');

    expect($user->refresh()->role)->toBeNull();
});

test('nobody can be made super admin on the users page', function (string $role): void {
    $user = User::factory()->kitchen()->create();

    Livewire::actingAs(User::factory()->superAdmin()->create())->test('pages::users')
        ->call('changeRole', $user->id, $role);

    expect($user->refresh()->role)->toBe(Role::Kitchen);
})->with(['super_admin', 'unknown']);

test('a super admin cannot change their own role or that of another super admin', function (): void {
    [$self, $other] = User::factory()->count(2)->superAdmin()->create();

    Livewire::actingAs($self)->test('pages::users')
        ->call('changeRole', $self->id, '')
        ->call('changeRole', $other->id, 'kitchen');

    expect($self->refresh()->role)->toBe(Role::SuperAdmin)
        ->and($other->refresh()->role)->toBe(Role::SuperAdmin);
});

test('someone who registers cannot choose a role', function (): void {
    $this->post(route('register.store'), [
        'name' => 'New User',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'super_admin',
    ])->assertSessionHasNoErrors();

    expect(User::where('email', 'new@example.com')->sole()->role)->toBeNull();
});

test('the migration keeps the access of existing users', function (): void {
    $migration = require collect(glob(database_path('migrations/*_replace_admin_flags_with_role_on_users_table.php')))->sole();
    $users = User::factory()->count(4)->create();
    $migration->down();
    DB::table('users')->where('id', $users[1]->id)->update(['is_admin' => true]);
    DB::table('users')->where('id', $users[2]->id)->update(['is_super_admin' => true]);
    DB::table('users')->where('id', $users[3]->id)->update(['is_admin' => true, 'is_super_admin' => true]);

    $migration->up();

    expect(User::orderBy('id')->get()->pluck('role')->all())->toBe([null, Role::Admin, Role::SuperAdmin, Role::SuperAdmin])
        ->and(Schema::hasColumn('users', 'is_admin'))->toBeFalse();
});
