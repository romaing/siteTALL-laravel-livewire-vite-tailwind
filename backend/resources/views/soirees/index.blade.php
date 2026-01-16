@extends('layouts.public')

@section('content')
<div class="page-content">
    <!-- Soirées Section -->
    <section class="page-section bg-light" id="soirees">
        <div class="container px-4 px-lg-5">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Nos Soirées</h2>
                <h3 class="section-subheading text-muted">Rejoignez-nous pour des soirées dansantes exceptionnelles</h3>
            </div>

            @if($soirees->count() > 0)
                <div class="row">
                    @foreach($soirees as $soiree)
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">
                            <a class="portfolio-link" href="{{ route('soirees.show', $soiree) }}">
                                <div class="portfolio-hover">
                                    <div class="portfolio-hover-content">
                                        <i class="fas fa-plus fa-3x"></i>
                                    </div>
                                </div>
                                @if($soiree->photo_url)
                                    <img class="img-fluid" src="{{ asset('storage/' . $soiree->photo_url) }}" alt="{{ $soiree->titre }}" />
                                @else
                                    <div class="img-fluid d-flex align-items-center justify-content-center" style="height: 300px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                        <i class="fas fa-music text-white text-4xl"></i>
                                    </div>
                                @endif
                            </a>
                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading">{{ $soiree->titre }}</div>
                                <div class="portfolio-caption-subheading text-muted">
                                    {{ $soiree->date->format('d/m/Y') }} • {{ $soiree->heure_debut->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="text-6xl mb-4">🎵</div>
                    <h3 class="h4 mb-3">Aucune soirée prévue</h3>
                    <p class="text-muted mb-4">Revenez bientôt pour découvrir nos prochaines soirées !</p>
                    <a href="/contact" class="btn btn-primary btn-xl">
                        Être informé
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Atmosphere Section -->
    <section class="page-section" id="atmosphere">
        <div class="container px-4 px-lg-5">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-heading text-uppercase">L'ambiance de nos soirées</h2>
                    <h3 class="section-subheading text-muted">Des moments inoubliables</h3>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-glass-cheers fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Soirées thématiques</h4>
                    <p class="text-muted">Chaque soirée a son thème et son identité propre.</p>
                </div>
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-headphones fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Musique variée</h4>
                    <p class="text-muted">Des DJ talentueux pour des playlists adaptées.</p>
                </div>
                <div class="col-md-4">
                    <span class="fa-stack fa-4x">
                        <i class="fas fa-circle fa-stack-2x text-primary"></i>
                        <i class="fas fa-heart fa-stack-1x fa-inverse"></i>
                    </span>
                    <h4 class="my-3">Partage et convivialité</h4>
                    <p class="text-muted">Des rencontres authentiques dans une ambiance chaleureuse.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection