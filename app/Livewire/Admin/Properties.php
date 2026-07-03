<?php

namespace App\Livewire\Admin;

use App\Models\Property;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class Properties extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleActive(Property $property): void
    {
        $property->update(['is_active' => ! $property->is_active]);
    }

    public function toggleFeatured(Property $property): void
    {
        $property->update(['is_featured' => ! $property->is_featured]);
    }

    public function delete(Property $property): void
    {
        $property->delete();
    }

    public function render()
    {
        $properties = Property::query()
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->with(['owner', 'city'])
            ->latest()
            ->paginate(15);

        return view('livewire.admin.properties', [
            'properties' => $properties,
        ]);
    }
}
