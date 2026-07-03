<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.site')]
class Favorites extends Component
{
    use WithPagination;

    public function render()
    {
        $properties = Property::query()
            ->whereHas('favorites', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['city', 'propertyType', 'mainImage'])
            ->latest()
            ->paginate(12);

        return view('livewire.favorites', [
            'properties' => $properties,
        ]);
    }
}
