{{-- Command Palette (⌘K) --}}
<div
    x-show="$store.commandPalette.open"
    x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[100] flex items-start justify-center pt-[15vh] px-4"
    @keydown.escape.window="$store.commandPalette.hide()"
>
    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/40" @click="$store.commandPalette.hide()"></div>

    {{-- Dialog --}}
    <div
        x-show="$store.commandPalette.open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="relative z-10 w-full max-w-[560px] rounded-[16px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-2xl overflow-hidden"
        role="dialog"
        aria-modal="true"
    >
        {{-- Search input --}}
        <div class="flex items-center gap-3 border-b border-[hsl(var(--sg-border))] px-4 py-3">
            <svg class="h-4 w-4 shrink-0 text-[hsl(var(--sg-muted-foreground))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input
                type="text"
                x-model="$store.commandPalette.query"
                x-ref="searchInput"
                x-init="$nextTick(() => { if ($store.commandPalette.open) $el.focus() })"
                @keydown.escape.stop="$store.commandPalette.hide()"
                class="flex-1 bg-transparent text-sm text-[hsl(var(--sg-foreground))] placeholder:text-[hsl(var(--sg-muted-foreground))] focus:outline-none"
                placeholder="{{ __('common.search') }}..."
                aria-label="{{ __('common.search') }}"
            />
            <kbd class="inline-flex items-center rounded-[6px] border border-[hsl(var(--sg-border))] px-1.5 py-0.5 text-[10px] font-medium text-[hsl(var(--sg-muted-foreground))]">ESC</kbd>
        </div>

        {{-- Quick links --}}
        <div class="py-2 px-2">
            <p class="px-2 py-1.5 text-[10px] font-semibold uppercase tracking-wider text-[hsl(var(--sg-muted-foreground))]">{{ __('common.overview') }}</p>
            @php $navGroups = config('sg-platform.navigation', []); @endphp
            @foreach($navGroups as $group)
                @foreach($group['items'] as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @click="$store.commandPalette.hide()"
                        class="flex items-center gap-3 px-3 py-2 rounded-[8px] text-sm text-[hsl(var(--sg-foreground))] hover:bg-[hsl(var(--sg-accent))] transition-colors"
                    >
                        @include('components.sg.icon', ['name' => $item['icon'], 'class' => 'h-4 w-4 text-[hsl(var(--sg-muted-foreground))]'])
                        <span>{{ __($item['title_key']) }}</span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
</div>
