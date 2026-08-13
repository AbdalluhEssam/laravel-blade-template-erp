<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs space-y-4">
    <div class="text-start">
        <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('settings.cards.advanced') }}</h3>
        <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('settings.descs.advanced') }}</p>
    </div>
    <div class="rounded-[12px] border border-[hsl(var(--sg-destructive)/0.3)] bg-[hsl(var(--sg-destructive)/0.05)] p-4 space-y-3">
        <p class="text-xs font-semibold text-[hsl(var(--sg-destructive))]">Danger Zone</p>
        <div class="flex items-center justify-between">
            <div class="text-start">
                <p class="text-sm text-[hsl(var(--sg-foreground))]">{{ __('settings.advanced.flush_cache') }}</p>
                <p class="text-xs text-[hsl(var(--sg-muted-foreground))]">Clear Redis / in-memory caches</p>
            </div>
            <button class="sg-btn sg-btn-outline sg-btn-sm border-[hsl(var(--sg-destructive))] text-[hsl(var(--sg-destructive))] hover:bg-[hsl(var(--sg-destructive)/0.1)]">Flush</button>
        </div>
        <div class="flex items-center justify-between">
            <div class="text-start">
                <p class="text-sm text-[hsl(var(--sg-foreground))]">{{ __('settings.advanced.export_diagnostics') }}</p>
                <p class="text-xs text-[hsl(var(--sg-muted-foreground))]">Download system diagnostic bundle</p>
            </div>
            <button class="sg-btn sg-btn-outline sg-btn-sm">Export</button>
        </div>
    </div>
</div>
