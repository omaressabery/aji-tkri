<?php

namespace App\Livewire\Owner;

use App\Models\Contact;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $properties = Auth::user()->properties();

        $stats = [
            'total' => (clone $properties)->count(),
            'published' => (clone $properties)->where('status', 'published')->count(),
            'drafts' => (clone $properties)->where('status', 'draft')->count(),
            'views' => (clone $properties)->sum('views_count'),
            'favorites' => Favorite::whereIn('property_id', (clone $properties)->pluck('id'))->count(),
            'messages' => Contact::whereIn('property_id', (clone $properties)->pluck('id'))->count(),
        ];

        $recentProperties = (clone $properties)->latest()->limit(5)->get();
        $recentMessages = Contact::whereIn('property_id', (clone $properties)->pluck('id'))
            ->with('property')->latest()->limit(5)->get();

        return view('livewire.owner.dashboard', [
            'stats' => $stats,
            'recentProperties' => $recentProperties,
            'recentMessages' => $recentMessages,
        ]);
    }
}
