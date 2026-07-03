<?php

namespace App\Livewire\Admin;

use App\Models\City;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Cities extends Component
{
    public ?int $editingId = null;

    public string $name_fr = '';

    public string $name_ar = '';

    public string $name_en = '';

    public string $error = '';

    public function edit(City $city): void
    {
        $this->editingId = $city->id;
        $this->name_fr = $city->name_fr;
        $this->name_ar = $city->name_ar;
        $this->name_en = $city->name_en;
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'name_fr', 'name_ar', 'name_en']);
    }

    public function save(): void
    {
        $this->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
        ]);

        $slug = Str::slug($this->name_fr);

        if ($this->editingId) {
            City::findOrFail($this->editingId)->update([
                'name_fr' => $this->name_fr,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $slug,
            ]);
        } else {
            City::create([
                'name_fr' => $this->name_fr,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'slug' => $slug,
                'is_active' => true,
            ]);
        }

        $this->cancel();
    }

    public function toggleActive(City $city): void
    {
        $city->update(['is_active' => ! $city->is_active]);
    }

    public function delete(City $city): void
    {
        if ($city->properties()->exists()) {
            $this->error = __('messages.common.cannot_delete_in_use');

            return;
        }

        $city->delete();
    }

    public function render()
    {
        return view('livewire.admin.cities', [
            'cities' => City::withCount('properties')->orderBy('name_fr')->get(),
        ]);
    }
}
