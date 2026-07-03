<?php

namespace App\Livewire\Admin;

use App\Models\City;
use App\Models\Contact;
use App\Models\Property;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'properties' => Property::count(),
            'published' => Property::where('status', 'published')->count(),
            'users' => User::count(),
            'cities' => City::count(),
            'messages' => Contact::count(),
            'unread_messages' => Contact::where('is_read', false)->count(),
        ];

        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'recentProperties' => Property::with(['owner', 'city'])->latest()->limit(6)->get(),
            'recentUsers' => User::latest()->limit(6)->get(),
        ]);
    }
}
