@extends('layouts.app')

@section('title', 'Mes commandes')

@section('contenue')

<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold">Mes commandes</h1>
        <p class="text-blue-100 mt-1">Suivez l'avancement de vos commandes</p>
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if($orders->isEmpty())
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-20 h-20 bg-blue-50 rounded-3xl flex items-center justify-center mb-5">
            <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Aucune commande</h2>
        <p class="text-gray-500 mb-6">Vous n'avez pas encore passé de commande.</p>
        <a href="{{ route('services') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all shadow-md">
            Voir les produits
        </a>
    </div>
    @else

    <div class="space-y-4">
        @foreach($orders as $order)
        <a href="{{ route('orders.show', $order) }}"
           class="block bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-blue-200 hover:shadow-md transition-all group">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-bold text-gray-900 text-sm">{{ $order->order_number }}</span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                            {{ $order->status_label }}
                        </span>
                        @if($order->isPaid())
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Payé
                        </span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400">
                        {{ $order->created_at->format('d/m/Y à H:i') }}
                        &bull; {{ $order->items_count ?? $order->items->count() }} article(s)
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <p class="font-extrabold text-blue-700 text-lg">{{ number_format($order->total, 2, ',', ' ') }} €</p>
                    <p class="text-xs text-gray-400 mt-0.5 group-hover:text-blue-500 transition-colors">Voir le détail →</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>

    @endif
</div>

@endsection
