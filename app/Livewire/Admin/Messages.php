<?php

namespace App\Livewire\Admin;

use App\Models\Contact;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class Messages extends Component
{
    use WithPagination;

    public ?int $viewingId = null;

    public function view(Contact $contact): void
    {
        $this->viewingId = $contact->id;

        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }
    }

    public function closeView(): void
    {
        $this->viewingId = null;
    }

    public function delete(Contact $contact): void
    {
        if ($this->viewingId === $contact->id) {
            $this->viewingId = null;
        }

        $contact->delete();
    }

    public function render()
    {
        return view('livewire.admin.messages', [
            'messages' => Contact::with('property')->latest()->paginate(15),
            'viewing' => $this->viewingId ? Contact::with('property')->find($this->viewingId) : null,
        ]);
    }
}
