@extends('layouts.public')

@section('content')
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Nos Tarifs</h1>
            <p class="text-xl text-gray-600">
                Des tarifs accessibles pour tous les niveaux et tous les budgets.
            </p>
        </div>
        
        <!-- Cours Réguliers -->
        <div class="mb-16 reveal">
            <h2 class="text-3xl font-bold text-center mb-8">Cours Réguliers</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-primary mb-4">15€</div>
                    <div class="text-xl font-semibold mb-2">Cours à l'unité</div>
                    <p class="text-gray-600">Par personne et par cours</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 text-center border-2 border-primary">
                    <div class="text-4xl font-bold text-primary mb-4">50€</div>
                    <div class="text-xl font-semibold mb-2">Forfait 4 cours</div>
                    <p class="text-gray-600">Le plus populaire !</p>
                    <div class="mt-2 text-sm text-primary font-semibold">Économisez 10€</div>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-4xl font-bold text-primary mb-4">85€</div>
                    <div class="text-xl font-semibold mb-2">Forfait 8 cours</div>
                    <p class="text-gray-600">Par personne</p>
                    <div class="mt-2 text-sm text-primary font-semibold">Économisez 35€</div>
                </div>
            </div>
        </div>
        
        <!-- Stages -->
        <div class="mb-16 reveal">
            <h2 class="text-3xl font-bold text-center mb-8">Stages</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-4">Stage Week-end</h3>
                    <div class="text-3xl font-bold text-primary mb-4">120€</div>
                    <ul class="text-gray-600 space-y-2">
                        <li>✅ Samedi et dimanche</li>
                        <li>✅ 8 heures de cours</li>
                        <li>✅ Pause déjeuner comprise</li>
                        <li>✅ Niveaux débutant et intermédiaire</li>
                    </ul>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-4">Stage Intensif</h3>
                    <div class="text-3xl font-bold text-primary mb-4">200€</div>
                    <ul class="text-gray-600 space-y-2">
                        <li>✅ 3 jours consécutifs</li>
                        <li>✅ 15 heures de cours</li>
                        <li>✅ Programme complet</li>
                        <li>✅ Niveaux tous niveaux</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Options Supplémentaires -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center mb-8">Options Supplémentaires</h2>
            <div class="bg-gray-50 rounded-lg p-8">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-semibold mb-4">🎓 Cours Privés</h3>
                        <p class="text-gray-600 mb-2">Cours individuel ou en petit groupe</p>
                        <div class="text-2xl font-bold text-primary">40€/heure</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-4">👫 Cours en Couple</h3>
                        <p class="text-gray-600 mb-2">Tarif préférentiel pour les couples</p>
                        <div class="text-2xl font-bold text-primary">25€/cours</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Conditions -->
        <div class="bg-primary/10 rounded-lg p-8">
            <h2 class="text-2xl font-bold mb-4">Conditions de paiement</h2>
            <ul class="text-gray-700 space-y-2">
                <li>• Paiement par chèque, espèces ou virement bancaire</li>
                <li>• Paiement en plusieurs fois possible pour les stages</li>
                <li>• Aucun remboursement après le premier cours</li>
                <li>• Report possible en cas de justificatif médical</li>
            </ul>
        </div>
        
        <div class="mt-8 text-center">
            <p class="text-lg text-gray-600 mb-4">
                Des questions sur nos tarifs ? N'hésitez pas à nous contacter !
            </p>
            <a href="/contact" class="btn-primary">
                Nous contacter
            </a>
        </div>
    </div>
</div>
</div>
@endsection