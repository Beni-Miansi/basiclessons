@extends('layouts.app')

@section('title', 'Commande confirmée')

@section('contenue')

<section class="bg-gradient-to-br from-green-500 to-emerald-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
            <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold mb-2">Commande confirmée !</h1>
        <p class="text-green-100 text-lg">Merci pour votre achat. Votre paiement a été accepté.</p>
    </div>
</section>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    {{-- Numéro de commande --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
        <p class="text-sm text-gray-500 mb-1">Numéro de commande</p>
        <p class="text-2xl font-extrabold text-blue-700 tracking-wide">{{ $order->order_number }}</p>
        <p class="text-sm text-gray-400 mt-2">Un email de confirmation sera envoyé à <span class="font-semibold text-gray-600">{{ $order->email }}</span></p>
    </div>

    {{-- Récapitulatif articles --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            Articles commandés
        </h2>
        <div class="divide-y divide-gray-50">
            @foreach($order->items as $item)
            <div class="flex items-center justify-between py-3">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                    <p class="text-xs text-gray-400">× {{ $item->quantity }} &times; {{ number_format($item->product_price, 2, ',', ' ') }} €</p>
                </div>
                <p class="font-bold text-gray-900 text-sm ml-4">{{ number_format($item->subtotal, 2, ',', ' ') }} €</p>
            </div>
            @endforeach
        </div>
        <div class="border-t border-gray-100 mt-3 pt-4 space-y-2 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Sous-total</span>
                <span class="font-semibold">{{ number_format($order->subtotal, 2, ',', ' ') }} €</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Livraison</span>
                <span class="font-semibold {{ $order->shipping_cost == 0 ? 'text-green-600' : '' }}">
                    {{ $order->shipping_cost == 0 ? 'Gratuite' : number_format($order->shipping_cost, 2, ',', ' ') . ' €' }}
                </span>
            </div>
            <div class="flex justify-between font-extrabold text-base text-gray-900 pt-1 border-t border-gray-100">
                <span>Total TTC</span>
                <span class="text-blue-700">{{ number_format($order->total, 2, ',', ' ') }} €</span>
            </div>
        </div>
    </div>

    {{-- Adresse de livraison --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Adresse de livraison
        </h2>
        <div class="text-sm text-gray-600 space-y-0.5">
            <p class="font-semibold text-gray-900">{{ $order->full_name }}</p>
            <p>{{ $order->address }}</p>
            @if($order->address2)
            <p>{{ $order->address2 }}</p>
            @endif
            <p>{{ $order->postal_code }} {{ $order->city }}</p>
            <p>{{ $order->country }}</p>
            @if($order->phone)
            <p class="mt-1 text-gray-400">{{ $order->phone }}</p>
            @endif
        </div>
    </div>

    {{-- Statut paiement --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Paiement
        </h2>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold
                {{ $order->isPaid() ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                <span class="w-2 h-2 rounded-full {{ $order->isPaid() ? 'bg-green-500' : 'bg-yellow-500' }}"></span>
                {{ $order->isPaid() ? 'Payé' : 'En attente' }}
            </span>
            <span class="text-sm text-gray-400">via Stripe</span>
        </div>
        @if($order->paid_at)
        <p class="text-xs text-gray-400 mt-2">Payé le {{ $order->paid_at->format('d/m/Y à H:i') }}</p>
        @endif
    </div>

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('orders.index') }}"
           class="flex-1 inline-flex items-center justify-center gap-2 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Mes commandes
        </a>
        <a href="{{ route('services') }}"
           class="flex-1 inline-flex items-center justify-center gap-2 py-3.5 bg-white hover:bg-gray-50 text-gray-700 font-bold rounded-xl transition-all border border-gray-200 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Continuer mes achats
        </a>
    </div>

</div>

@endsection
