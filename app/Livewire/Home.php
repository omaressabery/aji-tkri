<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Property;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.site')]
class Home extends Component
{
    public string $keyword = '';

    public ?string $city = null;

    public ?string $transaction_type = null;

    public function search()
    {
        return redirect()->route('properties.index', array_filter([
            'keyword' => $this->keyword,
            'city' => $this->city,
            'transaction_type' => $this->transaction_type,
        ]));
    }

    public function render()
    {
        return view('livewire.home', [
            'cities' => City::active()->orderBy('name_fr')->get(),
            'stats' => [
                'properties' => Property::published()->count(),
                'cities' => City::active()->count(),
                'users' => User::count(),
            ],
            'latestProperties' => Property::published()->with(['city', 'propertyType', 'mainImage'])
                ->latest('published_at')->limit(8)->get(),
            'popularProperties' => Property::published()->with(['city', 'propertyType', 'mainImage'])
                ->orderByDesc('views_count')->limit(8)->get(),
            'saleProperties' => Property::published()->forSale()->with(['city', 'propertyType', 'mainImage'])
                ->latest('published_at')->limit(4)->get(),
            'rentProperties' => Property::published()->forRent()->with(['city', 'propertyType', 'mainImage'])
                ->latest('published_at')->limit(4)->get(),
        ]);
    }
}
