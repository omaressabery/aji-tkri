<?php

namespace App\Livewire;

use App\Models\Contact;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.site')]
class PropertyShow extends Component
{
    public Property $property;

    public string $contact_name = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public string $contact_message = '';

    public bool $messageSent = false;

    public function mount(Property $property): void
    {
        abort_unless(
            ($property->status === 'published' && $property->is_active)
                || (Auth::check() && (Auth::user()->hasRole('admin') || Auth::id() === $property->user_id)),
            404
        );

        $this->property = $property;
        $property->increment('views_count');

        if (Auth::check()) {
            $this->contact_name = Auth::user()->name;
            $this->contact_email = Auth::user()->email;
            $this->contact_phone = Auth::user()->phone ?? '';
        }
    }

    public function sendMessage(): void
    {
        $validated = $this->validate([
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_message' => ['required', 'string', 'max:2000'],
        ], [], [
            'contact_name' => __('validation.attributes.name'),
            'contact_email' => __('validation.attributes.email'),
            'contact_phone' => __('validation.attributes.phone'),
            'contact_message' => __('validation.attributes.message'),
        ]);

        Contact::create([
            'property_id' => $this->property->id,
            'user_id' => Auth::id(),
            'name' => $validated['contact_name'],
            'email' => $validated['contact_email'],
            'phone' => $validated['contact_phone'],
            'message' => $validated['contact_message'],
        ]);

        $this->contact_message = '';
        $this->messageSent = true;
    }

    public function render()
    {
        $similarProperties = Property::published()
            ->where('id', '!=', $this->property->id)
            ->where('city_id', $this->property->city_id)
            ->where('transaction_type', $this->property->transaction_type)
            ->with(['city', 'propertyType', 'mainImage'])
            ->limit(4)
            ->get();

        return view('livewire.property-show', [
            'similarProperties' => $similarProperties,
        ])->layout('layouts.site', [
            'title' => ($this->property->meta_title ?: $this->property->title).' - Immo Maroc',
            'description' => $this->property->meta_description ?: Str::limit(strip_tags($this->property->description), 155),
        ]);
    }
}
