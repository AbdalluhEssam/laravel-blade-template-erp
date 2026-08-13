{{--
  Stat Card Component
  Props: $title, $value, $change, $changeLabel, $icon
--}}
@php
    $isPositive = isset($change) && $change >= 0;
    $isNegative = isset($change) && $change < 0;
@endphp
<div class="group rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-6 shadow-xs transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 flex flex-col justify-between h-full">
    <div class="flex items-start justify-between">
        <div class="space-y-2 md:space-y-3 text-start">
            <p class="text-sm font-medium text-[hsl(var(--sg-muted-foreground))]">{{ $title }}</p>
            <p class="text-3xl md:text-4xl font-bold tracking-tight text-[hsl(var(--sg-foreground))]">{{ $value }}</p>
            @if(isset($change) || isset($changeLabel))
                <div class="flex items-center gap-1.5">
                    @if(isset($change))
                        <span class="inline-flex items-center gap-0.5 text-xs font-semibold {{ $isPositive ? 'text-[hsl(var(--sg-success))]' : 'text-[hsl(var(--sg-destructive))]' }}">
                            @if($isPositive)
                                <svg class="h-3 w-3 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17l9.2-9.2M17 17V7H7"/></svg>
                                +{{ number_format($change, 1) }}%
                            @else
                                <svg class="h-3 w-3 rtl-flip" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 7l-9.2 9.2M7 7v10h10"/></svg>
                                {{ number_format($change, 1) }}%
                            @endif
                        </span>
                    @endif
                    @isset($changeLabel)
                        <span class="text-xs text-[hsl(var(--sg-muted-foreground))]">{{ $changeLabel }}</span>
                    @endisset
                </div>
            @endif
        </div>
        @if(isset($icon))
            <div class="flex h-10 w-10 md:h-11 md:w-11 items-center justify-center rounded-[12px] bg-[hsl(var(--sg-primary)/0.1)] text-[hsl(var(--sg-primary))] transition-colors group-hover:bg-[hsl(var(--sg-primary)/0.15)] shrink-0">
                {!! $icon !!}
            </div>
        @endif
    </div>
</div>
