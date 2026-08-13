@extends('layouts.app')

@section('content')

@include('components.sg.page-header', [
    'title'    => __('settings.hub.title'),
    'subtitle' => __('settings.hub.subtitle'),
])

<div class="flex flex-col lg:flex-row gap-6 animate-[fade-in-up_0.3s_ease-out]">

    {{-- LEFT: Settings Hub Cards --}}
    <div class="w-full lg:flex-1">
        {{-- Search --}}
        <div class="relative mb-6">
            <svg class="absolute start-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[hsl(var(--sg-muted-foreground))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input
                type="text"
                class="sg-input ps-10 h-10"
                placeholder="{{ __('settings.hub.search_placeholder') }}"
                aria-label="{{ __('settings.hub.search_placeholder') }}"
            />
        </div>

        {{-- Settings Groups --}}
        @foreach($settingsGroups as $groupKey => $group)
            <div class="mb-6">
                <div class="flex items-center gap-2 mb-3">
                    @include('components.sg.icon', ['name' => $group['icon'], 'class' => 'h-4 w-4 text-[hsl(var(--sg-muted-foreground))]'])
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-[hsl(var(--sg-muted-foreground))]">{{ __($group['title_key']) }}</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($group['items'] as $item)
                        <a
                            href="?tab={{ $item['key'] }}"
                            class="group flex items-center gap-4 rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-4 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 hover:border-[hsl(var(--sg-primary)/0.3)] {{ $currentTab === $item['key'] ? 'border-[hsl(var(--sg-primary)/0.5)] shadow-sm' : '' }}"
                        >
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[hsl(var(--sg-primary)/0.1)] text-[hsl(var(--sg-primary))] transition-colors group-hover:bg-[hsl(var(--sg-primary)/0.15)]">
                                @include('components.sg.icon', ['name' => $item['icon'], 'class' => 'h-4.5 w-4.5'])
                            </div>
                            <div class="flex-1 min-w-0 text-start">
                                <p class="text-sm font-semibold text-[hsl(var(--sg-foreground))] truncate">{{ __('settings.cards.' . $item['key']) }}</p>
                                <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5 line-clamp-2">{{ __('settings.descs.' . $item['key']) }}</p>
                            </div>
                            @if(!empty($item['count']))
                                <span class="shrink-0 rounded-full bg-[hsl(var(--sg-muted))] px-2 py-0.5 text-xs font-medium text-[hsl(var(--sg-muted-foreground))]">{{ $item['count'] }}</span>
                            @endif
                            <svg class="h-4 w-4 shrink-0 text-[hsl(var(--sg-muted-foreground))] rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- RIGHT: Active Settings Panel --}}
    <div class="w-full lg:w-[420px] xl:w-[480px] shrink-0">
        <div class="sticky top-[88px]">
            @switch($currentTab)
                @case('company')
                    @include('components.sg.settings-panel-company')
                    @break
                @case('localization')
                    @include('components.sg.settings-panel-regional')
                    @break
                @case('appearance')
                    @include('components.sg.settings-panel-appearance')
                    @break
                @case('security')
                    @include('components.sg.settings-panel-security')
                    @break
                @case('notifications')
                    @include('components.sg.settings-panel-notifications')
                    @break
                @case('advanced')
                    @include('components.sg.settings-panel-advanced')
                    @break
                @default
                    @include('components.sg.settings-panel-company')
            @endswitch
        </div>
    </div>

</div>

@endsection
