<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
    <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))] mb-1 text-start">{{ __('settings.regional.title') }}</h3>
    <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mb-5 text-start">{{ __('settings.regional.desc') }}</p>
    <form method="POST" action="{{ route('settings.update') }}?tab=localization" class="space-y-4">
        @csrf
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.regional.language') }}</label>
            <select class="sg-input">
                @foreach($supportedLocales ?? [] as $code => $locale)
                    <option value="{{ $code }}" {{ app()->getLocale() === $code ? 'selected' : '' }}>{{ $locale['flag'] }} {{ $locale['native'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.regional.currency') }}</label>
            <select class="sg-input">
                @foreach(config('sg-platform.currencies', []) as $code => $currency)
                    <option value="{{ $code }}" {{ $code === 'EGP' ? 'selected' : '' }}>{{ $currency['symbol'] }} {{ $code }} — {{ $currency['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.regional.date_format') }}</label>
            <select class="sg-input">
                <option>DD/MM/YYYY</option><option>MM/DD/YYYY</option><option selected>YYYY-MM-DD</option>
            </select>
        </div>
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.regional.timezone') }}</label>
            <select class="sg-input">
                <option selected>Africa/Cairo (UTC+2)</option>
                <option>Asia/Riyadh (UTC+3)</option>
                <option>Asia/Dubai (UTC+4)</option>
            </select>
        </div>
        <button type="submit" class="sg-btn sg-btn-default w-full justify-center mt-2">{{ __('settings.regional.save') }}</button>
    </form>
</div>
