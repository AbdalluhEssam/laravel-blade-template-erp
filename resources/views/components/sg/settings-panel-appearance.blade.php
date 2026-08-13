<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
    <h3 class="text-sm font-semibold text-[hsl(var(--sg-foreground))] mb-1 text-start">{{ __('settings.appearance.title') }}</h3>
    <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mb-5 text-start">{{ __('settings.appearance.desc') }}</p>

    <div class="space-y-5">
        {{-- Theme selector --}}
        <div>
            <p class="text-xs font-medium text-[hsl(var(--sg-foreground))] mb-2 text-start">{{ __('settings.appearance.theme') }}</p>
            <div class="grid grid-cols-3 gap-2" x-data>
                @foreach(['light' => 'sun', 'dark' => 'moon', 'system' => 'monitor'] as $theme => $icon)
                    <button
                        @click="$store.theme.set('{{ $theme }}')"
                        :class="$store.theme.value === '{{ $theme }}' ? 'border-[hsl(var(--sg-primary))] bg-[hsl(var(--sg-primary)/0.05)] text-[hsl(var(--sg-primary))]' : 'border-[hsl(var(--sg-border))] text-[hsl(var(--sg-muted-foreground))] hover:border-[hsl(var(--sg-primary)/0.5)]'"
                        class="flex flex-col items-center gap-2 rounded-[12px] border p-3 transition-all text-xs font-medium"
                    >
                        @include('components.sg.icon', ['name' => $icon === 'sun' ? 'dollar-sign' : ($icon === 'moon' ? 'arrow-down-right' : 'settings'), 'class' => 'h-4 w-4'])
                        {{ __('settings.appearance.' . $theme) }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Density --}}
        <div>
            <p class="text-xs font-medium text-[hsl(var(--sg-foreground))] mb-2 text-start">{{ __('settings.appearance.density') }}</p>
            <div class="flex items-center rounded-[8px] border border-[hsl(var(--sg-border))] p-0.5" x-data="{ density: 'comfortable' }">
                @foreach(['compact', 'comfortable'] as $d)
                    <button
                        @click="density = '{{ $d }}'"
                        :class="density === '{{ $d }}' ? 'bg-[hsl(var(--sg-primary))] text-white shadow-xs' : 'text-[hsl(var(--sg-muted-foreground))] hover:text-[hsl(var(--sg-foreground))]'"
                        class="flex-1 py-1.5 rounded-[6px] text-xs font-medium transition-all"
                    >{{ __('settings.appearance.' . $d) }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <button class="sg-btn sg-btn-default w-full justify-center mt-5">{{ __('settings.appearance.save') }}</button>
</div>
