<?php

namespace App\Livewire\Owner;

use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class PropertyList extends Component
{
    use WithPagination;

    public function delete(Property $property): void
    {
        $this->authorize('delete', $property);

        $property->delete();
    }

    public function render()
    {
        $properties = Property::query()
            ->where('user_id', Auth::id())
            ->with(['city', 'propertyType'])
            ->latest()
            ->paginate(10);

        return view('livewire.owner.property-list', [
            'properties' => $properties,
        ]);
    }
}
