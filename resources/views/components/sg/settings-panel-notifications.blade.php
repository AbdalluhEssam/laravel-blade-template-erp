<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs space-y-5">
    <div class="text-start">
        <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('settings.notifications.title') }}</h3>
        <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('settings.notifications.desc') }}</p>
    </div>
    @foreach([
        ['key' => 'email_channel',   'label' => 'settings.notifications.email_channel'],
        ['key' => 'sms_channel',     'label' => 'settings.notifications.sms_channel'],
        ['key' => 'whatsapp_channel','label' => 'settings.notifications.whatsapp_channel'],
        ['key' => 'system_alerts',   'label' => 'settings.notifications.system_alerts'],
        ['key' => 'new_orders',      'label' => 'settings.notifications.new_orders'],
        ['key' => 'payment_due',     'label' => 'settings.notifications.payment_due'],
    ] as $n)
        <div class="flex items-center justify-between gap-4 py-2 border-b border-[hsl(var(--sg-border))] last:border-0">
            <p class="text-sm text-[hsl(var(--sg-foreground))] text-start">{{ __($n['label']) }}</p>
            <button type="button" x-data="{ on: true }" @click="on = !on"
                :class="on ? 'bg-[hsl(var(--sg-primary))]' : 'bg-[hsl(var(--sg-muted))]'"
                class="relative inline-flex h-5 w-9 flex-shrink-0 rounded-full transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-[hsl(var(--sg-ring))]">
                <span :class="on ? 'translate-x-4' : 'translate-x-0.5'" class="inline-block h-4 w-4 mt-0.5 rounded-full bg-white shadow-sm transition-transform duration-200 ease-in-out"></span>
            </button>
        </div>
    @endforeach
    <button class="sg-btn sg-btn-default w-full justify-center">{{ __('settings.notifications.save') }}</button>
</div>
