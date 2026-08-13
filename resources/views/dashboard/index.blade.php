@extends('layouts.app')

@section('content')
@php
    $t = app()->getLocale();
@endphp

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 md:mb-8 animate-[fade-in-up_0.3s_ease-out]">
    <div class="text-start">
        <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-[hsl(var(--sg-foreground))]">
            {{ __('dashboard.title') }}
        </h1>
        <p class="text-sm text-[hsl(var(--sg-muted-foreground))] mt-1">
            {{ __('dashboard.subtitle') }}
        </p>
    </div>
    <div class="flex items-center gap-2 shrink-0">
        {{-- Period selector --}}
        <div class="flex items-center rounded-[8px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-0.5 text-xs font-medium" role="group" x-data="{ period: '30d' }">
            @foreach(['7d' => 'period_7d', '30d' => 'period_30d', '90d' => 'period_90d', '1y' => 'period_1y'] as $val => $key)
                <button
                    @click="period = '{{ $val }}'"
                    :class="period === '{{ $val }}' ? 'bg-[hsl(var(--sg-primary))] text-white shadow-xs' : 'text-[hsl(var(--sg-muted-foreground))] hover:text-[hsl(var(--sg-foreground))]'"
                    class="px-2.5 py-1.5 rounded-[6px] transition-all duration-150"
                >{{ __('dashboard.' . $key) }}</button>
            @endforeach
        </div>
        <button class="sg-btn sg-btn-default sg-btn-sm gap-1.5">
            @include('components.sg.icon', ['name' => 'download', 'class' => 'h-3.5 w-3.5'])
            {{ __('common.export') }}
        </button>
    </div>
</div>

{{-- ====================================================
     KPI STAT CARDS
     ==================================================== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 animate-[fade-in-up_0.35s_ease-out]">

    {{-- Total Revenue --}}
    @include('components.sg.stat-card', [
        'title'       => __('dashboard.total_revenue'),
        'value'       => $currentCurrency . ' ' . number_format($stats['total_revenue']['value']),
        'change'      => $stats['total_revenue']['change'],
        'changeLabel' => __('dashboard.vs_last_month'),
        'icon'        => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    ])

    {{-- Net Profit --}}
    @include('components.sg.stat-card', [
        'title'       => __('dashboard.net_profit'),
        'value'       => $currentCurrency . ' ' . number_format($stats['net_profit']['value']),
        'change'      => $stats['net_profit']['change'],
        'changeLabel' => __('dashboard.vs_last_month'),
        'icon'        => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
    ])

    {{-- Active Customers --}}
    @include('components.sg.stat-card', [
        'title'       => __('dashboard.active_customers'),
        'value'       => number_format($stats['active_customers']['value']),
        'change'      => $stats['active_customers']['change'],
        'changeLabel' => __('dashboard.vs_last_month'),
        'icon'        => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    ])

    {{-- Total Orders --}}
    @include('components.sg.stat-card', [
        'title'       => __('dashboard.total_orders'),
        'value'       => number_format($stats['total_orders']['value']),
        'change'      => $stats['total_orders']['change'],
        'changeLabel' => __('dashboard.vs_last_month'),
        'icon'        => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
    ])

</div>

{{-- ====================================================
     CHARTS ROW
     ==================================================== --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6 animate-[fade-in-up_0.4s_ease-out]">

    {{-- Revenue Chart (spans 2 cols) --}}
    <div class="xl:col-span-2 rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div class="text-start">
                <h2 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('dashboard.revenue_breakdown') }}</h2>
                <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('dashboard.revenue_breakdown_desc') }}</p>
            </div>
            <div class="flex items-center gap-2 text-[10px] text-[hsl(var(--sg-muted-foreground))]">
                <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-[hsl(var(--sg-chart-1))]"></span>{{ __('dashboard.revenue') }}</span>
                <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-[hsl(var(--sg-chart-2))]"></span>{{ __('dashboard.profit') }}</span>
            </div>
        </div>
        <div
            id="revenue-chart"
            data-chart="revenue"
            data-series="{{ json_encode($revenueSeries) }}"
            data-labels="{{ json_encode($revenueLabels) }}"
            data-currency="{{ $currentCurrency }}"
            data-label-revenue="{{ __('dashboard.revenue') }}"
            data-label-profit="{{ __('dashboard.profit') }}"
            style="min-height:300px;"
        ></div>
    </div>

    {{-- Company Performance Donut --}}
    <div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
        <div class="text-start mb-4">
            <h2 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('dashboard.top_performing') }}</h2>
            <p class="text-xs text-[hsl(var(--sg-muted-foreground))] mt-0.5">{{ __('dashboard.revenue_breakdown_desc') }}</p>
        </div>
        <div
            id="donut-chart"
            data-chart="donut"
            data-series="{{ json_encode($companyPerformance) }}"
            style="min-height:220px;"
        ></div>
        {{-- Legend --}}
        <div class="mt-3 space-y-2">
            @foreach($companyPerformance as $item)
                <div class="flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full shrink-0" style="background-color:{{ $item['color'] }}"></span>
                        <span class="text-[hsl(var(--sg-muted-foreground))]">{{ $item['name'] }}</span>
                    </div>
                    <span class="font-medium text-[hsl(var(--sg-foreground))]">{{ $item['value'] }}%</span>
                </div>
            @endforeach
        </div>
    </div>

