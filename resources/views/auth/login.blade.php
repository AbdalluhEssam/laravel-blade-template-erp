@extends('layouts.auth')

@section('content')
    {{-- SG Logo / Brand --}}
    <div class="mb-8 text-start">
        <h1 class="text-2xl font-bold text-[hsl(var(--sg-foreground))]">{{ __('auth.sign_in') }}</h1>
        <p class="mt-1 text-sm text-[hsl(var(--sg-muted-foreground))]">{{ __('auth.sign_in_subtitle') }}</p>
    </div>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="mb-4 rounded-[12px] border border-[hsl(var(--sg-destructive)/0.3)] bg-[hsl(var(--sg-destructive)/0.08)] px-4 py-3 text-sm text-[hsl(var(--sg-destructive))]">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
        @csrf

        {{-- Email --}}
        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                class="sg-input @error('email') border-[hsl(var(--sg-destructive))] @enderror"
                placeholder="admin@sg-platform.com"
                aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
            />
            @error('email')
                <p id="email-error" class="text-xs text-[hsl(var(--sg-destructive))]">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.password') }}</label>
                <a href="{{ route('password.forgot') }}" class="text-xs text-[hsl(var(--sg-primary))] hover:underline">{{ __('auth.forgot_password') }}</a>
            </div>
            <div class="relative" x-data="{ show: false }">
                <input
                    :type="show ? 'text' : 'password'"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="sg-input pe-10 @error('password') border-[hsl(var(--sg-destructive))] @enderror"
                    placeholder="••••••••"
                />
                <button type="button" @click="show = !show" class="absolute inset-y-0 end-0 flex items-center pe-3 text-[hsl(var(--sg-muted-foreground))] hover:text-[hsl(var(--sg-foreground))]" tabindex="-1">
                    <svg x-show="!show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
        </div>

        {{-- Remember --}}
        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember" name="remember" class="h-4 w-4 rounded border-[hsl(var(--sg-border))] text-[hsl(var(--sg-primary))] focus:ring-[hsl(var(--sg-primary))]" />
            <label for="remember" class="text-sm text-[hsl(var(--sg-muted-foreground))]">{{ __('auth.remember_me') }}</label>
        </div>

        {{-- Submit --}}
        <button type="submit" class="sg-btn sg-btn-default w-full justify-center h-10 text-sm font-semibold">
            {{ __('auth.sign_in') }}
        </button>

        {{-- Register link --}}
        <p class="text-center text-sm text-[hsl(var(--sg-muted-foreground))]">
            {{ __('auth.dont_have_account') }}
            <a href="{{ route('register') }}" class="font-medium text-[hsl(var(--sg-primary))] hover:underline">{{ __('auth.sign_up') }}</a>
        </p>
    </form>
@endsection
