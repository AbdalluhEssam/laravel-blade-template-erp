{{--
  <x-sg-sidebar />
  SG Platform — Application Sidebar
  Collapsible desktop sidebar + mobile drawer
  Alpine.js: $store.sidebar
--}}

@php
  $navigation = config('sg-platform.navigation', []);
  $currentRoute = Route::currentRouteName() ?? '';
@endphp

{{-- ================================================
     DESKTOP SIDEBAR
     ================================================ --}}
<aside
    class="hidden md:flex flex-col h-full border-e border-[hsl(var(--sg-sidebar-border))] bg-[hsl(var(--sg-sidebar))] shrink-0 transition-all duration-200 ease-in-out"
    :class="$store.sidebar.collapsed ? 'w-16' : 'w-[260px]'"
    aria-label="{{ __('common.app_name') }} {{ __('navigation.group_overview') }}"
>
    @include('components.sg.sidebar-content', ['mobile' => false])
</aside>

{{-- ================================================
     MOBILE SIDEBAR DRAWER
     ================================================ --}}
<aside
    class="fixed inset-y-0 z-40 flex md:hidden flex-col w-[280px] bg-[hsl(var(--sg-sidebar))] border-e border-[hsl(var(--sg-sidebar-border))] transition-transform duration-200 ease-in-out"
    :class="$store.sidebar.mobileOpen ? 'translate-x-0' : (document.dir === 'rtl' ? 'translate-x-full' : '-translate-x-full')"
    x-bind:class="{
        'ltr:-translate-x-full rtl:translate-x-full': !$store.sidebar.mobileOpen,
        'translate-x-0': $store.sidebar.mobileOpen
    }"
    :aria-hidden="!$store.sidebar.mobileOpen"
    aria-label="Mobile navigation"
>
    {{-- Mobile close button --}}
    <div class="flex items-center justify-end p-2 md:hidden">
        <button
            @click="$store.sidebar.closeMobile()"
            class="flex h-8 w-8 items-center justify-center rounded-[8px] text-[hsl(var(--sg-muted-foreground))] hover:bg-[hsl(var(--sg-sidebar-accent))] transition-colors"
            aria-label="{{ __('common.close') }}"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @include('components.sg.sidebar-content', ['mobile' => true])
</aside>
