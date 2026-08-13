{{--
  Header Component — SG Platform
  Sticky glassmorphism header with:
  - Mobile menu toggle (start)
  - Desktop sidebar collapse (start)
  - Global search (center)
  - Company switcher, Language, Theme, Notifications, Profile (end)
--}}
<header
    class="sticky top-0 z-40 flex items-center justify-between border-b border-[hsl(var(--sg-header-border))] h-[72px] px-3 sm:px-4 md:px-6 gap-2 sm:gap-3 sg-glass transition-all duration-200"
    role="banner"
>
    {{-- GROUP 1: Sidebar toggles (start) --}}
    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        {{-- Mobile menu toggle --}}
        <button
            @click="$store.sidebar.toggleMobile(); mobileMenuOpen = !mobileMenuOpen"
            class="md:hidden h-9 w-9 flex items-center justify-center rounded-[8px] text-[hsl(var(--sg-muted-foreground))] hover:text-[hsl(var(--sg-foreground))] hover:bg-[hsl(var(--sg-accent))] transition-colors"
            :aria-label="$store.sidebar.mobileOpen ? '{{ __('common.close') }}' : '{{ __('common.open_menu') }}'"
        >
            <svg x-show="!$store.sidebar.mobileOpen" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="$store.sidebar.mobileOpen" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Desktop collapse toggle --}}
        <button
            @click="$store.sidebar.toggle()"
            class="hidden md:flex h-9 w-9 items-center justify-center rounded-[8px] text-[hsl(var(--sg-muted-foreground))] hover:text-[hsl(var(--sg-foreground))] hover:bg-[hsl(var(--sg-accent))] transition-colors"
            :aria-label="$store.sidebar.collapsed ? '{{ __('common.expand') }}' : '{{ __('common.collapse') }}'"
        >
            <svg x-show="$store.sidebar.collapsed" class="h-4 w-4 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <svg x-show="!$store.sidebar.collapsed" class="h-4 w-4 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
    </div>

    {{-- GROUP 2: Global search (center) --}}
    <div class="flex-1 max-w-[280px] sm:max-w-[340px] md:max-w-[380px] mx-auto">
        <button
            @click="$store.commandPalette.show()"
            class="flex items-center gap-2.5 h-9 w-full rounded-[12px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-muted)/0.3)] px-3 text-sm text-[hsl(var(--sg-muted-foreground))] hover:bg-[hsl(var(--sg-muted)/0.7)] focus:outline-none focus:ring-1 focus:ring-[hsl(var(--sg-primary))] transition-all duration-150 cursor-pointer shadow-xs"
            aria-label="{{ __('navigation.dashboard') }}"
        >
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="flex-1 text-start truncate hidden sm:block">{{ __('common.search') }}...</span>
            <kbd class="hidden md:inline-flex items-center gap-0.5 rounded-[6px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-background))] px-1.5 py-0.5 text-[10px] font-medium text-[hsl(var(--sg-muted-foreground))] shrink-0">⌘K</kbd>
        </button>
    </div>

    {{-- GROUP 3: Action controls (end) --}}
    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">

        {{-- Company Switcher --}}
        <div x-data="{ open: false }" class="relative hidden lg:block">
            <button
                @click="open = !open"
                class="sg-btn sg-btn-outline sg-btn-sm flex items-center gap-2 px-2.5 h-9"
                aria-label="{{ __('companies.switch_company') }}"
            >
                <div
                    class="h-4 w-4 rounded-[3px] flex items-center justify-center text-white text-[8px] font-bold shrink-0"
                    :style="`background-color: ${$store.companySwitcher.current.accentColor}`"
                    x-text="$store.companySwitcher.current.shortName.slice(0,2)"
                ></div>
                <span class="text-xs font-medium max-w-[100px] truncate" x-text="$store.companySwitcher.current.shortName"></span>
                <svg class="h-3 w-3 text-[hsl(var(--sg-muted-foreground))] opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            {{-- Company switcher dropdown --}}
            <div
                x-show="open"
                @click.outside="open = false"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="absolute end-0 top-12 z-50 w-72 rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-xl p-2"
            >
                <p class="px-2 py-1 text-xs font-semibold text-[hsl(var(--sg-muted-foreground))] uppercase tracking-wider">{{ __('companies.switch_company') }}</p>
                <template x-for="company in $store.companySwitcher.companies" :key="company.id">
                    <button
                        @click="$store.companySwitcher.select(company)"
                        class="flex items-center gap-3 w-full rounded-[12px] px-3 py-3 text-start transition-all duration-150 cursor-pointer hover:bg-[hsl(var(--sg-muted)/0.5)]"
                        :class="$store.companySwitcher.current.id === company.id ? 'bg-[hsl(var(--sg-accent))] shadow-xs border border-[hsl(var(--sg-border))]' : ''"
                    >
                        <div class="flex h-9 w-9 items-center justify-center rounded-[12px] text-white font-semibold text-xs shrink-0" :style="`background-color: ${company.accentColor}`" x-text="company.shortName"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-[hsl(var(--sg-foreground))] truncate" x-text="company.name"></p>
                            <p class="text-xs text-[hsl(var(--sg-muted-foreground))] truncate" x-text="company.description"></p>
                        </div>
                        <svg x-show="$store.companySwitcher.current.id === company.id" class="h-4 w-4 text-[hsl(var(--sg-primary))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </template>
            </div>
        </div>

        {{-- Language Switcher --}}
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                class="sg-btn sg-btn-ghost sg-btn-sm flex items-center gap-1.5 h-9 px-2"
                aria-label="{{ __('settings.regional.language') }}"
            >
                <span class="text-sm">{{ $currentLocaleFlag ?? '🇺🇸' }}</span>
                <span class="text-xs font-medium hidden sm:inline">{{ $currentLocaleName ?? 'EN' }}</span>
                <svg class="h-3 w-3 text-[hsl(var(--sg-muted-foreground))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute end-0 top-12 z-50 min-w-[160px] rounded-[12px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-lg p-1"
            >
                @foreach($supportedLocales ?? [] as $code => $locale)
                    <a
                        href="{{ route('lang.switch', $code) }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-[8px] text-sm {{ ($currentLocale ?? 'en') === $code ? 'bg-[hsl(var(--sg-accent))] text-[hsl(var(--sg-foreground))]' : 'text-[hsl(var(--sg-muted-foreground))] hover:bg-[hsl(var(--sg-accent))] hover:text-[hsl(var(--sg-foreground))]' }} transition-colors"
                    >
                        <span>{{ $locale['flag'] }}</span>
                        <span>{{ $locale['native'] }}</span>
                        @if(($currentLocale ?? 'en') === $code)
                            <svg class="h-3.5 w-3.5 ms-auto text-[hsl(var(--sg-primary))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Theme Toggle --}}
        <button
            @click="$store.theme.toggle()"
            class="sg-btn sg-btn-ghost sg-btn-icon h-9 w-9"
            :aria-label="$store.theme.isDark() ? '{{ __('settings.appearance.light') }}' : '{{ __('settings.appearance.dark') }}'"
        >
            <svg x-show="$store.theme.isDark()" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <svg x-show="!$store.theme.isDark()" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        </button>

        {{-- Notifications --}}
        <div x-data="{ open: false }" class="relative">
            <button
                @click="$store.notifications.toggle()"
                class="sg-btn sg-btn-ghost sg-btn-icon h-9 w-9 relative"
                :aria-label="`{{ __('settings.notifications.title') }} (${$store.notifications.unreadCount})`"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span
                    x-show="$store.notifications.unreadCount > 0"
                    class="absolute top-1.5 end-1.5 flex h-2 w-2 rounded-full bg-[hsl(var(--sg-destructive))]"
                ></span>
            </button>

            {{-- Notifications Panel --}}
            <div
                x-show="$store.notifications.open"
                @click.outside="$store.notifications.close()"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="absolute end-0 top-12 z-50 w-[340px] sm:w-[400px] rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-xl"
            >
                <div class="flex items-center justify-between px-4 pt-4 pb-2">
                    <p class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('settings.notifications.title') }}</p>
                    <button
                        x-show="$store.notifications.unreadCount > 0"
                        @click="$store.notifications.markAllRead()"
                        class="text-xs text-[hsl(var(--sg-primary))] hover:underline"
                    >{{ __('common.mark_all_read') }}</button>
                </div>
                <div class="px-2 pb-2 max-h-[400px] overflow-y-auto space-y-1">
                    <template x-if="$store.notifications.items.length === 0">
                        <p class="text-center text-sm text-[hsl(var(--sg-muted-foreground))] py-8">{{ __('common.no_data') }}</p>
                    </template>
                    <template x-for="n in $store.notifications.items" :key="n.id">
                        <button
                            @click="$store.notifications.markRead(n.id)"
                            class="flex items-start gap-3 w-full rounded-[10px] px-3 py-3 text-start transition-colors hover:bg-[hsl(var(--sg-muted)/0.5)]"
                            :class="!n.read ? 'bg-[hsl(var(--sg-primary)/0.05)] border border-[hsl(var(--sg-primary)/0.2)]' : ''"
                        >
                            <div class="h-2 w-2 rounded-full mt-1.5 shrink-0" :class="!n.read ? 'bg-[hsl(var(--sg-primary))]' : 'bg-transparent'"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-[hsl(var(--sg-foreground))]" x-text="n.title"></p>
                                <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5" x-text="n.message"></p>
                                <p class="text-[10px] text-[hsl(var(--sg-muted-foreground))] mt-1" x-text="n.time"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="h-4 w-px bg-[hsl(var(--sg-border))] mx-0.5 hidden sm:block"></div>

        {{-- Profile Dropdown --}}
        <div x-data="{ open: false }" class="relative">
            <button
                @click="open = !open"
                class="sg-btn sg-btn-ghost sg-btn-sm gap-2 px-1.5 h-9 rounded-full"
                aria-label="{{ __('navigation.profile') }}"
            >
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-[hsl(var(--sg-primary))] text-white text-xs font-semibold shrink-0">AU</div>
                <span class="text-xs font-medium hidden xl:inline text-[hsl(var(--sg-foreground))]">{{ __('users.admin_user', [], 'Admin User') }}</span>
                <svg class="h-3 w-3 text-[hsl(var(--sg-muted-foreground))] hidden xl:inline opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute end-0 top-12 z-50 w-56 rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-popover))] shadow-xl p-1"
            >
                <div class="px-3 py-2 border-b border-[hsl(var(--sg-border))] mb-1">
                    <p class="text-sm font-medium text-[hsl(var(--sg-foreground))]">{{ __('users.admin_user', [], 'Admin User') }}</p>
                    <p class="text-xs text-[hsl(var(--sg-muted-foreground))] truncate">admin@sg-platform.com</p>
                </div>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-[8px] text-sm text-[hsl(var(--sg-foreground))] hover:bg-[hsl(var(--sg-accent))] transition-colors">
                    <svg class="h-4 w-4 me-1 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ __('navigation.profile') }}
                </a>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-[8px] text-sm text-[hsl(var(--sg-foreground))] hover:bg-[hsl(var(--sg-accent))] transition-colors">
                    <svg class="h-4 w-4 me-1 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ __('navigation.settings') }}
                </a>
                <div class="h-px bg-[hsl(var(--sg-border))] my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-3 py-2 rounded-[8px] text-sm text-[hsl(var(--sg-destructive))] hover:bg-[hsl(var(--sg-destructive)/0.1)] transition-colors w-full text-start">
                        <svg class="h-4 w-4 me-1 shrink-0 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        {{ __('navigation.sign_out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
