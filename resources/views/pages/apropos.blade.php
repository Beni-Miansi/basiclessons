@extends('layouts.app')

@section('title', 'À propos')
@section('meta_description', 'Découvrez l\'histoire, les valeurs et l\'équipe derrière ShopNow.')

@section('contenue')

{{-- ===== EN-TÊTE DE PAGE ===== --}}
<section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-blue-200 font-semibold text-sm uppercase tracking-widest mb-3">Notre histoire</p>
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">À propos de ShopNow</h1>
        <p class="text-blue-100 text-lg max-w-2xl mx-auto">
            Une passion pour la qualité, un engagement envers nos clients — voici qui nous sommes.
        </p>
    </div>
</section>

{{-- ===== HISTOIRE ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="w-full h-80 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-3xl flex items-center justify-center">
                    <svg class="w-40 h-40 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-xl p-4 border border-gray-100">
                    <p class="text-3xl font-extrabold text-blue-700">2019</p>
                    <p class="text-gray-500 text-xs font-medium">Année de création</p>
                </div>
                <div class="absolute -top-6 -left-6 bg-blue-600 rounded-2xl shadow-xl p-4 text-white">
                    <p class="text-3xl font-extrabold">10k+</p>
                    <p class="text-blue-200 text-xs font-medium">Clients fidèles</p>
                </div>
            </div>

            <div>
                <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-2">Notre mission</p>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">
                    Rendre le shopping en ligne <span class="text-blue-600">simple et agréable</span>
                </h2>
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        Fondée en 2019, ShopNow est née d'une conviction simple : le commerce en ligne doit être
                        accessible, fiable et agréable pour tous. Nous avons voulu créer une boutique qui place
                        l'expérience client au cœur de chaque décision.
                    </p>
                    <p>
                        Aujourd'hui, nous proposons une sélection rigoureuse de produits de qualité, soigneusement
                        choisis par notre équipe d'experts. Chaque article est testé et validé avant d'être mis en ligne.
                    </p>
                    <p>
                        Notre engagement : livrer rapidement, rembourser sans tracas, et répondre à chaque question
                        avec le sourire. Votre satisfaction est notre plus belle récompense.
                    </p>
                </div>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors">
                    Découvrir nos produits
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== VALEURS ===== --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-2">Ce qui nous guide</p>
            <h2 class="text-3xl font-bold text-gray-900">Nos valeurs fondamentales</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Qualité</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Chaque produit est soigneusement sélectionné et vérifié. Nous n'acceptons que le meilleur pour nos clients.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Service Client</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Notre équipe est disponible 7j/7 pour répondre à vos questions et résoudre vos problèmes rapidement.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Rapidité</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Livraison en 24 à 48h sur la plupart des commandes. Parce que votre temps est précieux.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Satisfaction garantie</h3>
                <p class="text-gray-500 text-sm leading-relaxed">30 jours pour changer d'avis. Si vous n'êtes pas satisfait, nous remboursons sans condition.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Durabilité</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Nous travaillons avec des fournisseurs responsables et privilégions des emballages éco-conçus.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Sécurité</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Paiements chiffrés SSL, données protégées, et politique de confidentialité transparente.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== ÉQUIPE ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide mb-2">Les visages derrière ShopNow</p>
            <h2 class="text-3xl font-bold text-gray-900">Notre équipe</h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-24 h-24 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-blue-600">AM</span>
                </div>
                <h3 class="font-bold text-gray-900">Alexis Morin</h3>
                <p class="text-gray-500 text-sm mt-1">CEO & Fondateur</p>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-indigo-600">LB</span>
                </div>
                <h3 class="font-bold text-gray-900">Léa Bernard</h3>
                <p class="text-gray-500 text-sm mt-1">Responsable produits</p>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-purple-600">HP</span>
                </div>
                <h3 class="font-bold text-gray-900">Hugo Petit</h3>
                <p class="text-gray-500 text-sm mt-1">Directeur technique</p>
            </div>
            <div class="text-center">
                <div class="w-24 h-24 bg-pink-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-pink-600">CS</span>
                </div>
                <h3 class="font-bold text-gray-900">Clara Simon</h3>
                <p class="text-gray-500 text-sm mt-1">Service client</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Des questions ? Contactez-nous !</h2>
        <p class="text-blue-100 mb-8">Notre équipe est disponible du lundi au dimanche, de 8h à 22h.</p>
        <a href="mailto:contact@shopnow.fr"
           class="inline-flex items-center gap-2 px-8 py-4 bg-white text-blue-700 font-bold rounded-xl hover:bg-blue-50 transition-all shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Envoyer un email
        </a>
    </div>
</section>

@endsection
