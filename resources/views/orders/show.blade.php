@extends('layouts.app')

@section('title', 'Commande ' . $order->order_number)

@section('contenue')

<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 text-blue-200 text-sm mb-2">
            <a href="{{ route('orders.index') }}" class="hover:text-white transition-colors">Mes commandes</a>
            <span>/</span>
            <span class="text-white">{{ $order->order_number }}</span>
        </div>
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold">Commande {{ $order->order_number }}</h1>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-bold
                bg-white/20 text-white">
                {{ $order->status_label }}
            </span>
        </div>
        <p class="text-blue-100 text-sm mt-1">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
    </div>
</section>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    {{-- Statut paiement --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl {{ $order->isPaid() ? 'bg-green-100' : 'bg-yellow-100' }} flex items-center justify-center shrink-0">
            @if($order->isPaid())
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            @else
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            @endif
        </div>
        <div>
            <p class="font-semibold text-gray-900 text-sm">
                Paiement {{ $order->isPaid() ? 'effectué' : 'en attente' }} via Stripe
            </p>
            @if($order->paid_at)
            <p class="text-xs text-gray-400">Le {{ $order->paid_at->format('d/m/Y à H:i') }}</p>
            @endif
        </div>
    </div>

    {{-- Articles --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4">Articles</h2>
        <div class="divide-y divide-gray-50">
            @foreach($order->items as $item)
            <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                    <p class="text-xs text-gray-400">{{ number_format($item->product_price, 2, ',', ' ') }} € × {{ $item->quantity }}</p>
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

    {{-- Adresse + Infos client --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 mb-3 text-sm">Adresse de livraison</h2>
            <div class="text-sm text-gray-600 space-y-0.5">
                <p class="font-semibold text-gray-900">{{ $order->full_name }}</p>
                <p>{{ $order->address }}</p>
                @if($order->address2)
                <p>{{ $order->address2 }}</p>
                @endif
                <p>{{ $order->postal_code }} {{ $order->city }}</p>
                <p>{{ $order->country }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-bold text-gray-900 mb-3 text-sm">Contact</h2>
            <div class="text-sm text-gray-600 space-y-1">
                <p>{{ $order->email }}</p>
                @if($order->phone)
                <p>{{ $order->phone }}</p>
                @endif
            </div>
            @if($order->notes)
            <h2 class="font-bold text-gray-900 mb-1 mt-4 text-sm">Notes</h2>
            <p class="text-sm text-gray-500 italic">{{ $order->notes }}</p>
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3">
        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour aux commandes
        </a>
        <a href="{{ route('services') }}"
           class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all text-sm shadow-sm">
            Continuer mes achats
        </a>
    </div>

</div>

@endsection
