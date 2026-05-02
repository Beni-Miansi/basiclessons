@extends('layouts.app')

@section('title', 'Mon panier')

@section('contenue')

{{-- En-tête --}}
<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold">Mon panier</h1>
        <p class="text-blue-100 mt-1">
            {{ $count }} {{ $count > 1 ? 'articles' : 'article' }}
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(empty($cart))
    {{-- Panier vide --}}
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-24 h-24 bg-blue-50 rounded-3xl flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Votre panier est vide</h2>
        <p class="text-gray-500 mb-8">Découvrez notre sélection de produits et commencez vos achats.</p>
        <a href="{{ route('services') }}"
           class="inline-flex items-center gap-2 px-8 py-4 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
            </svg>
            Voir les produits
        </a>
    </div>

    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Articles --}}
        <div class="lg:col-span-2 space-y-4">

            <div class="flex items-center justify-between mb-2">
                <h2 class="font-bold text-gray-900">Articles ({{ $count }})</h2>
                <form method="POST" action="{{ route('cart.clear') }}"
                      x-data @submit.prevent="if(confirm('Vider le panier ?')) $el.submit()">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium transition-colors">
                        Vider le panier
                    </button>
                </form>
            </div>

            @foreach($cart as $id => $item)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center gap-5">
                {{-- Image --}}
                <div class="w-20 h-20 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-xl flex items-center justify-center shrink-0 overflow-hidden">
                    @if($item['image_url'])
                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-xl">
                    @else
                    <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    @endif
                </div>

                {{-- Infos --}}
                <div class="flex-1 min-w-0">
                    <a href="{{ route('produit.show', $id) }}" class="font-bold text-gray-900 hover:text-blue-600 transition-colors line-clamp-1">
                        {{ $item['name'] }}
                    </a>
                    <p class="text-blue-700 font-bold mt-1">{{ number_format($item['price'], 2, ',', ' ') }} € / unité</p>
                </div>

                {{-- Quantité --}}
                <form method="POST" action="{{ route('cart.update', $id) }}" class="flex items-center gap-2"
                      x-data="{ qty: {{ $item['quantity'] }} }">
                    @csrf @method('PATCH')
                    <button type="button" @click="qty = Math.max(1, qty - 1)"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors font-bold text-lg leading-none">−</button>
                    <input type="number" name="quantity" :value="qty" min="1"
                           class="w-12 text-center border border-gray-200 rounded-lg py-1.5 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500"
                           @change="qty = Math.max(1, parseInt($event.target.value) || 1); $el.closest('form').submit()">
                    <button type="button" @click="qty++; $el.closest('form').submit()"
                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors font-bold text-lg leading-none">+</button>
                </form>

                {{-- Sous-total --}}
                <div class="text-right min-w-20">
                    <p class="font-extrabold text-gray-900">
                        {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €
                    </p>
                </div>

                {{-- Supprimer --}}
                <form method="POST" action="{{ route('cart.remove', $id) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
            @endforeach

            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold text-sm transition-colors mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Continuer les achats
            </a>
        </div>

        {{-- Récapitulatif --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                <h2 class="font-bold text-gray-900 text-lg mb-5">Récapitulatif</h2>

                @php
                    $shipping    = $total >= 50 ? 0 : 5.99;
                    $couponSession = session('coupon');
                    $couponModel = $couponSession ? \App\Models\Coupon::find($couponSession['id']) : null;
                    $discount    = ($couponModel && $couponModel->isValid($total)) ? $couponModel->discountFor($total) : 0;
                    $grandTotal  = max(0, $total + $shipping - $discount);
                @endphp

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Sous-total ({{ $count }} articles)</span>
                        <span class="font-semibold">{{ number_format($total, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Livraison</span>
                        <span class="font-semibold {{ $shipping == 0 ? 'text-green-600' : '' }}">
                            {{ $shipping == 0 ? 'Gratuite' : number_format($shipping, 2, ',', ' ') . ' €' }}
                        </span>
                    </div>
                    @if($discount > 0)
                    <div class="flex justify-between text-green-700">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M17 17h.01M3 3l18 18"/>
                            </svg>
                            Code <span class="font-mono font-bold">{{ $couponModel->code }}</span>
                        </span>
                        <span class="font-semibold">− {{ number_format($discount, 2, ',', ' ') }} €</span>
                    </div>
                    @endif
                    @if($total < 50)
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-xs text-blue-700">
                        Plus que <strong>{{ number_format(50 - $total, 2, ',', ' ') }} €</strong> pour la livraison gratuite !
                    </div>
                    @endif
                    <div class="border-t border-gray-100 pt-3 flex justify-between text-base font-extrabold text-gray-900">
                        <span>Total TTC</span>
                        <span class="text-blue-700">{{ number_format($grandTotal, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                {{-- Code promo --}}
                @if($discount > 0)
                <form method="DELETE" action="{{ route('coupon.remove') }}" class="mt-3">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-2 text-sm text-red-500 hover:text-red-700 font-medium border border-red-200 rounded-xl hover:bg-red-50 transition-colors">
                        Retirer le code promo
                    </button>
                </form>
                @else
                @if(session('coupon_error'))
                <p class="text-xs text-red-500 mt-2">{{ session('coupon_error') }}</p>
                @endif
                <form method="POST" action="{{ route('coupon.apply') }}" class="mt-3 flex gap-2">
                    @csrf
                    <input type="text" name="code" placeholder="Code promo" value="{{ old('code') }}"
                           class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-colors uppercase">
                    <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold rounded-xl transition-colors">
                        OK
                    </button>
                </form>
                @endif

                <a href="{{ route('checkout.index') }}"
                   class="mt-6 w-full inline-flex items-center justify-center gap-2 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Passer la commande
                </a>

                {{-- Sécurité --}}
                <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Paiement 100% sécurisé
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
