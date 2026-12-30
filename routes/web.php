<?php

use App\Http\Controllers\MenuDisplayController;
use App\Livewire\Admin\Sponsors\Index as SponsorsIndex;
use App\Permission;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::display')->name('home');
Route::livewire('/track', 'pages::track')->name('track');

// The menu on the TVs. Without the web group, so a player that checks for changes all day gets no
// session or cookies, and with an ETag, so an unchanged menu is answered without a body.
Route::withoutMiddleware('web')
    ->middleware('cache.headers:public;no_cache;etag')
    ->group(function () {
        Route::get('menu', [MenuDisplayController::class, 'index'])->name('menu.index');
        Route::get('menu/{slug}', [MenuDisplayController::class, 'show'])->name('menu.show');
    });

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

// The protected screens. Which role may open which screen is decided in App\Role.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::kitchen')->can(Permission::ManageKitchenOrders)->name('dashboard');
    Route::livewire('menu-management', 'pages::menu-management')->can(Permission::ChangeMenuAvailability)->name('menu-management');
    Route::livewire('messages', 'pages::messages')->can(Permission::ManageMessages)->name('messages');
    Route::livewire('feedback', 'pages::feedback')->can(Permission::ViewFeedback)->name('feedback');
    Route::livewire('orders', 'pages::orders')->can(Permission::ViewOrderHistory)->name('orders');
    Route::livewire('tv-control', 'pages::screen')->can(Permission::ControlTv)->name('tv-control');
    Route::livewire('users', 'pages::users')->can(Permission::ManageUsers)->name('users');
    Route::livewire('sponsors', SponsorsIndex::class)->can(Permission::ManageSponsors)->name('sponsors.index');
});

require __DIR__.'/settings.php';
