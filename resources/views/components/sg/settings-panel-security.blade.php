<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs space-y-5">
    <div class="text-start">
        <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('settings.security.title') }}</h3>
        <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('settings.security.desc') }}</p>
    </div>
    <form class="space-y-4" method="POST">@csrf
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.security.min_length') }}</label>
            <input type="number" min="8" max="128" value="12" class="sg-input" />
        </div>
        <div class="flex items-start justify-between gap-4 rounded-[12px] border border-[hsl(var(--sg-border))] p-3">
            <div class="text-start">
                <p class="text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('settings.security.two_factor') }}</p>
                <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('settings.security.enable_2fa') }}</p>
            </div>
            <button type="button" x-data="{ on: false }" @click="on = !on"
                :class="on ? 'bg-[hsl(var(--sg-primary))]' : 'bg-[hsl(var(--sg-muted))]'"
                class="relative inline-flex h-6 w-11 flex-shrink-0 rounded-full transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-[hsl(var(--sg-ring))]">
                <span :class="on ? 'translate-x-5' : 'translate-x-0.5'" class="inline-block h-5 w-5 mt-0.5 rounded-full bg-white shadow-sm transition-transform duration-200 ease-in-out"></span>
            </button>
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.security.timeout') }}</label>
            <select class="sg-input">
                <option>15 minutes</option><option selected>30 minutes</option><option>1 hour</option><option>4 hours</option><option>8 hours</option>
            </select>
        </div>
        <button type="submit" class="sg-btn sg-btn-default w-full justify-center">{{ __('settings.security.save') }}</button>
    </form>
</div>
