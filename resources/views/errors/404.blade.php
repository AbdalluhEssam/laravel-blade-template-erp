@extends('layouts.app')
@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh] text-center animate-[fade-in-up_0.3s_ease-out]">
    <div class="mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-[hsl(var(--sg-muted))]">
        <svg class="h-10 w-10 text-[hsl(var(--sg-muted-foreground))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01"/></svg>
    </div>
    <h1 class="text-6xl font-bold text-[hsl(var(--sg-primary))] mb-2">404</h1>
    <h2 class="text-xl font-semibold text-[hsl(var(--sg-foreground))] mb-2">Page Not Found</h2>
    <p class="text-sm text-[hsl(var(--sg-muted-foreground))] max-w-sm mb-8">The page you're looking for doesn't exist or has been moved.</p>
    <div class="flex items-center gap-3">
        <a href="{{ route('dashboard') }}" class="sg-btn sg-btn-default gap-2">
            <svg class="h-4 w-4 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Go to Dashboard
        </a>
        <button onclick="history.back()" class="sg-btn sg-btn-outline">Go Back</button>
    </div>
</div>
@endsection
