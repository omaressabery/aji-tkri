<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Property;
use App\Models\PropertyType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.site')]
class PropertySearch extends Component
{
    use WithPagination;

    #[Url(as: 'keyword', history: true)]
    public string $keyword = '';

    #[Url(as: 'city', history: true)]
    public string $city = '';

    #[Url(as: 'neighborhood', history: true)]
    public string $neighborhood = '';

    #[Url(as: 'type', history: true)]
    public string $property_type = '';

    #[Url(as: 'transaction_type', history: true)]
    public string $transaction_type = '';

    #[Url(as: 'rental_period', history: true)]
    public string $rental_period = '';

    #[Url(as: 'min_price', history: true)]
    public ?int $min_price = null;

    #[Url(as: 'max_price', history: true)]
    public ?int $max_price = null;

    #[Url(as: 'bedrooms', history: true)]
    public ?int $bedrooms = null;

    #[Url(as: 'min_surface', history: true)]
    public ?int $min_surface = null;

    #[Url(as: 'max_surface', history: true)]
    public ?int $max_surface = null;

    #[Url(as: 'sort', history: true)]
    public string $sort = 'newest';

    public function updating($property): void
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset([
            'keyword', 'city', 'neighborhood', 'property_type', 'transaction_type', 'rental_period',
            'min_price', 'max_price', 'bedrooms', 'min_surface', 'max_surface',
        ]);
        $this->sort = 'newest';
        $this->resetPage();
    }

    public function render()
    {
        $query = Property::query()->published()->with(['city', 'propertyType', 'mainImage']);

        if ($this->keyword !== '') {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->keyword}%")
                    ->orWhere('description', 'like', "%{$this->keyword}%")
                    ->orWhere('neighborhood', 'like', "%{$this->keyword}%");
            });
        }

        if ($this->city !== '') {
            $query->whereHas('city', fn ($q) => $q->where('slug', $this->city));
        }

        if ($this->neighborhood !== '') {
            $query->where('neighborhood', 'like', "%{$this->neighborhood}%");
        }

        if ($this->property_type !== '') {
            $query->whereHas('propertyType', fn ($q) => $q->where('slug', $this->property_type));
        }

        if ($this->transaction_type !== '') {
            $query->where('transaction_type', $this->transaction_type);
        }

        if ($this->rental_period !== '') {
            $query->where('transaction_type', 'location')->where('rental_period', $this->rental_period);
        }

        if ($this->min_price) {
            $query->where('price', '>=', $this->min_price);
        }

        if ($this->max_price) {
            $query->where('price', '<=', $this->max_price);
        }

        if ($this->bedrooms) {
            $query->where('bedrooms', '>=', $this->bedrooms);
        }

        if ($this->min_surface) {
            $query->where('surface', '>=', $this->min_surface);
        }

        if ($this->max_surface) {
            $query->where('surface', '<=', $this->max_surface);
        }

        match ($this->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'surface' => $query->orderByDesc('surface'),
            default => $query->latest('published_at'),
        };

        return view('livewire.property-search', [
            'properties' => $query->paginate(12),
            'cities' => City::active()->orderBy('name_fr')->get(),
            'propertyTypes' => PropertyType::active()->orderBy('name_fr')->get(),
        ])->layout('layouts.site', [
            'title' => __('messages.search.title').' - Immo Maroc',
            'description' => __('messages.home.hero_subtitle'),
        ]);
    }
}
