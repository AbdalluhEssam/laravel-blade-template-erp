@extends('layouts.auth')

@section('content')
    <div class="mb-8 text-start">
        <h1 class="text-2xl font-bold text-[hsl(var(--sg-foreground))]">{{ __('auth.sign_up') }}</h1>
        <p class="mt-1 text-sm text-[hsl(var(--sg-muted-foreground))]">{{ __('auth.sign_up_subtitle') }}</p>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-[12px] border border-[hsl(var(--sg-destructive)/0.3)] bg-[hsl(var(--sg-destructive)/0.08)] px-4 py-3 text-sm text-[hsl(var(--sg-destructive))]">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" class="space-y-5" novalidate>
        @csrf

        <div class="space-y-1.5">
            <label for="name" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.name') }}</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required class="sg-input @error('name') border-[hsl(var(--sg-destructive))] @enderror" placeholder="{{ __('auth.name') }}" />
            @error('name')<p class="text-xs text-[hsl(var(--sg-destructive))]">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.email') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="sg-input @error('email') border-[hsl(var(--sg-destructive))] @enderror" placeholder="email@example.com" />
            @error('email')<p class="text-xs text-[hsl(var(--sg-destructive))]">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="password" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.password') }}</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required class="sg-input @error('password') border-[hsl(var(--sg-destructive))] @enderror" placeholder="••••••••" />
            @error('password')<p class="text-xs text-[hsl(var(--sg-destructive))]">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-1.5">
            <label for="password_confirmation" class="block text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('auth.confirm_password') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required class="sg-input" placeholder="••••••••" />
        </div>

        <button type="submit" class="sg-btn sg-btn-default w-full justify-center h-10 text-sm font-semibold">
            {{ __('auth.sign_up') }}
        </button>

        <p class="text-center text-sm text-[hsl(var(--sg-muted-foreground))]">
            {{ __('auth.already_registered') }}
            <a href="{{ route('login') }}" class="font-medium text-[hsl(var(--sg-primary))] hover:underline">{{ __('auth.sign_in') }}</a>
        </p>
    </form>
@endsection
