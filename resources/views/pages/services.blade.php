@extends('layouts.app')

@section('title', 'Nos Produits')
@section('meta_description', 'Parcourez notre catalogue de produits de qualité.')

@section('contenue')

{{-- ===== EN-TÊTE ===== --}}
<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <p class="text-blue-200 text-sm font-semibold uppercase tracking-widest mb-2">Catalogue</p>
                <h1 class="text-3xl md:text-4xl font-extrabold">Tous nos produits</h1>
                <p class="text-blue-100 mt-2">
                    {{ $produits->total() }} {{ $produits->total() > 1 ? 'produits disponibles' : 'produit disponible' }}
                    @if(request('categorie'))
                        @php $cat = $categories->firstWhere('id', request('categorie')); @endphp
                        @if($cat) · <span class="font-semibold">{{ $cat->name }}</span> @endif
                    @endif
                </p>
            </div>
            {{-- Barre de recherche --}}
            <form method="GET" action="{{ route('services') }}" id="search-form" class="w-full md:w-96">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-blue-300 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Rechercher un produit..."
                           class="w-full bg-white/10 border border-white/20 text-white placeholder-blue-200 rounded-xl pl-10 pr-10 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-white/40 backdrop-blur-sm">
                    @if(request('search'))
                    <a href="{{ route('services', request()->except('search', 'page')) }}"
                       class="absolute right-3 top-1/2 -translate-y-1/2 text-blue-200 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                    @endif
                    {{-- Conserver les autres filtres --}}
                    @foreach(request()->except('search', 'page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                </div>
            </form>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ===== SIDEBAR FILTRES ===== --}}
        <aside class="lg:w-60 shrink-0">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sticky top-20">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-900">Filtres</h2>
                    @if(request()->hasAny(['categorie', 'prix_max', 'tri', 'search']))
                    <a href="{{ route('services') }}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">Réinitialiser</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('services') }}">
                    @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    {{-- Catégories --}}
                    <div class="mb-5">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Catégorie</p>
                        <div class="space-y-2">
                            <label class="flex items-center justify-between gap-2 cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="categorie" value=""
                                           {{ !request('categorie') ? 'checked' : '' }}
                                           class="text-blue-600 border-gray-300 focus:ring-blue-500"
                                           onchange="this.form.submit()">
                                    <span class="text-sm text-gray-700 group-hover:text-blue-600 transition-colors">Toutes</span>
                                </div>
                                <span class="text-xs text-gray-400 font-medium">{{ $produits->total() }}</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="flex items-center justify-between gap-2 cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="categorie" value="{{ $cat->id }}"
                                           {{ request('categorie') == $cat->id ? 'checked' : '' }}
                                           class="text-blue-600 border-gray-300 focus:ring-blue-500"
                                           onchange="this.form.submit()">
                                    <span class="text-sm text-gray-700 group-hover:text-blue-600 transition-colors">{{ $cat->name }}</span>
                                </div>
                                <span class="text-xs text-gray-400 font-medium">{{ $cat->products_count }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Prix max --}}
                    <div class="mb-5" x-data="{ val: {{ request('prix_max', 500) }} }">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Prix maximum</p>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-gray-500">0 €</span>
                            <span class="text-sm font-bold text-blue-700" x-text="val + ' €'"></span>
                        </div>
                        <input type="range" name="prix_max" min="0" max="500" step="10"
                               x-model="val"
                               value="{{ request('prix_max', 500) }}"
                               class="w-full accent-blue-600"
                               onchange="this.form.submit()">
                    </div>

                    {{-- Tri --}}
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Trier par</p>
                        <select name="tri" onchange="this.form.submit()"
                                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition-colors">
                            <option value="nom"       {{ request('tri', 'nom') === 'nom'       ? 'selected' : '' }}>Nom A → Z</option>
                            <option value="prix_asc"  {{ request('tri') === 'prix_asc'         ? 'selected' : '' }}>Prix croissant</option>
                            <option value="prix_desc" {{ request('tri') === 'prix_desc'        ? 'selected' : '' }}>Prix décroissant</option>
                            <option value="recent"    {{ request('tri') === 'recent'           ? 'selected' : '' }}>Nouveautés</option>
                        </select>
                    </div>
                </form>
            </div>
        </aside>

        {{-- ===== GRILLE PRODUITS ===== --}}
        <div class="flex-1">
            @if($produits->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($produits as $produit)
                <article class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 group overflow-hidden border border-gray-100 hover:-translate-y-1 flex flex-col">
                    <div class="relative h-52 bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center overflow-hidden">
                        @if($produit->image_url)
                        <img src="{{ $produit->image_url }}" alt="{{ $produit->product_name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                        <svg class="w-24 h-24 text-blue-200 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        @endif
                        @if($produit->is_featured)
                        <span class="absolute top-3 left-3 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-lg">★ Vedette</span>
                        @endif
                        @if($produit->stock === 0)
                        <span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">Rupture</span>
                        @elseif($produit->stock <= 5)
                        <span class="absolute top-3 right-3 bg-orange-400 text-white text-xs font-bold px-2 py-1 rounded-lg">Stock limité</span>
                        @else
                        <span class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-lg">En stock</span>
                        @endif
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        @if($produit->category)
                        <span class="inline-flex items-center text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full w-fit mb-2">
                            {{ $produit->category->name }}
                        </span>
                        @endif
                        <h2 class="font-bold text-gray-900 text-base mb-1.5 line-clamp-2 group-hover:text-blue-600 transition-colors">
                            {{ $produit->product_name }}
                        </h2>
                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 mb-4 flex-1">
                            {{ $produit->description }}
                        </p>
                        <div class="pt-4 border-t border-gray-100 mt-auto">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xl font-extrabold text-blue-700">{{ $produit->formatted_price }}</span>
                                <p class="text-xs text-gray-400">TVA incluse</p>
                            </div>
                            <div class="flex gap-2">
                                @if($produit->stock > 0)
                                <form method="POST" action="{{ route('cart.add', $produit->id) }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm hover:shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        Ajouter
                                    </button>
                                </form>
                                @else
                                <span class="flex-1 inline-flex items-center justify-center text-xs font-semibold text-gray-400 bg-gray-100 px-4 py-2.5 rounded-xl">
                                    Rupture
                                </span>
                                @endif
                                <a href="{{ route('produit.show', $produit->id) }}"
                                   class="inline-flex items-center justify-center w-10 h-10 border border-gray-200 hover:border-blue-400 hover:text-blue-600 text-gray-400 rounded-xl transition-colors shrink-0"
                                   title="Voir le produit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10 flex justify-center">
                {{ $produits->appends(request()->query())->links('pagination::tailwind') }}
            </div>

            @else
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Aucun produit trouvé</h2>
                <p class="text-gray-500 text-sm mb-6">Essayez de modifier vos filtres ou votre recherche.</p>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-blue-600 text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-colors text-sm">
                    Voir tous les produits
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
