@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page_title', 'Tableau de bord')
@section('breadcrumb', 'Vue d\'ensemble de votre boutique')

@section('content')

{{-- ===== CARTES STATS — LIGNE 1 (produits) ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-4">
    @foreach([
        ['label' => 'Produits',      'value' => $stats['products'],        'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'color' => 'blue'],
        ['label' => 'Actifs',        'value' => $stats['active_products'], 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'green'],
        ['label' => 'Catégories',    'value' => $stats['categories'],      'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z', 'color' => 'indigo'],
        ['label' => 'Utilisateurs',  'value' => $stats['users'],           'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'purple'],
        ['label' => 'Rupture stock', 'value' => $stats['out_of_stock'],    'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'color' => 'red'],
        ['label' => 'En vedette',    'value' => $stats['featured'],        'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z', 'color' => 'yellow'],
    ] as $stat)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <div class="w-8 h-8 bg-{{ $stat['color'] }}-50 rounded-lg flex items-center justify-center mb-2">
            <svg class="w-4 h-4 text-{{ $stat['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/>
            </svg>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ $stat['value'] }}</p>
        <p class="text-xs text-gray-500 mt-0.5 font-medium">{{ $stat['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- ===== CARTES STATS — LIGNE 2 (commerce) ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Commandes totales</p>
        <p class="text-2xl font-extrabold text-gray-900">{{ $stats['orders_total'] }}</p>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-blue-600 font-semibold mt-1 inline-block">Voir →</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">En attente</p>
        <p class="text-2xl font-extrabold text-yellow-600">{{ $stats['orders_pending'] }}</p>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-xs text-blue-600 font-semibold mt-1 inline-block">Traiter →</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Revenus totaux</p>
        <p class="text-2xl font-extrabold text-green-600">{{ number_format($stats['revenue'], 0, ',', ' ') }} €</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Avis en attente</p>
        <p class="text-2xl font-extrabold text-{{ $stats['reviews_pending'] > 0 ? 'orange' : 'gray' }}-600">{{ $stats['reviews_pending'] }}</p>
        @if($stats['reviews_pending'] > 0)
        <a href="{{ route('admin.reviews.index') }}" class="text-xs text-blue-600 font-semibold mt-1 inline-block">Modérer →</a>
        @endif
    </div>
</div>

{{-- ===== GRAPHIQUE REVENUS ===== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-bold text-gray-900">Revenus — 6 derniers mois</h2>
        <span class="text-xs text-gray-400">Commandes payées uniquement</span>
    </div>
    <div class="relative" style="height: 220px;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Dernières commandes --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Dernières commandes</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">Voir tout →</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($latestOrders as $order)
            <div class="flex items-center gap-3 px-5 py-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-mono font-bold text-blue-600">{{ $order->order_number }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ $order->full_name }} · {{ $order->created_at->diffForHumans() }}</p>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700 shrink-0">
                    {{ $order->status_label }}
                </span>
                <p class="text-sm font-extrabold text-gray-900 shrink-0">{{ number_format($order->total, 2, ',', ' ') }} €</p>
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            @empty
            <p class="px-5 py-8 text-center text-sm text-gray-400">Aucune commande encore.</p>
            @endforelse
        </div>
    </div>

    {{-- Stocks faibles --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Stocks à surveiller</h2>
            @if($stats['out_of_stock'] > 0)
            <span class="text-xs bg-red-100 text-red-700 font-bold px-2 py-0.5 rounded-full">{{ $stats['out_of_stock'] }} rupture</span>
            @endif
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($lowStockProducts as $product)
            <div class="flex items-center gap-3 px-5 py-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ $product->product_name }}</p>
                    <p class="text-xs text-gray-400">{{ $product->category?->name ?? '—' }}</p>
                </div>
                <span class="text-xs font-bold px-2 py-1 rounded-full shrink-0 {{ $product->stock <= 2 ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">
                    {{ $product->stock }} restant{{ $product->stock > 1 ? 's' : '' }}
                </span>
            </div>
            @empty
            <div class="flex items-center gap-3 px-5 py-8 justify-center">
                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-gray-400">Tous les stocks sont OK.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const months  = @json($months->pluck('label'));
const revenue = @json($months->pluck('revenue'));
const orders  = @json($months->pluck('orders'));

const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Revenus (€)',
                data: revenue,
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                borderColor: 'rgba(37, 99, 235, 0.8)',
                borderWidth: 2,
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                label: 'Commandes',
                data: orders,
                type: 'line',
                borderColor: 'rgba(16, 185, 129, 0.8)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                tension: 0.4,
                fill: false,
                yAxisID: 'y2',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { font: { size: 12 }, padding: 16 } },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.dataset.yAxisID === 'y'
                        ? ` ${ctx.parsed.y.toFixed(2).replace('.', ',')} €`
                        : ` ${ctx.parsed.y} commande${ctx.parsed.y > 1 ? 's' : ''}`
                }
            }
        },
        scales: {
            x: { grid: { display: false } },
            y:  { position: 'left',  beginAtZero: true, ticks: { callback: v => v + ' €' } },
            y2: { position: 'right', beginAtZero: true, grid: { display: false }, ticks: { stepSize: 1 } },
        }
    }
});
</script>
@endpush
