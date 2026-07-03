<?php

namespace App\Livewire;

use App\Models\Property;
use Livewire\Attributes\On;
use Livewire\Component;

class FavoriteButton extends Component
{
    public Property $property;

    public bool $isFavorite = false;

    public function mount(Property $property): void
    {
        $this->property = $property;

        $this->isFavorite = auth()->check()
            && $property->favorites()->where('user_id', auth()->id())->exists();
    }

    public function toggle()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $favorite = $this->property->favorites()->where('user_id', auth()->id())->first();

        if ($favorite) {
            $favorite->delete();
            $this->isFavorite = false;
        } else {
            $this->property->favorites()->create(['user_id' => auth()->id()]);
            $this->isFavorite = true;
        }

        $this->dispatch('favorite-updated');
    }

    public function render()
    {
        return view('livewire.favorite-button');
    }
}
