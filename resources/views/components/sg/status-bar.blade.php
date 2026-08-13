{{-- Status Bar — bottom info bar --}}
<footer class="h-[28px] flex items-center justify-between px-4 sm:px-6 border-t border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-background))] shrink-0" role="contentinfo">
    <div class="flex items-center gap-3 text-[10px] text-[hsl(var(--sg-muted-foreground))]">
        <span class="flex items-center gap-1">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-[hsl(var(--sg-success))]"></span>
            {{ __('common.connected') }}
        </span>
        <span class="hidden sm:inline">·</span>
        <span class="hidden sm:inline">{{ $currentCurrency ?? 'EGP' }}</span>
        <span class="hidden sm:inline">·</span>
        <span class="hidden sm:inline" x-text="new Date().toLocaleDateString('{{ app()->getLocale() === 'ar' ? 'ar-EG' : 'en-US' }}', {weekday:'short',year:'numeric',month:'short',day:'numeric'})"></span>
    </div>
    <div class="flex items-center gap-2 text-[10px] text-[hsl(var(--sg-muted-foreground))]">
        <span class="hidden sm:inline" x-text="$store.companySwitcher.current.name"></span>
        <span>·</span>
        <span>{{ __('common.app_name') }} v1.0</span>
    </div>
</footer>
