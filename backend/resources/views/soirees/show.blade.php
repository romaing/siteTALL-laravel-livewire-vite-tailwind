@extends('layouts.public')

@section('content')
<div class="page-content">
    <!-- Soirée Header -->
    <section class="page-section bg-light" id="soiree-header">
        <div class="container px-4 px-lg-5">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">{{ $soiree->titre }}</h2>
                <h3 class="section-subheading text-muted">
                    {{ $soiree->date->format('l d F Y') }} • {{ $soiree->heure_debut->format('H:i') }} - {{ $soiree->heure_fin->format('H:i') }}
                </h3>
            </div>
        </div>
    </section>

    <!-- Soirée Image -->
    @if($soiree->photo_url)
    <section class="page-section" id="soiree-image">
        <div class="container px-4 px-lg-5">
            <div class="row">
                <div class="col-lg-12">
                    <img src="{{ asset('storage/' . $soiree->photo_url) }}" alt="{{ $soiree->titre }}" class="img-fluid rounded" />
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Soirée Content -->
    <section class="page-section" id="soiree-content">
        <div class="container px-4 px-lg-5">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Description -->
                    <div class="mb-5">
                        <h3 class="section-heading">Description</h3>
                        <p class="text-muted">{{ $soiree->description }}</p>
                    </div>

                    <!-- Programme -->
                    @if($soiree->programme)
                    <div class="mb-5">
                        <h3 class="section-heading">Programme de la soirée</h3>
                        <div class="text-muted">
                            {!! nl2br(e($soiree->programme)) !!}
                        </div>
                    </div>
                    @endif

                    <!-- Professeurs -->
                    @if($soiree->professeurs->count() > 0)
                    <div class="mb-5">
                        <h3 class="section-heading">Professeurs présents</h3>
                        <div class="row">
                            @foreach($soiree->professeurs as $professeur)
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            @if($professeur->photo_url)
                                            <img src="{{ asset('storage/' . $professeur->photo_url) }}" alt="{{ $professeur->nom }}" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <h5 class="card-title mb-1">{{ $professeur->prenom }} {{ $professeur->nom }}</h5>
                                                @if($professeur->specialites)
                                                <p class="card-text small text-muted">{{ implode(', ', $professeur->specialites) }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Covoiturage -->
                    @if($soiree->covoiturage_organise)
                    <div class="mb-5">
                        <h3 class="section-heading">Covoiturage organisé</h3>
                        <div class="card border-info">
                            <div class="card-body">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="fas fa-car fa-2x text-info"></i>
                                    </div>
                                    <div>
                                        <h5 class="card-title">Service de covoiturage disponible</h5>
                                        @if($soiree->infos_covoiturage)
                                        <p class="card-text">{{ $soiree->infos_covoiturage }}</p>
                                        @else
                                        <p class="card-text">Contactez-nous pour organiser votre trajet vers la soirée.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <!-- Tarif -->
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <h4>Tarif</h4>
                            @if($soiree->prix)
                            <div class="display-4 text-primary mb-3">
                                {{ number_format($soiree->prix, 2, ',', ' ') }}€
                            </div>
                            <p class="text-muted">Entrée tout compris</p>
                            @else
                            <div class="display-4 text-success mb-3">
                                Gratuit
                            </div>
                            <p class="text-muted">Venez nombreux !</p>
                            @endif
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4>Informations</h4>
                            <div class="mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <strong>{{ $soiree->lieu }}</strong>
                            </div>
                            @if($soiree->theme)
                            <div class="mb-3">
                                <i class="fas fa-palette me-2"></i>
                                <strong>Thème :</strong> {{ $soiree->theme }}
                            </div>
                            @endif
                            @if($soiree->dj_invite)
                            <div class="mb-3">
                                <i class="fas fa-headphones me-2"></i>
                                <strong>DJ :</strong> {{ $soiree->dj_invite }}
                            </div>
                            @endif
                            @if($soiree->types_danse)
                            <div class="mb-3">
                                <i class="fas fa-music me-2"></i>
                                <strong>Danses :</strong> {{ implode(', ', $soiree->types_danse) }}
                            </div>
                            @endif
                            @if($soiree->capacite)
                            <div class="mb-3">
                                <i class="fas fa-users me-2"></i>
                                <strong>Capacité :</strong> {{ $soiree->capacite }} personnes
                            </div>
                            @endif
                            @if($soiree->places_disponibles !== null)
                            <div class="mb-3">
                                <i class="fas fa-ticket-alt me-2"></i>
                                <strong>Places disponibles :</strong>
                                <span class="badge @if($soiree->places_disponibles <= 10) bg-warning @else bg-success @endif">
                                    {{ $soiree->places_disponibles }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Réservation -->
                    <div class="card">
                        <div class="card-body text-center">
                            @if($soiree->statut === 'ouvert' && ($soiree->places_disponibles === null || $soiree->places_disponibles > 0))
                            <a href="#" class="btn btn-primary btn-lg">
                                <i class="fas fa-ticket-alt me-2"></i>
                                Réserver ma place
                            </a>
                            @elseif($soiree->statut === 'complet')
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle me-2"></i>
                                Soirée complète
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-clock me-2"></i>
                                Réservations bientôt ouvertes
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection