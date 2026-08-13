<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
    <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))] mb-1 text-start">{{ __('settings.company.title') }}</h3>
    <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mb-5 text-start">{{ __('settings.company.desc') }}</p>
    <form method="POST" action="{{ route('settings.update') }}?tab=company" class="space-y-4">
        @csrf
        @foreach([
            ['key' => 'company_name', 'type' => 'text', 'placeholder' => 'SG Group'],
            ['key' => 'legal_name',   'type' => 'text', 'placeholder' => 'Saudi Gulf Group for Trading LLC'],
            ['key' => 'cr_number',    'type' => 'text', 'placeholder' => '1234567890'],
            ['key' => 'vat_number',   'type' => 'text', 'placeholder' => '300000000000003'],
            ['key' => 'email',        'type' => 'email','placeholder' => 'info@sg-group.com'],
            ['key' => 'phone',        'type' => 'tel',  'placeholder' => '+20 2 1234 5678'],
            ['key' => 'website',      'type' => 'url',  'placeholder' => 'https://sg-group.com'],
        ] as $field)
            <div class="space-y-1">
                <label for="setting_{{ $field['key'] }}" class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.company.' . $field['key']) }}</label>
                <input type="{{ $field['type'] }}" id="setting_{{ $field['key'] }}" name="{{ $field['key'] }}" placeholder="{{ $field['placeholder'] }}" class="sg-input" />
            </div>
        @endforeach

        {{-- Country --}}
        <div class="space-y-1">
            <label class="block text-xs font-medium text-[hsl(var(--sg-foreground))] text-start">{{ __('settings.company.country') }}</label>
            <select class="sg-input">
                @foreach(config('sg-platform.countries', []) as $code => $country)
                    <option value="{{ $code }}" {{ $code === 'EG' ? 'selected' : '' }}>{{ $country['flag'] }} {{ $country['name'] }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="sg-btn sg-btn-default w-full justify-center mt-2">
            {{ __('settings.company.save') }}
        </button>
    </form>
</div>
