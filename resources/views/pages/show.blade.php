@extends('layouts.app')

@section('title', $produit->product_name)
@section('meta_description', Str::limit($produit->description, 160))

@section('contenue')

{{-- Fil d'Ariane --}}
<div class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors">Accueil</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('services') }}" class="hover:text-blue-600 transition-colors">Produits</a>
            @if($produit->category)
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('services', ['categorie' => $produit->category_id]) }}" class="hover:text-blue-600 transition-colors">
                {{ $produit->category->name }}
            </a>
            @endif
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 font-medium truncate max-w-xs">{{ $produit->product_name }}</span>
        </nav>
    </div>
</div>

{{-- ===== DÉTAIL PRODUIT ===== --}}
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

            {{-- Galerie image --}}
            <div class="space-y-4">
                <div class="w-full aspect-square bg-gradient-to-br from-blue-50 to-indigo-100 rounded-3xl flex items-center justify-center border border-gray-100 shadow-sm">
                    <svg class="w-40 h-40 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                {{-- Miniatures --}}
                <div class="grid grid-cols-4 gap-3">
                    @for($i = 0; $i < 4; $i++)
                    <div class="aspect-square bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl border-2 {{ $i === 0 ? 'border-blue-500' : 'border-gray-100' }} flex items-center justify-center cursor-pointer hover:border-blue-400 transition-colors">
                        <svg class="w-8 h-8 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Informations produit --}}
            <div x-data="{ qty: 1 }" class="space-y-6">
                {{-- Badge stock + Catégorie + Titre --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if($produit->stock === 0)
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-700 bg-red-50 border border-red-200 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            Rupture de stock
                        </span>
                        @elseif($produit->stock <= 5)
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-700 bg-orange-50 border border-orange-200 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>
                            Stock limité ({{ $produit->stock }} restant{{ $produit->stock > 1 ? 's' : '' }})
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            En stock
                        </span>
                        @endif
                        @if($produit->category)
                        <a href="{{ route('services', ['categorie' => $produit->category_id]) }}"
                           class="inline-flex items-center text-xs font-semibold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full hover:bg-indigo-100 transition-colors">
                            {{ $produit->category->name }}
                        </a>
                        @endif
                        @if($produit->is_featured)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-yellow-700 bg-yellow-50 border border-yellow-200 px-2.5 py-1 rounded-full">
                            ★ Produit vedette
                        </span>
                        @endif
                    </div>
                    <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                        {{ $produit->product_name }}
                    </h1>
                </div>

                {{-- Note --}}
                <div class="flex items-center gap-3">
                    <div class="flex text-yellow-400 gap-0.5">
                        @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500 font-medium">
                        {{ $produit->average_rating ?: '—' }} / 5 — {{ $produit->reviews_count }} avis
                    </span>
                </div>

                {{-- Prix --}}
                <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
                    <p class="text-4xl font-extrabold text-blue-700">
                        {{ number_format($produit->product_price, 2, ',', ' ') }} €
                    </p>
                    <p class="text-blue-500 text-sm mt-1">TVA incluse · Livraison gratuite dès 50 €</p>
                </div>

                {{-- Description --}}
                <div>
                    <h2 class="font-bold text-gray-900 mb-2">Description</h2>
                    <p class="text-gray-600 leading-relaxed text-sm">{{ $produit->description }}</p>
                </div>

                {{-- Quantité + Ajout au panier --}}
                <form method="POST" action="{{ route('cart.add', $produit->id) }}">
                    @csrf

                    @if($produit->stock > 0)
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Quantité
                            <span class="text-gray-400 font-normal ml-1">({{ $produit->stock }} disponible{{ $produit->stock > 1 ? 's' : '' }})</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="qty = Math.max(1, qty - 1)"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors font-bold text-lg">
                                −
                            </button>
                            <input type="number" name="quantity" :value="qty" x-model="qty"
                                   min="1" max="{{ $produit->stock }}"
                                   class="w-16 text-center border border-gray-200 rounded-xl py-2 font-bold text-gray-900 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
                            <button type="button" @click="qty = Math.min(qty + 1, {{ $produit->stock }})"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors font-bold text-lg">
                                +
                            </button>
                        </div>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        @if($produit->stock > 0)
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Ajouter au panier
                        </button>
                        @else
                        <div class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-4 bg-gray-100 text-gray-400 font-bold rounded-xl cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                            Rupture de stock
                        </div>
                        @endif
                    </div>
                </form>

                {{-- Garanties --}}
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Retour 30 jours
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Paiement sécurisé
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Livraison express
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Support 7j/7
                    </div>
                </div>

                {{-- Date d'ajout --}}
                <p class="text-xs text-gray-400 pt-2 border-t border-gray-100">
                    Ajouté le {{ $produit->created_at->translatedFormat('d F Y') }}
                    · Référence : #{{ str_pad($produit->id, 5, '0', STR_PAD_LEFT) }}
                </p>
            </div>
        </div>

        {{-- ===== ONGLETS : Description / Avis ===== --}}
        @php
            $reviews      = $produit->approvedReviews()->with('user')->get();
            $reviewsCount = $reviews->count();
            $avgRating    = $reviewsCount ? round($reviews->avg('rating'), 1) : 0;
            $userReviewed = auth()->check()
                ? $produit->reviews()->where('user_id', auth()->id())->exists()
                : false;
        @endphp

        <div x-data="{ tab: 'desc' }" class="mt-16">
            <div class="border-b border-gray-200 flex gap-0">
                <button @click="tab = 'desc'"
                        :class="tab === 'desc' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="px-6 py-3 text-sm font-semibold transition-colors">
                    Description complète
                </button>
                <button @click="tab = 'reviews'"
                        :class="tab === 'reviews' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                        class="px-6 py-3 text-sm font-semibold transition-colors">
                    Avis clients ({{ $reviewsCount }})
                </button>
            </div>

            <div x-show="tab === 'desc'" class="py-8 text-gray-600 leading-relaxed max-w-3xl">
                <p>{{ $produit->description }}</p>
                <p class="mt-4">Tous nos produits sont soigneusement contrôlés avant expédition. Nous nous engageons à livrer uniquement des articles conformes aux descriptions affichées sur notre boutique.</p>
            </div>

            <div x-show="tab === 'reviews'" x-cloak class="py-8 max-w-3xl">

                {{-- Résumé note --}}
                @if($reviewsCount > 0)
                <div class="flex items-center gap-4 mb-6 p-4 bg-blue-50 rounded-2xl border border-blue-100">
                    <div class="text-center">
                        <p class="text-4xl font-extrabold text-blue-700">{{ $avgRating }}</p>
                        <div class="flex text-yellow-400 gap-0.5 justify-center mt-1">
                            @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 fill-current {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $reviewsCount }} avis</p>
                    </div>
                </div>
                @endif

                {{-- Liste des avis --}}
                @forelse($reviews as $review)
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold text-sm text-gray-900">{{ $review->user->name }}</span>
                        </div>
                        <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex text-yellow-400 gap-0.5 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-3.5 h-3.5 fill-current {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                    @if($review->comment)
                    <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
                    @endif
                </div>
                @empty
                <p class="text-gray-400 text-sm py-4">Aucun avis pour le moment. Soyez le premier !</p>
                @endforelse

                {{-- Formulaire d'avis --}}
                @auth
                    @if(! $userReviewed)
                    <div class="mt-6 bg-white rounded-2xl border border-gray-200 p-5">
                        <h3 class="font-bold text-gray-900 mb-4">Laisser un avis</h3>
                        <form method="POST" action="{{ route('reviews.store', $produit->id) }}" x-data="{ rating: 0, hover: 0 }">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Note <span class="text-red-500">*</span></label>
                                <div class="flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                    <button type="button" @click="rating = {{ $i }}" @mouseenter="hover = {{ $i }}" @mouseleave="hover = 0">
                                        <svg class="w-8 h-8 fill-current transition-colors"
                                             :class="(hover || rating) >= {{ $i }} ? 'text-yellow-400' : 'text-gray-200'"
                                             viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" :value="rating">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Commentaire (optionnel)</label>
                                <textarea name="comment" rows="3" placeholder="Partagez votre expérience..."
                                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 resize-none transition-colors"></textarea>
                            </div>
                            <button type="submit" x-bind:disabled="rating === 0"
                                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-xl transition-all text-sm">
                                Soumettre l'avis
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="mt-6 bg-green-50 rounded-2xl border border-green-100 p-4 text-sm text-green-700 font-medium">
                        Vous avez déjà laissé un avis sur ce produit.
                    </div>
                    @endif
                @else
                <div class="mt-6 bg-gray-50 rounded-2xl border border-gray-200 p-4 text-sm text-gray-600">
                    <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Connectez-vous</a> pour laisser un avis.
                </div>
                @endauth
            </div>
        </div>

        {{-- Retour au catalogue --}}
        <div class="mt-8 pt-8 border-t border-gray-100">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Retour au catalogue
            </a>
        </div>
    </div>
</section>

{{-- ===== PRODUITS DE LA MÊME CATÉGORIE ===== --}}
@if($produitsRelated->isNotEmpty())
<section class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-1">Vous aimerez aussi</p>
                <h2 class="text-2xl font-bold text-gray-900">
                    Autres produits {{ $produit->category ? 'en ' . $produit->category->name : 'disponibles' }}
                </h2>
            </div>
            @if($produit->category)
            <a href="{{ route('services', ['categorie' => $produit->category_id]) }}"
               class="hidden sm:inline-flex items-center gap-1 text-blue-600 font-semibold hover:text-blue-800 text-sm transition-colors">
                Voir tout
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produitsRelated as $related)
            <a href="{{ route('produit.show', $related->id) }}"
               class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1">
                <div class="h-40 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center">
                    @if($related->image_url)
                    <img src="{{ $related->image_url }}" alt="{{ $related->product_name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                    <svg class="w-16 h-16 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    @endif
                </div>
                <div class="p-4">
                    <p class="font-semibold text-gray-900 text-sm line-clamp-2 group-hover:text-blue-600 transition-colors">
                        {{ $related->product_name }}
                    </p>
                    <p class="text-blue-700 font-bold mt-2">{{ $related->formatted_price }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
