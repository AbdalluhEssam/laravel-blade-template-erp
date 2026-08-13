@extends('layouts.auth')
@section('content')
    <div class="mb-8 text-start">
        <h1 class="text-2xl font-bold text-[hsl(var(--sg-foreground))]">{{ __('auth.forgot_password') }}</h1>
        <p class="mt-1 text-sm text-[hsl(var(--sg-muted-foreground))]">Enter your email to receive a password reset link.</p>
    </div>
    <form method="POST" action="#" class="space-y-5">
        @csrf
        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.email') }}</label>
            <input type="email" id="email" name="email" required class="sg-input" placeholder="email@example.com" />
        </div>
        <button type="submit" class="sg-btn sg-btn-default w-full justify-center h-10 text-sm font-semibold">{{ __('auth.send_reset_link') }}</button>
        <p class="text-center text-sm text-[hsl(var(--sg-muted-foreground))]">
            <a href="{{ route('login') }}" class="text-[hsl(var(--sg-primary))] hover:underline flex items-center justify-center gap-1">
                <svg class="h-3.5 w-3.5 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                {{ __('auth.sign_in') }}
            </a>
        </p>
    </form>
@endsection
