<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-sm p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">{{ __('messages.auth.verify_email_title') }}</h1>
        <p class="mt-2 text-sm text-gray-500">{{ __('messages.auth.verify_email_text') }}</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-6" :status="__('messages.auth.verify_email_sent')" />
    @endif

    <div class="flex items-center justify-between">
        <x-primary-button wire:click="sendVerification">
            {{ __('messages.auth.resend_verification') }}
        </x-primary-button>

        <button wire:click="logout" type="submit" class="text-sm text-gray-500 hover:text-gray-800 hover:underline">
            {{ __('messages.nav.logout') }}
        </button>
    </div>
</div>
