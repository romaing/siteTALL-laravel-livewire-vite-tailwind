@extends('layouts.public')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="section-title">Nos Tarifs</h1>
            <hr class="divider" />
            <p class="text-xl text-gray-600">
                Des tarifs accessibles pour tous les niveaux et tous les budgets.
            </p>
        </div>

        <!-- Abonnement Annuel -->
        <div class="mb-16 reveal">
            <h2 class="section-title">Abonnement Annuel</h2>
            <hr class="divider" />
            <p class="text-center text-gray-600 mb-8">4 formules disponibles - Cours gratuit offert en début d'année</p>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6 text-center border-2 border-primary">
                    <div class="text-2xl font-bold text-primary mb-2">1h/semaine</div>
                    <div class="text-lg font-semibold mb-4">Adulte: 450€</div>
                    <div class="text-lg font-semibold mb-4">Enfant: 380€</div>
                    <p class="text-gray-600 text-sm">1 cours par semaine</p>
                    <div class="mt-2 text-sm text-primary font-semibold">Le plus populaire !</div>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-2xl font-bold text-primary mb-2">2h/semaine</div>
                    <div class="text-lg font-semibold mb-4">Adulte: 720€</div>
                    <div class="text-lg font-semibold mb-4">Enfant: 620€</div>
                    <p class="text-gray-600 text-sm">2 cours par semaine</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-2xl font-bold text-primary mb-2">3h/semaine</div>
                    <div class="text-lg font-semibold mb-4">Adulte: 950€</div>
                    <div class="text-lg font-semibold mb-4">Enfant: 820€</div>
                    <p class="text-gray-600 text-sm">3 cours par semaine</p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <div class="text-2xl font-bold text-primary mb-2">Full Pass</div>
                    <div class="text-lg font-semibold mb-4">Adulte: 1200€</div>
                    <div class="text-lg font-semibold mb-4">Enfant: 1050€</div>
                    <p class="text-gray-600 text-sm">Cours illimités</p>
                </div>
            </div>
        </div>

        <!-- Cours Réguliers -->
        <div class="mb-16 reveal">
            <h2 class="section-title">Cours Réguliers</h2>
            <hr class="divider" />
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
            <h2 class="section-title">Stages</h2>
            <hr class="divider" />
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-4">Stage Week-end</h3>
                    <div class="text-3xl font-bold text-primary mb-4">120€</div>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Samedi et dimanche</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>8 heures de cours</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pause déjeuner comprise</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Niveaux débutant et intermédiaire</li>
                    </ul>
                </div>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold mb-4">Stage Intensif</h3>
                    <div class="text-3xl font-bold text-primary mb-4">200€</div>
                    <ul class="text-gray-600 space-y-2">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>3 jours consécutifs</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>15 heures de cours</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Programme complet</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Niveaux tous niveaux</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Options Supplémentaires -->
        <div class="mb-16">
            <h2 class="section-title">Options Supplémentaires</h2>
            <hr class="divider" />
            <div class="bg-gray-50 rounded-lg p-8">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xl font-semibold mb-4"><i class="bi bi-mortarboard-fill text-primary me-2"></i>Cours Privés</h3>
                        <p class="text-gray-600 mb-2">Cours individuel ou en petit groupe</p>
                        <div class="text-2xl font-bold text-primary">40€/heure</div>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-4"><i class="bi bi-heart-fill text-primary me-2"></i>Cours en Couple</h3>
                        <p class="text-gray-600 mb-2">Tarif préférentiel pour les couples</p>
                        <div class="text-2xl font-bold text-primary">25€/cours</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Conditions -->
        <div class="bg-primary/10 rounded-lg p-8">
            <h2 class="section-title">Conditions de paiement</h2>
            <hr class="divider" />
            <ul class="text-gray-700 space-y-2">
                <li>• Paiement par chèque, espèces ou virement bancaire</li>
                <li>• Paiement en plusieurs fois possible pour les stages</li>
                <li>• Aucun remboursement après le premier cours</li>
                <li>• Report possible en cas de justificatif médical</li>
            </ul>
        </div>
    </div>
</div>
    </div>
</div>

<!-- Call to action-->
<section style="background-color: #1f2937; color: white; padding: 5rem 0;">
    <div style="max-width: 1140px; margin: 0 auto; padding: 0 1rem;">
        <div class="text-center">
            <h2 style="margin-bottom: 1.5rem; font-size: 2.5rem; font-weight: 700;">Des questions sur nos tarifs ?</h2>
            <p style="margin-bottom: 2rem; font-size: 1.25rem;">N'hésitez pas à nous contacter !</p>
            <a href="/contact" style="background-color: white; color: #1f2937; padding: 1rem 2rem; border-radius: 0.375rem; font-size: 1.25rem; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                Nous contacter
            </a>
        </div>
    </div>
</section>
</div>
@endsection