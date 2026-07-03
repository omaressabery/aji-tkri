<?php

namespace App\Livewire\Owner;

use App\Models\City;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class PropertyForm extends Component
{
    public ?Property $property = null;

    public string $title = '';

    public string $description = '';

    public string $transaction_type = 'vente';

    public string $rental_period = 'mois';

    public ?int $city_id = null;

    public ?int $property_type_id = null;

    public ?float $price = null;

    public ?int $surface = null;

    public ?int $bedrooms = null;

    public ?int $living_rooms = null;

    public ?int $bathrooms = null;

    public ?string $floor = null;

    public ?int $construction_year = null;

    public ?string $neighborhood = null;

    public ?string $address = null;

    public ?float $latitude = null;

    public ?float $longitude = null;

    public bool $garage = false;

    public bool $garden = false;

    public bool $pool = false;

    public bool $terrace = false;

    public bool $balcony = false;

    public bool $elevator = false;

    public bool $air_conditioning = false;

    public bool $security = false;

    public string $status = 'draft';

    public function mount(?Property $property = null): void
    {
        if ($property && $property->exists) {
            $this->authorize('update', $property);

            $this->property = $property;
            $this->fill($property->only([
                'title', 'description', 'transaction_type', 'rental_period', 'city_id', 'property_type_id',
                'price', 'surface', 'bedrooms', 'living_rooms', 'bathrooms', 'floor',
                'construction_year', 'neighborhood', 'address', 'latitude', 'longitude', 'garage', 'garden',
                'pool', 'terrace', 'balcony', 'elevator', 'air_conditioning', 'security', 'status',
            ]));
            $this->rental_period = $property->rental_period ?? 'mois';
        } else {
            $this->authorize('create', Property::class);
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'transaction_type' => ['required', 'in:vente,location'],
            'rental_period' => ['required_if:transaction_type,location', 'nullable', 'in:jour,mois'],
            'city_id' => ['required', 'exists:cities,id'],
            'property_type_id' => ['required', 'exists:property_types,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'surface' => ['nullable', 'integer', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'living_rooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:20'],
            'floor' => ['nullable', 'string', 'max:50'],
            'construction_year' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'neighborhood' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:draft,published'],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $validated['garage'] = $this->garage;
        $validated['garden'] = $this->garden;
        $validated['pool'] = $this->pool;
        $validated['terrace'] = $this->terrace;
        $validated['balcony'] = $this->balcony;
        $validated['elevator'] = $this->elevator;
        $validated['air_conditioning'] = $this->air_conditioning;
        $validated['security'] = $this->security;

        if ($validated['status'] === 'published' && (! $this->property || ! $this->property->published_at)) {
            $validated['published_at'] = now();
        }

        if ($this->property) {
            $this->property->update($validated);
            $property = $this->property;
        } else {
            $validated['user_id'] = Auth::id();
            $property = Property::create($validated);
        }

        session()->flash('status', __('messages.common.success'));

        return redirect()->route('owner.properties.gallery', $property);
    }

    public function render()
    {
        return view('livewire.owner.property-form', [
            'cities' => City::active()->orderBy('name_fr')->get(),
            'propertyTypes' => PropertyType::active()->orderBy('name_fr')->get(),
        ]);
    }
}
