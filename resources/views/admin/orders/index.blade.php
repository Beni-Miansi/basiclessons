@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Total commandes</p>
        <p class="text-2xl font-extrabold text-gray-900">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">En attente</p>
        <p class="text-2xl font-extrabold text-yellow-600">{{ $stats['pending'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">En traitement</p>
        <p class="text-2xl font-extrabold text-blue-600">{{ $stats['processing'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Expédiées</p>
        <p class="text-2xl font-extrabold text-indigo-600">{{ $stats['shipped'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs text-gray-500 font-medium mb-1">Revenus</p>
        <p class="text-2xl font-extrabold text-green-600">{{ number_format($stats['revenue'], 2, ',', ' ') }} €</p>
    </div>
</div>

{{-- Filtres --}}
<form method="GET" class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-48">
        <label class="block text-xs font-semibold text-gray-600 mb-1">Rechercher</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Numéro, email, nom..."
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
    </div>
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">Statut</label>
        <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            <option value="">Tous</option>
            <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>En attente</option>
            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>En traitement</option>
            <option value="shipped"    {{ request('status') === 'shipped'    ? 'selected' : '' }}>Expédiée</option>
            <option value="delivered"  {{ request('status') === 'delivered'  ? 'selected' : '' }}>Livrée</option>
            <option value="cancelled"  {{ request('status') === 'cancelled'  ? 'selected' : '' }}>Annulée</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">Paiement</label>
        <select name="payment" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            <option value="">Tous</option>
            <option value="paid"    {{ request('payment') === 'paid'    ? 'selected' : '' }}>Payé</option>
            <option value="unpaid"  {{ request('payment') === 'unpaid'  ? 'selected' : '' }}>Non payé</option>
            <option value="refunded"{{ request('payment') === 'refunded'? 'selected' : '' }}>Remboursé</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
            Filtrer
        </button>
        @if(request()->hasAny(['search', 'status', 'payment']))
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors">
            Réinitialiser
        </a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    @if($orders->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="font-semibold text-gray-500">Aucune commande trouvée</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Commande</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Client</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Date</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Statut</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Paiement</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-600 text-xs uppercase tracking-wide">Total</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-mono font-bold text-blue-600 text-xs">{{ $order->order_number }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-gray-900">{{ $order->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->email }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                        {{ $order->created_at->format('d/m/Y') }}<br>
                        <span class="text-gray-400">{{ $order->created_at->format('H:i') }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($order->isPaid())
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Payé
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-yellow-700">
                            <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span> Non payé
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right font-extrabold text-gray-900 whitespace-nowrap">
                        {{ number_format($order->total, 2, ',', ' ') }} €
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition-colors">
                            Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-gray-100">
        {{ $orders->links() }}
    </div>
    @endif
</div>

@endsection
