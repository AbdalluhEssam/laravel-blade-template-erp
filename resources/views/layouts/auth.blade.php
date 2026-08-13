<!DOCTYPE html>
<html
    lang="{{ $currentLocale ?? app()->getLocale() }}"
    dir="{{ $currentDirection ?? 'ltr' }}"
    x-data
    x-init="$store.theme.init()"
    :class="$store.theme.isDark() ? 'dark' : ''"
>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ ($pageTitle ?? '') ? $pageTitle . ' — ' : '' }}{{ __('common.app_name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/sg-platform/app.css', 'resources/js/sg-platform/app.js'])

    <script>
        (function() {
            var t = localStorage.getItem('sg-theme') || 'system';
            if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="min-h-screen bg-[hsl(var(--sg-page-bg))] text-[hsl(var(--sg-foreground))] antialiased">
    <div class="min-h-screen flex">
        {{-- Left decorative panel (hidden on mobile) --}}
        <div class="hidden lg:flex lg:flex-1 relative overflow-hidden bg-[hsl(var(--sg-primary))]">
            <div class="absolute inset-0 bg-gradient-to-br from-[hsl(var(--sg-primary))] to-[hsl(221_83%_35%)]"></div>
            <div class="relative z-10 flex flex-col justify-between p-12 text-white">
                {{-- Logo --}}
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-[12px] bg-white/20 flex items-center justify-center font-bold text-lg">SG</div>
                    <div>
                        <p class="font-semibold text-base">{{ __('common.app_name') }}</p>
                        <p class="text-xs text-white/70">{{ __('common.company_group') }}</p>
                    </div>
                </div>

                {{-- Decorative circles --}}
                <div class="absolute top-1/4 -right-24 h-96 w-96 rounded-full bg-white/5"></div>
                <div class="absolute -top-12 -right-12 h-64 w-64 rounded-full bg-white/5"></div>
                <div class="absolute bottom-1/4 -left-12 h-48 w-48 rounded-full bg-white/5"></div>

                {{-- Quote --}}
                <div class="relative z-10">
                    <blockquote class="text-xl font-light leading-relaxed text-white/90 max-w-sm">
                        "Empowering Gulf enterprises with intelligent financial management."
                    </blockquote>
                    <p class="mt-4 text-sm text-white/60">SG Platform — Enterprise ERP</p>
                </div>
            </div>
        </div>

        {{-- Right auth form panel --}}
        <div class="flex flex-1 flex-col justify-center px-6 py-12 lg:px-12 xl:px-16">
            {{-- Mobile logo --}}
            <div class="lg:hidden mb-8 flex items-center gap-3">
                <div class="h-9 w-9 rounded-[10px] bg-[hsl(var(--sg-primary))] flex items-center justify-center font-bold text-white text-sm">SG</div>
                <p class="font-semibold text-base text-[hsl(var(--sg-foreground))]">{{ __('common.app_name') }}</p>
            </div>

            {{-- Language + Theme switcher --}}
            <div class="absolute top-4 end-4 flex items-center gap-2">
                {{-- Language --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="sg-btn-ghost sg-btn sg-btn-sm flex items-center gap-1.5">
                        <span>{{ $currentLocaleFlag ?? '🇺🇸' }}</span>
                        <span class="text-xs">{{ $currentLocaleName ?? 'English' }}</span>
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition class="absolute end-0 top-10 z-50 min-w-[140px] rounded-[12px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-lg p-1">
                        @foreach($supportedLocales ?? [] as $code => $locale)
                            <a href="{{ route('lang.switch', $code) }}" class="flex items-center gap-2 px-3 py-2 rounded-[8px] text-sm hover:bg-[hsl(var(--sg-accent))] transition-colors">
                                <span>{{ $locale['flag'] }}</span>
                                <span>{{ $locale['native'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Theme toggle --}}
                <button @click="$store.theme.toggle()" class="sg-btn-ghost sg-btn sg-btn-icon-sm">
                    <svg x-show="!$store.theme.isDark()" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="$store.theme.isDark()" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>

            <div class="mx-auto w-full max-w-sm">
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </div>
    </div>
</body>
</html>
