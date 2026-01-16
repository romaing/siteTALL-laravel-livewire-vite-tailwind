@extends('layouts.admin')

@section('page-title', 'Détails du Cours')

@section('admin-content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $cour->titre }}</h1>
    <div>
        <a href="{{ route('admin.cours.edit', $cour) }}" class="d-none d-sm-inline-block btn btn-warning shadow-sm">
            <i class="bi bi-pencil fa-sm text-white-50 me-2"></i>Modifier
        </a>
        <a href="{{ route('admin.cours') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left fa-sm text-white-50 me-2"></i>Retour à la liste
        </a>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Main Content Column -->
    <div class="col-lg-8 mb-4">
        <!-- Basic Information Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Titre</label>
                            <p class="h5 mb-0 font-weight-bold text-gray-800">{{ $cour->titre }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Type de danse</label>
                            <p class="h5 mb-0 font-weight-bold text-gray-800">{{ $cour->type_danse }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Niveau</label>
                            <p class="mb-0">{{ $cour->niveau }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Statut</label>
                            <p class="mb-0">
                                @if($cour->actif)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule & Location Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Horaires et lieu</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Jour de la semaine</label>
                            <p class="mb-0">{{ $cour->jour_semaine }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Horaire</label>
                            <p class="mb-0">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($cour->heure_debut)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($cour->heure_fin)->format('H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Lieu</label>
                            <p class="mb-0">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $cour->lieu }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Adresse complète</label>
                            <p class="mb-0">
                                @if($cour->adresse)
                                    <i class="bi bi-house-door me-1"></i>
                                    {{ $cour->adresse }}
                                    @if($cour->ville), {{ $cour->ville }}@endif
                                    @if($cour->code_postal) {{ $cour->code_postal }}@endif
                                @else
                                    <span class="text-muted">Non spécifiée</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tarifs</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Prix mensuel</label>
                            <p class="h5 mb-0 font-weight-bold text-primary">{{ number_format($cour->prix_mensuel, 2) }} €</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="text-xs font-weight-bold text-uppercase mb-1">Prix essai</label>
                            <p class="mb-0">
                                @if($cour->prix_essai)
                                    {{ number_format($cour->prix_essai, 2) }} €
                                @else
                                    <span class="text-muted">Non spécifié</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description Card -->
        @if($cour->description)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Description</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $cour->description }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar Column -->
    <div class="col-lg-4">
        <!-- Professors Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Professeurs</h6>
            </div>
            <div class="card-body">
                @if($cour->professeurs->count() > 0)
                    @foreach($cour->professeurs as $professeur)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-sm me-3">
                                <i class="bi bi-person-circle" style="font-size: 2rem; color: #ddd;"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">{{ $professeur->nom }} {{ $professeur->prenom }}</div>
                                @if($professeur->specialite)
                                    <small class="text-muted">{{ $professeur->specialite }}</small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">Aucun professeur assigné</p>
                @endif
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 mb-0 font-weight-bold text-primary">{{ $cour->inscriptions->count() }}</div>
                            <div class="small text-muted">Inscriptions</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 mb-0 font-weight-bold text-info">{{ $cour->inscriptions->where('statut', 'confirme')->count() }}</div>
                            <div class="small text-muted">Confirmées</div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="small text-muted">
                    <div><strong>Créé le :</strong> {{ $cour->created_at->format('d/m/Y à H:i') }}</div>
                    <div><strong>Dernière modification :</strong> {{ $cour->updated_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection