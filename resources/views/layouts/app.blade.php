<!DOCTYPE html>
<html
    lang="{{ $currentLocale ?? app()->getLocale() }}"
    dir="{{ $currentDirection ?? 'ltr' }}"
    class="{{ session('sg-theme', 'light') === 'dark' ? 'dark' : '' }}"
    x-data
    x-init="$store.theme.init()"
    :class="$store.theme.isDark() ? 'dark' : ''"
>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="description" content="{{ $pageDescription ?? __('common.app_name') . ' - Enterprise ERP Platform' }}" />

    <title>{{ ($pageTitle ?? '') ? $pageTitle . ' — ' : '' }}{{ __('common.app_name') }}</title>

    <!-- Google Fonts: Inter (LTR) + Cairo (RTL) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/sg-platform/app.css', 'resources/js/sg-platform/app.js'])

    <!-- Prevent theme flash -->
    <script>
        (function() {
            var t = localStorage.getItem('sg-theme') || 'system';
            if (t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body
    class="min-h-screen bg-[hsl(var(--sg-page-bg))] text-[hsl(var(--sg-foreground))] antialiased"
    x-data="{ mobileMenuOpen: false }"
>
    <!-- Skip to content (accessibility) -->
    <a href="#main-content" class="sg-skip-link">{{ __('common.skip_to_content') }}</a>

    {{-- App Shell: Sidebar + Main area --}}
    <div class="flex h-screen overflow-hidden">

        {{-- ======================================================
             SIDEBAR
             ====================================================== --}}
        @include('components.sg.sidebar')

        {{-- Mobile overlay --}}
        <div
            x-show="mobileMenuOpen"
            x-transition:enter="transition-opacity duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-30 bg-black/40 md:hidden"
            @click="mobileMenuOpen = false; $store.sidebar.closeMobile()"
            aria-hidden="true"
        ></div>

        {{-- ======================================================
             MAIN AREA: Header + Content + Status Bar
             ====================================================== --}}
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            {{-- Header --}}
            @include('components.sg.header')

            {{-- Main Content --}}
            <main
                id="main-content"
                class="flex-1 overflow-y-auto"
                role="main"
            >
                <div class="p-4 md:p-6 lg:p-8 space-y-6">
                    {{-- Breadcrumbs --}}
                    @isset($breadcrumbs)
                        @include('components.sg.breadcrumb', ['items' => $breadcrumbs])
                    @endisset

                    {{-- Flash Messages --}}
                    @if(session('success'))
                        <div class="rounded-[12px] border border-[hsl(var(--sg-success)/0.3)] bg-[hsl(var(--sg-success)/0.1)] px-4 py-3 text-sm text-[hsl(var(--sg-success))] flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-[12px] border border-[hsl(var(--sg-destructive)/0.3)] bg-[hsl(var(--sg-destructive)/0.1)] px-4 py-3 text-sm text-[hsl(var(--sg-destructive))] flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Page Content --}}
                    {{ $slot ?? '' }}
                    @yield('content')
                </div>
            </main>

            {{-- Status Bar --}}
            @include('components.sg.status-bar')
        </div>
    </div>

    {{-- Command Palette --}}
    @include('components.sg.command-palette')

</body>
</html>
