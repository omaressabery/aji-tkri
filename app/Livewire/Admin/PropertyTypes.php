<?php

namespace App\Livewire\Admin;

use App\Models\PropertyType;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class PropertyTypes extends Component
{
    public ?int $editingId = null;

    public string $name_fr = '';

    public string $name_ar = '';

    public string $name_en = '';

    public string $icon = 'home';

    public string $error = '';

    public function edit(PropertyType $type): void
    {
        $this->editingId = $type->id;
        $this->name_fr = $type->name_fr;
        $this->name_ar = $type->name_ar;
        $this->name_en = $type->name_en;
        $this->icon = $type->icon ?? 'home';
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'name_fr', 'name_ar', 'name_en', 'icon']);
        $this->icon = 'home';
    }

    public function save(): void
    {
        $this->validate([
            'name_fr' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $slug = Str::slug($this->name_fr);

        if ($this->editingId) {
            PropertyType::findOrFail($this->editingId)->update([
                'name_fr' => $this->name_fr,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'icon' => $this->icon,
                'slug' => $slug,
            ]);
        } else {
            PropertyType::create([
                'name_fr' => $this->name_fr,
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
                'icon' => $this->icon,
                'slug' => $slug,
                'is_active' => true,
            ]);
        }

        $this->cancel();
    }

    public function toggleActive(PropertyType $type): void
    {
        $type->update(['is_active' => ! $type->is_active]);
    }

    public function delete(PropertyType $type): void
    {
        if ($type->properties()->exists()) {
            $this->error = __('messages.common.cannot_delete_in_use');

            return;
        }

        $type->delete();
    }

    public function render()
    {
        return view('livewire.admin.property-types', [
            'types' => PropertyType::withCount('properties')->orderBy('name_fr')->get(),
        ]);
    }
}
