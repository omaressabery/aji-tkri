<?php

use App\Http\Controllers\SitemapController;
use App\Livewire\Admin\Cities as AdminCities;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Messages as AdminMessages;
use App\Livewire\Admin\PropertyTypes as AdminPropertyTypes;
use App\Livewire\Admin\Properties as AdminProperties;
use App\Livewire\Admin\Settings as AdminSettings;
use App\Livewire\Admin\Users as AdminUsers;
use App\Livewire\Chat\Index as ChatIndex;
use App\Livewire\Favorites;
use App\Livewire\Home;
use App\Livewire\Owner\Dashboard as OwnerDashboard;
use App\Livewire\Owner\PropertyForm;
use App\Livewire\Owner\PropertyGallery;
use App\Livewire\Owner\PropertyList;
use App\Livewire\PropertyShow;
use App\Livewire\PropertySearch;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/properties', PropertySearch::class)->name('properties.index');
Route::get('/properties/{property:slug}', PropertyShow::class)->name('properties.show');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/favorites', Favorites::class)->name('favorites.index');

    Route::get('/messages', ChatIndex::class)->name('chat.index');

    Route::get('/dashboard', OwnerDashboard::class)->name('dashboard');

    Route::middleware('role:owner|admin')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/properties', PropertyList::class)->name('properties.index');
        Route::get('/properties/create', PropertyForm::class)->name('properties.create');
        Route::get('/properties/{property:id}/edit', PropertyForm::class)->name('properties.edit');
        Route::get('/properties/{property:id}/gallery', PropertyGallery::class)->name('properties.gallery');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('/users', AdminUsers::class)->name('users');
        Route::get('/properties', AdminProperties::class)->name('properties');
        Route::get('/cities', AdminCities::class)->name('cities');
        Route::get('/property-types', AdminPropertyTypes::class)->name('property-types');
        Route::get('/messages', AdminMessages::class)->name('messages');
        Route::get('/settings', AdminSettings::class)->name('settings');
    });
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
