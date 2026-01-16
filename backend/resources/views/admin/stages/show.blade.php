@extends('layouts.admin')

@section('page-title', 'Détails du Stage')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Détails du Stage</h1>
        <p class="mb-0 text-muted">Informations détaillées du stage sélectionné</p>
    </div>
    <div>
        <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-primary me-2">
            <i class="bi bi-pencil-square me-2"></i>Modifier
        </a>
        <a href="{{ route('admin.stages') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>
</div>

<!-- Stage Details -->
<div class="row">
    <!-- Informations principales -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informations générales
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Titre</h6>
                        <p class="mb-3">{{ $stage->titre }}</p>

                        <h6 class="text-primary">Types de danse</h6>
                        <p class="mb-3">{{ $stage->types_danse }}</p>

                        <h6 class="text-primary">Niveau</h6>
                        <p class="mb-3">{{ ucfirst($stage->niveau) }}</p>

                        <h6 class="text-primary">Statut</h6>
                        <p class="mb-3">
                            @if($stage->statut === 'ouvert')
                                <span class="badge bg-success">Ouvert</span>
                            @elseif($stage->statut === 'complet')
                                <span class="badge bg-warning">Complet</span>
                            @elseif($stage->statut === 'annule')
                                <span class="badge bg-danger">Annulé</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $stage->statut)) }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-primary">Dates</h6>
                        <p class="mb-3">
                            Du {{ \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') }}<br>
                            au {{ \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') }}
                        </p>

                        <h6 class="text-primary">Horaires</h6>
                        <p class="mb-3">
                            De {{ \Carbon\Carbon::parse($stage->heure_debut)->format('H:i') }}<br>
                            à {{ \Carbon\Carbon::parse($stage->heure_fin)->format('H:i') }}
                        </p>

                        <h6 class="text-primary">Prix</h6>
                        <p class="mb-3">{{ number_format($stage->prix, 2) }} €</p>

                        <h6 class="text-primary">Capacité</h6>
                        <p class="mb-3">{{ $stage->capacite }} places</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary">Description</h6>
                        <p class="mb-0">{{ $stage->description ?: 'Aucune description' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations de lieu et options -->
    <div class="col-lg-4">
        <!-- Lieu -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-geo-alt me-2"></i>Lieu
                </h5>
            </div>
            <div class="card-body">
                <h6 class="text-info">{{ $stage->lieu }}</h6>
                <p class="mb-1">{{ $stage->adresse }}</p>
                <p class="mb-0">{{ $stage->code_postal }} {{ $stage->ville }}</p>
            </div>
        </div>

        <!-- Options -->
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-check-circle me-2"></i>Options
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-house-door me-2 {{ $stage->hebergement_disponible ? 'text-success' : 'text-muted' }}"></i>
                    <span class="{{ $stage->hebergement_disponible ? 'text-success' : 'text-muted' }}">
                        Hébergement {{ $stage->hebergement_disponible ? 'disponible' : 'non disponible' }}
                    </span>
                </div>

                <div class="d-flex align-items-center">
                    <i class="bi bi-cup-hot me-2 {{ $stage->repas_inclus ? 'text-success' : 'text-muted' }}"></i>
                    <span class="{{ $stage->repas_inclus ? 'text-success' : 'text-muted' }}">
                        Repas {{ $stage->repas_inclus ? 'inclus' : 'non inclus' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="card shadow">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                <small>Créé le {{ $stage->created_at->format('d/m/Y à H:i') }}</small>
                @if($stage->updated_at != $stage->created_at)
                    <br><small>Dernière modification le {{ $stage->updated_at->format('d/m/Y à H:i') }}</small>
                @endif
            </div>
            <div>
                <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-primary me-2">
                    <i class="bi bi-pencil-square me-2"></i>Modifier ce stage
                </a>
                <form action="{{ route('admin.stages.destroy', $stage) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')">
                        <i class="bi bi-trash me-2"></i>Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection