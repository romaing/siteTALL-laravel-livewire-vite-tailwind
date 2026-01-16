@extends('layouts.public')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold mb-4">{{ $stage->titre }}</h1>
            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                <div class="flex items-center">
                    <i class="bi bi-calendar-event font-semibold mr-2"></i>
                    <span>{{ $stage->date_debut->format('d/m/Y') }} - {{ $stage->date_fin->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center">
                    <i class="bi bi-geo-alt font-semibold mr-2"></i>
                    <span>{{ $stage->lieu }}, {{ $stage->ville }}</span>
                </div>
                <div class="flex items-center">
                    <i class="bi bi-cash font-semibold mr-2"></i>
                    <span>{{ $stage->prix }}€</span>
                </div>
                <div class="flex items-center">
                    <i class="bi bi-people font-semibold mr-2"></i>
                    <span>{{ $stage->places_disponibles }} places restantes</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Image -->
                @if($stage->photo_url)
                    <div class="rounded-lg overflow-hidden">
                        <img src="{{ $stage->photo_url }}" alt="{{ $stage->titre }}" class="w-full h-64 object-cover">
                    </div>
                @endif

                <!-- Description -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Description</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $stage->description }}</p>
                </div>

                <!-- Programme -->
                @if($stage->programme)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Programme</h2>
                    <div class="prose max-w-none">
                        {!! nl2br(e($stage->programme)) !!}
                    </div>
                </div>
                @endif

                <!-- Informations pratiques -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Informations pratiques</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold mb-2">Niveau requis</h3>
                            <p class="text-gray-700">{{ $stage->niveau }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2">Capacité</h3>
                            <p class="text-gray-700">{{ $stage->capacite }} personnes maximum</p>
                        </div>
                        @if($stage->hebergement_disponible)
                        <div>
                            <h3 class="font-semibold mb-2">Hébergement</h3>
                            <p class="text-gray-700">{{ $stage->infos_hebergement }}</p>
                        </div>
                        @endif
                        @if($stage->repas_inclus)
                        <div>
                            <h3 class="font-semibold mb-2">Repas</h3>
                            <p class="text-gray-700">{{ $stage->infos_repas }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Professeur -->
                @if($stage->professeur)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Professeur</h3>
                    <div class="text-center">
                        @if($stage->professeur->photo_url)
                            <img src="{{ $stage->professeur->photo_url }}" alt="{{ $stage->professeur->nom }}" class="w-20 h-20 rounded-full mx-auto mb-3 object-cover">
                        @endif
                        <h4 class="font-semibold">{{ $stage->professeur->nom }}</h4>
                        <p class="text-gray-600 text-sm">{{ $stage->professeur->specialites }}</p>
                    </div>
                </div>
                @endif

                <!-- Statut -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Statut</h3>
                    <div class="text-center">
                        <span class="px-4 py-2 rounded-full text-sm font-medium
                            @if($stage->statut === 'ouvert') bg-green-100 text-green-800
                            @elseif($stage->statut === 'complet') bg-red-100 text-red-800
                            @elseif($stage->statut === 'annule') bg-gray-100 text-gray-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ ucfirst($stage->statut) }}
                        </span>
                    </div>
                </div>

                <!-- Inscription -->
                @if($stage->statut === 'ouvert' && $stage->places_disponibles > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">S'inscrire</h3>
                    <livewire('inscription-form', ['stage' => $stage])
                </div>
                @elseif($stage->statut === 'complet')
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-yellow-800">Liste d'attente</h3>
                    <p class="text-yellow-700 mb-4">Ce stage est complet, mais vous pouvez vous inscrire sur liste d'attente.</p>
                    <livewire('inscription-form', ['stage' => $stage, 'listeAttente' => true])
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>
@endsection