@extends('layouts.app')
@section('content')

@include('components.sg.page-header', [
    'title'    => __('integrations.title'),
    'subtitle' => __('integrations.subtitle') ?? '',
])

<div class="rounded-[14px] border border-[hsl(var(--sg-border))] bg-[hsl(var(--sg-card))] shadow-xs animate-[fade-in-up_0.3s_ease-out]">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-4 border-b border-[hsl(var(--sg-border))]">
        <div class="relative w-full sm:max-w-xs">
            <svg class="absolute start-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[hsl(var(--sg-muted-foreground))]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" class="sg-input ps-9" placeholder="{{ __('tables.search_placeholder') }}" />
        </div>
        <div class="flex items-center gap-2">
            <button class="sg-btn sg-btn-outline sg-btn-sm gap-1.5">{{ __('common.filter') }}</button>
            <button class="sg-btn sg-btn-outline sg-btn-sm gap-1.5">{{ __('common.export') }}</button>
            <button class="sg-btn sg-btn-default sg-btn-sm gap-1.5">{{ __('common.add') }}</button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="sg-table w-full text-sm">
            <thead><tr>
                <th><input type="checkbox" class="rounded" /></th>
                <th>{{ __('common.name') }}</th>
                <th>{{ __('common.status') }}</th>
                <th>{{ __('common.date') }}</th>
                <th>{{ __('common.amount') }}</th>
                <th class="text-end">{{ __('common.actions') }}</th>
            </tr></thead>
            <tbody>
                @foreach(range(1,8) as $i)
                <tr>
                    <td class="w-8"><input type="checkbox" class="rounded" /></td>
                    <td>
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-full bg-[hsl(var(--sg-primary)/0.1)] flex items-center justify-center text-xs font-semibold text-[hsl(var(--sg-primary))]">{{ chr(64+$i) }}</div>
                            <div class="text-start">
                                <p class="font-medium text-[hsl(var(--sg-foreground))]">Sample Record {{ $i }}</p>
                                <p class="text-xs text-[hsl(var(--sg-muted-foreground))]">ID-{{ str_pad($i, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="sg-badge {{ $i % 3 === 0 ? 'sg-badge-warning' : ($i % 2 === 0 ? 'sg-badge-muted' : 'sg-badge-success') }}">
                            {{ $i % 3 === 0 ? __('common.pending') : ($i % 2 === 0 ? __('common.inactive') : __('common.active')) }}
                        </span>
                    </td>
                    <td class="text-[hsl(var(--sg-muted-foreground))]">Jul {{ 10 + $i }}, 2024</td>
                    <td class="font-medium text-[hsl(var(--sg-foreground))]">EGP {{ number_format($i * 12500) }}</td>
                    <td>
                        <div class="flex items-center justify-end gap-1">
                            <button class="sg-btn sg-btn-ghost sg-btn-icon-sm" title="{{ __('common.edit') }}">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 px-4 py-3 border-t border-[hsl(var(--sg-border))]">
        <p class="text-xs text-[hsl(var(--sg-muted-foreground))]">{{ __('tables.showing', ['from' => 1, 'to' => 8, 'total' => 124]) }}</p>
        <div class="flex items-center gap-1">
            <button class="sg-btn sg-btn-outline sg-btn-sm px-2 disabled:opacity-50" disabled>{{ __('tables.previous') }}</button>
            <button class="sg-btn sg-btn-default sg-btn-sm px-3">1</button>
            <button class="sg-btn sg-btn-ghost sg-btn-sm px-3">2</button>
            <button class="sg-btn sg-btn-ghost sg-btn-sm px-3">3</button>
            <button class="sg-btn sg-btn-outline sg-btn-sm px-2">{{ __('tables.next') }}</button>
        </div>
    </div>
</div>

@endsection