</div>

{{-- ====================================================
     BOTTOM ROW: Activity / Approvals / Tasks
     ==================================================== --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 animate-[fade-in-up_0.45s_ease-out]">

    {{-- Recent Activity --}}
    <div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('dashboard.recent_activity') }}</h2>
            <a href="{{ route('audit-logs.index') }}" class="text-xs text-[hsl(var(--sg-primary))] hover:underline">{{ __('dashboard.view_all') }}</a>
        </div>
        <div class="space-y-4">
            @foreach($recentActivity as $activity)
                <div class="flex items-start gap-3">
                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[hsl(var(--sg-primary)/0.1)] text-[hsl(var(--sg-primary))] text-[10px] font-semibold">
                        {{ $activity['initials'] }}
                    </div>
                    <div class="flex-1 min-w-0 text-start">
                        <p class="text-xs text-[hsl(var(--sg-foreground))] leading-relaxed">
                            <span class="font-medium">{{ $activity['user'] }}</span>
                            {{ __($activity['action_key']) }}
                            <span class="font-medium text-[hsl(var(--sg-primary))]">{{ $activity['target'] }}</span>
                        </p>
                        <p class="text-[10px] text-[hsl(var(--sg-muted-foreground))] mt-0.5">
                            {{ __($activity['time_key'], ['count' => $activity['time_count']]) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pending Approvals --}}
    <div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('dashboard.pending_approvals') }}</h2>
            <span class="inline-flex items-center rounded-full bg-[hsl(var(--sg-warning)/0.1)] px-2 py-0.5 text-[10px] font-semibold text-[hsl(var(--sg-warning))]">
                {{ count($pendingApprovals) }}
            </span>
        </div>
        <div class="space-y-3">
            @foreach($pendingApprovals as $approval)
                <div class="rounded-[10px] border border-[hsl(var(--sg-border))] p-3 hover:bg-[hsl(var(--sg-muted)/0.3)] transition-colors">
                    <div class="flex items-start justify-between gap-2 mb-1.5">
                        <div class="text-start">
                            <p class="text-xs font-medium text-[hsl(var(--sg-foreground))]">{{ $approval['title'] }}</p>
                            <p class="text-[10px] text-[hsl(var(--sg-muted-foreground))]">{{ __($approval['type_key']) }}</p>
                        </div>
                        <p class="text-xs font-semibold text-[hsl(var(--sg-foreground))] shrink-0">
                            {{ $currentCurrency }} {{ number_format($approval['amount']) }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] text-[hsl(var(--sg-muted-foreground))]">{{ $approval['submitted_by'] }}</p>
                        <div class="flex items-center gap-1.5">
                            <button class="rounded-[6px] bg-[hsl(var(--sg-success)/0.1)] px-2 py-0.5 text-[10px] font-medium text-[hsl(var(--sg-success))] hover:bg-[hsl(var(--sg-success)/0.2)] transition-colors">
                                {{ __('dashboard.approve') }}
                            </button>
                            <button class="rounded-[6px] bg-[hsl(var(--sg-destructive)/0.1)] px-2 py-0.5 text-[10px] font-medium text-[hsl(var(--sg-destructive))] hover:bg-[hsl(var(--sg-destructive)/0.2)] transition-colors">
                                {{ __('dashboard.reject') }}
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Upcoming Tasks --}}
    <div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-[hsl(var(--sg-foreground))]">{{ __('dashboard.upcoming_tasks') }}</h2>
        </div>
        <div class="space-y-3">
            @foreach($tasks as $task)
                @php
                    $priorityColors = [
                        'high'   => 'bg-[hsl(var(--sg-destructive)/0.1)] text-[hsl(var(--sg-destructive))]',
                        'medium' => 'bg-[hsl(var(--sg-warning)/0.1)] text-[hsl(var(--sg-warning))]',
                        'low'    => 'bg-[hsl(var(--sg-muted))] text-[hsl(var(--sg-muted-foreground))]',
                    ];
                    $pc = $priorityColors[$task['priority']] ?? $priorityColors['low'];
                @endphp
                <div class="flex items-start gap-3">
                    <div class="h-4 w-4 shrink-0 mt-0.5 rounded border border-[hsl(var(--sg-border))] flex items-center justify-center cursor-pointer hover:border-[hsl(var(--sg-primary))] transition-colors">
                    </div>
                    <div class="flex-1 min-w-0 text-start">
                        <p class="text-xs font-medium text-[hsl(var(--sg-foreground))]">{{ __($task['title_key']) }}</p>
                        <div class="flex items-center gap-2 mt-1 flex-wrap">
                            <span class="text-[10px] text-[hsl(var(--sg-muted-foreground))]">
                                {{ isset($task['due_key']) ? __($task['due_key']) : ($task['due_date'] ?? '') }}
                            </span>
                            <span class="inline-flex items-center rounded-full px-1.5 py-0.5 text-[9px] font-semibold {{ $pc }}">
                                {{ __('common.priority_' . $task['priority']) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
