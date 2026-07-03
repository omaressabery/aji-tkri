<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-sm p-8">
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-gray-900">{{ __('messages.auth.login_title') }}</h1>
        <p class="mt-1 text-sm text-gray-500">{{ __('messages.auth.login_subtitle') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form wire:submit="login" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('messages.auth.field_email')" />
            <x-text-input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('messages.auth.field_password')" />
            <x-text-input wire:model="form.password" id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('messages.auth.remember_me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-primary-700 hover:underline" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('messages.auth.forgot_password') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center py-3">
            {{ __('messages.auth.sign_in') }}
        </x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-gray-500">
        {{ __('messages.auth.no_account') }}
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-primary-700 hover:underline">
            {{ __('messages.auth.create_account') }}
        </a>
    </p>
</div>
