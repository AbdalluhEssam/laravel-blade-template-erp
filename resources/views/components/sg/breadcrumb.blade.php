{{-- Breadcrumb component --}}
@if(isset($items) && count($items) > 0)
<nav aria-label="{{ __('common.overview') }}" class="flex items-center gap-1.5 text-xs text-[hsl(var(--sg-muted-foreground))] mb-4 md:mb-6">
    <a href="{{ route('dashboard') }}" class="hover:text-[hsl(var(--sg-foreground))] transition-colors">{{ __('navigation.dashboard') }}</a>
    @foreach($items as $item)
        <svg class="h-3 w-3 rtl-flip shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        @if(isset($item['href']))
            <a href="{{ $item['href'] }}" class="hover:text-[hsl(var(--sg-foreground))] transition-colors">{{ $item['label'] }}</a>
        @else
            <span class="text-[hsl(var(--sg-foreground))] font-medium">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
@endif
