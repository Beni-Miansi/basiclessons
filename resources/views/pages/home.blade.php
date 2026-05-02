@extends('layouts.app')

@section('title', 'Accueil')
@section('meta_description', 'ShopNow — Découvrez des milliers de produits de qualité livrés rapidement.')

@section('contenue')

{{-- ===== HERO ===== --}}
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white overflow-hidden">
    {{-- Décoration de fond --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-indigo-400/10 rounded-full blur-2xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/10 text-blue-100 text-sm font-medium px-3 py-1.5 rounded-full mb-6 backdrop-blur-sm">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Livraison gratuite dès 50 €
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Découvrez nos<br>
                    <span class="text-yellow-300">produits</span> de<br>
                    qualité premium
                </h1>
                <p class="text-lg text-blue-100 leading-relaxed mb-8 max-w-lg">
                    Une sélection rigoureuse de produits exceptionnels. Qualité garantie, livraison rapide, service client 7j/7.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('services') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 bg-white text-blue-700 font-bold rounded-xl hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                        Voir les produits
                    </a>
                    <a href="{{ route('apropos') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition-all backdrop-blur-sm border border-white/20">
                        En savoir plus
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex flex-wrap gap-8 mt-12 pt-8 border-t border-white/20">
                    <div>
                        <p class="text-3xl font-extrabold">10k+</p>
                        <p class="text-blue-200 text-sm mt-1">Clients satisfaits</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold">500+</p>
                        <p class="text-blue-200 text-sm mt-1">Produits disponibles</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold">4.9★</p>
                        <p class="text-blue-200 text-sm mt-1">Note moyenne</p>
                    </div>
                </div>
            </div>

            {{-- Illustration côté droit --}}
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="w-80 h-80 bg-white/10 rounded-3xl backdrop-blur-sm border border-white/20 flex items-center justify-center">
                        <svg class="w-48 h-48 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                  d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    {{-- Badge flottant --}}
                    <div class="absolute -top-4 -right-4 bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-2 rounded-xl shadow-lg rotate-3">
                        Nouveautés !
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-green-400 text-green-900 text-xs font-bold px-3 py-2 rounded-xl shadow-lg -rotate-2">
                        Livraison 24h
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== AVANTAGES ===== --}}
<section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4', 'title' => 'Livraison gratuite', 'desc' => 'Dès 50 € d\'achat'],
                ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Paiement sécurisé', 'desc' => 'SSL & 3D Secure'],
                ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'title' => 'Retours faciles', 'desc' => '30 jours pour changer d\'avis'],
                ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'title' => 'Support 7j/7', 'desc' => 'Réponse en moins d\'1h'],
            ] as $item)
            <div class="flex flex-col items-center text-center gap-3">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">{{ $item['title'] }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PRODUITS EN VEDETTE ===== --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-1">Sélection du moment</p>
                <h2 class="text-3xl font-bold text-gray-900">Produits en vedette</h2>
            </div>
            <a href="{{ route('services') }}" class="hidden sm:inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-800 transition-colors">
                Voir tout
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        @if($featuredProducts->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $produit)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 group overflow-hidden border border-gray-100 hover:-translate-y-1">
                {{-- Image placeholder --}}
                <div class="h-52 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center relative">
                    <svg class="w-20 h-20 text-blue-200 group-hover:text-blue-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-lg">Nouveau</span>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 text-sm mb-1 line-clamp-2 group-hover:text-blue-600 transition-colors">
                        {{ $produit->product_name }}
                    </h3>
                    <p class="text-gray-500 text-xs line-clamp-2 mb-3">{{ Str::limit($produit->description, 80) }}</p>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-lg font-bold text-blue-700">{{ number_format($produit->product_price, 2, ',', ' ') }} €</span>
                        <div class="flex gap-1.5">
                            @if($produit->stock > 0)
                            <form method="POST" action="{{ route('cart.add', $produit->id) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit"
                                        class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition-all shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Ajouter
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('produit.show', $produit->id) }}"
                               class="inline-flex items-center justify-center w-8 h-8 border border-gray-200 hover:border-blue-400 hover:text-blue-600 text-gray-400 rounded-lg transition-colors"
                               title="Voir le produit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="text-gray-500 font-medium">Aucun produit disponible pour le moment.</p>
            <p class="text-gray-400 text-sm mt-1">Revenez bientôt !</p>
        </div>
        @endif

        <div class="text-center mt-10 sm:hidden">
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-blue-600 text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-colors">
                Voir tous les produits
            </a>
        </div>
    </div>
</section>

{{-- ===== BANNIÈRE CTA ===== --}}
<section class="py-20 bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold mb-4">
            Prêt à commencer vos achats ?
        </h2>
        <p class="text-blue-100 text-lg mb-8">
            Inscrivez-vous gratuitement et profitez de 10 % de réduction sur votre première commande.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-blue-700 font-bold rounded-xl hover:bg-blue-50 transition-all shadow-lg hover:-translate-y-0.5">
                Créer un compte gratuit
            </a>
            <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white/10 text-white font-bold rounded-xl hover:bg-white/20 transition-all border border-white/20">
                Parcourir les produits
            </a>
        </div>
    </div>
</section>

{{-- ===== TÉMOIGNAGES ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-1">Ce qu'ils disent</p>
            <h2 class="text-3xl font-bold text-gray-900">Avis de nos clients</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['name' => 'Marie D.', 'initials' => 'MD', 'text' => 'Expérience d\'achat exceptionnelle ! Livraison ultra rapide et produits conformes aux descriptions. Je recommande vivement.', 'rating' => 5],
                ['name' => 'Thomas K.', 'initials' => 'TK', 'text' => 'Service client réactif et professionnel. J\'ai eu un petit problème avec ma commande et il a été résolu en moins de 2h.', 'rating' => 5],
                ['name' => 'Sophie L.', 'initials' => 'SL', 'text' => 'Les produits sont de très bonne qualité. Le site est agréable à utiliser et les prix sont compétitifs. Bravo !', 'rating' => 5],
            ] as $review)
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                <div class="flex text-yellow-400 gap-0.5 mb-4">
                    @for($i = 0; $i < $review['rating']; $i++)
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-gray-700 text-sm leading-relaxed mb-4">"{{ $review['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ $review['initials'] }}
                    </div>
                    <span class="font-semibold text-gray-900 text-sm">{{ $review['name'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
