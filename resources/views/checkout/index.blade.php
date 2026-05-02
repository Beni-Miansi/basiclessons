@extends('layouts.app')

@section('title', 'Commander')

@section('contenue')

<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Étapes --}}
        <div class="flex items-center gap-4 mb-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center text-xs font-bold">1</div>
                <span class="text-sm text-blue-100">Panier</span>
            </div>
            <div class="flex-1 h-px bg-white/20"></div>
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-xs font-bold text-blue-600">2</div>
                <span class="text-sm font-semibold">Livraison</span>
            </div>
            <div class="flex-1 h-px bg-white/20"></div>
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center text-xs font-bold">3</div>
                <span class="text-sm text-blue-100">Paiement</span>
            </div>
        </div>
        <h1 class="text-3xl font-extrabold">Finaliser la commande</h1>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        {{-- Formulaire livraison --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Informations personnelles --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">1</div>
                    Informations personnelles
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Prénom <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name', auth()->user()->name ? explode(' ', auth()->user()->name)[0] : '') }}" required
                               class="w-full border {{ $errors->has('first_name') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                        @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nom <span class="text-red-500">*</span></label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required
                               class="w-full border {{ $errors->has('last_name') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                        @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                               class="w-full border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+33 6 12 34 56 78"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                    </div>
                </div>
            </div>

            {{-- Adresse de livraison --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-2">
                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">2</div>
                    Adresse de livraison
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Adresse <span class="text-red-500">*</span></label>
                        <input type="text" name="address" value="{{ old('address') }}" required placeholder="12 rue de la Paix"
                               class="w-full border {{ $errors->has('address') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Complément d'adresse</label>
                        <input type="text" name="address2" value="{{ old('address2') }}" placeholder="Appartement, étage, bâtiment..."
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Code postal <span class="text-red-500">*</span></label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" required placeholder="75001"
                                   class="w-full border {{ $errors->has('postal_code') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                            @error('postal_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ville <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" required placeholder="Paris"
                                   class="w-full border {{ $errors->has('city') ? 'border-red-400' : 'border-gray-200' }} rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                            @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pays <span class="text-red-500">*</span></label>
                        <select name="country"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                            <option value="FR" selected>🇫🇷 France</option>
                            <option value="BE">🇧🇪 Belgique</option>
                            <option value="CH">🇨🇭 Suisse</option>
                            <option value="LU">🇱🇺 Luxembourg</option>
                            <option value="CA">🇨🇦 Canada</option>
                            <option value="MA">🇲🇦 Maroc</option>
                            <option value="TN">🇹🇳 Tunisie</option>
                            <option value="DZ">🇩🇿 Algérie</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-4">Notes de commande <span class="text-gray-400 font-normal text-sm">(optionnel)</span></h2>
                <textarea name="notes" rows="3" placeholder="Instructions spéciales pour la livraison..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Récapitulatif commande --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                <h2 class="font-bold text-gray-900 mb-5">Votre commande</h2>

                {{-- Articles --}}
                <div class="space-y-3 mb-5">
                    @foreach($cart as $item)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                            @if($item['image_url'])
                            <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-lg">
                            @else
                            <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                            <p class="text-xs text-gray-400">× {{ $item['quantity'] }}</p>
                        </div>
                        <p class="text-sm font-bold text-gray-900 shrink-0">
                            {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €
                        </p>
                    </div>
                    @endforeach
                </div>

                {{-- Totaux --}}
                <div class="space-y-2 text-sm border-t border-gray-100 pt-4 mb-5">
                    <div class="flex justify-between text-gray-600">
                        <span>Sous-total</span>
                        <span class="font-semibold">{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Livraison</span>
                        <span class="font-semibold {{ $shippingCost == 0 ? 'text-green-600' : '' }}">
                            {{ $shippingCost == 0 ? 'Gratuite' : number_format($shippingCost, 2, ',', ' ') . ' €' }}
                        </span>
                    </div>
                    <div class="border-t border-gray-100 pt-2 flex justify-between font-extrabold text-base text-gray-900">
                        <span>Total TTC</span>
                        <span class="text-blue-700">{{ number_format($total, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                {{-- Paiement --}}
                <div class="bg-gray-50 rounded-xl p-4 mb-5">
                    <p class="text-xs font-bold text-gray-700 mb-2 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Paiement sécurisé via
                    </p>
                    <div class="flex items-center gap-2">
                        <div class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">STRIPE</div>
                        <span class="text-xs text-gray-500">Visa, Mastercard, Apple Pay</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Payer {{ number_format($total, 2, ',', ' ') }} €
                </button>

                <p class="text-center text-xs text-gray-400 mt-3">
                    Vous serez redirigé vers Stripe pour finaliser le paiement.
                </p>
            </div>
        </div>
    </form>
</div>

@endsection
