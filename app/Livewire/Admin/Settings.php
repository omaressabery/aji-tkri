<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Settings extends Component
{
    public string $site_name = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public string $contact_address = '';

    public string $meta_description = '';

    public bool $ads_enabled = false;

    /** @var array<string, string> */
    public array $ad_slots = [];

    public function mount(): void
    {
        $this->site_name = Setting::get('site_name', config('app.name'));
        $this->contact_email = Setting::get('contact_email', 'contact@immo-maroc.ma');
        $this->contact_phone = Setting::get('contact_phone', '+212 5 22 00 00 00');
        $this->contact_address = Setting::get('contact_address', 'Casablanca, Maroc');
        $this->meta_description = Setting::get('meta_description', '');

        $this->ads_enabled = (bool) Setting::get('ads_enabled', false);

        foreach (config('ads.slots') as $key => $meta) {
            $this->ad_slots[$key] = (string) Setting::get("ad_slot_{$key}", '');
        }
    }

    public function save(): void
    {
        $this->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'ad_slots.*' => ['nullable', 'string', 'max:5000'],
        ]);

        Setting::set('site_name', $this->site_name);
        Setting::set('contact_email', $this->contact_email);
        Setting::set('contact_phone', $this->contact_phone);
        Setting::set('contact_address', $this->contact_address);
        Setting::set('meta_description', $this->meta_description);

        Setting::set('ads_enabled', $this->ads_enabled ? '1' : '');

        foreach ($this->ad_slots as $key => $code) {
            Setting::set("ad_slot_{$key}", $code);
        }

        session()->flash('status', __('messages.common.success'));
    }

    public function render()
    {
        return view('livewire.admin.settings', [
            'slotDefinitions' => config('ads.slots'),
        ]);
    }
}
