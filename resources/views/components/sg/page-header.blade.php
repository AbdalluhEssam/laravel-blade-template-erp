{{--
  Page Header Component
  Usage: @include('components.sg.page-header', ['title' => '...', 'subtitle' => '...'])
--}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 md:mb-8">
    <div class="flex items-start sm:items-center gap-3">
        @if(isset($icon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[hsl(var(--sg-primary)/0.1)] text-[hsl(var(--sg-primary))]">
                {!! $icon !!}
            </div>
        @endif
        <div class="text-start">
            <h1 class="text-xl md:text-2xl font-bold tracking-tight text-[hsl(var(--sg-foreground))]">{{ $title ?? '' }}</h1>
            @if(isset($subtitle))
                <p class="text-sm text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @if(isset($actions))
        <div class="flex items-center gap-2 shrink-0">
            {!! $actions !!}
        </div>
    @endif
</div>
