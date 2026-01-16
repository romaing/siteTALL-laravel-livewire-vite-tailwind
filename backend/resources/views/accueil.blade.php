@extends('layouts.public')

@section('content')
<!-- Hero Section avec Slider -->
<section class="hero">
    <div class="hero-slider">
        @php
            $slides = App\Models\Slide::active()->ordered()->get();
        @endphp



        @if(count($slides) > 0)
        @foreach($slides as $index => $slide)
            @if($index === 0)
            <!-- SALSA - Premier slide -->
            <div class="hero-slide active slide-salsa" style="background: linear-gradient(135deg, rgba(250, 126, 30, 0.8), rgba(253, 160, 133, 0.7)), url('/storage/images/danses/salsa.jpg'); background-size: cover; background-position: center;">
                <div class="hero-content">
                    <h1>{{ $slide->title }}</h1>
                    <p>{{ $slide->description }}</p>
                    <div class="btn-group">
                        <a href="{{ $slide->button_link }}" class="btn btn-outline">
                            {{ $slide->button_text }}
                        </a>
                        <a href="/stages" class="btn btn-outline">
                            Nos stages
                        </a>
                    </div>
                </div>
            </div>
            @elseif($index === 1)
            <!-- ROCK - Deuxième slide -->
            <div class="hero-slide slide-rock" style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8)), url('/storage/images/danses/rock.jpg'); background-size: cover; background-position: center;">
                <div class="hero-content">
                    <h1>{{ $slide->title }}</h1>
                    <p>{{ $slide->description }}</p>
                    <div class="btn-group">
                        <a href="{{ $slide->button_link }}" class="btn btn-outline">
                            {{ $slide->button_text }}
                        </a>
                        <a href="/professeurs" class="btn btn-outline">
                            Nos professeurs
                        </a>
                    </div>
                </div>
            </div>
            @elseif($index === 2)
            <!-- TANGO - Troisième slide -->
            <div class="hero-slide slide-tango" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.7)), url('/storage/images/danses/tango.jpg'); background-size: cover; background-position: center;">
                <div class="hero-content">
                    <h1>{{ $slide->title }}</h1>
                    <p>{{ $slide->description }}</p>
                    <div class="btn-group">
                        <a href="{{ $slide->button_link }}" class="btn btn-outline">
                            {{ $slide->button_text }}
                        </a>
                        <a href="/cours" class="btn btn-outline">
                            Nos cours
                        </a>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
        @else
        <!-- Slides par défaut si pas de slides en BDD -->
        <!-- SALSA - Premier slide -->
        <div class="hero-slide active slide-salsa" style="background: linear-gradient(135deg, rgba(250, 126, 30, 0.8), rgba(253, 160, 133, 0.7)), url('/storage/images/danses/salsa.jpg'); background-size: cover; background-position: center;">
            <div class="hero-content">
                <h1>Dansez la Salsa</h1>
                <p>Plongez dans l'univers passionné de la salsa portoricaine. Mouvements sensuels et rythmes latins vous attendent pour une expérience inoubliable.</p>
                <div class="btn-group">
                    <a href="/stages" class="btn btn-outline">
                        Nos stages
                    </a>
                    <a href="/professeurs" class="btn btn-outline">
                        Nos professeurs
                    </a>
                </div>
            </div>
        </div>
        <!-- ROCK - Deuxième slide -->
        <div class="hero-slide slide-rock" style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8)), url('/storage/images/danses/rock.jpg'); background-size: cover; background-position: center;">
            <div class="hero-content">
                <h1>Rock Français</h1>
                <p>Découvrez le rock acrobatique français, une danse dynamique et technique qui allie élégance et puissance.</p>
                <div class="btn-group">
                    <a href="/cours" class="btn btn-outline">
                        Nos cours
                    </a>
                    <a href="/stages" class="btn btn-outline">
                        Nos stages
                    </a>
                </div>
            </div>
        </div>
        <!-- TANGO - Troisième slide -->
        <div class="hero-slide slide-tango" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.7)), url('/storage/images/danses/tango.jpg'); background-size: cover; background-position: center;">
            <div class="hero-content">
                <h1>Tango Argentin</h1>
                <p>Laissez-vous emporter par la passion du tango argentin, danse sensuelle et élégante née dans les rues de Buenos Aires.</p>
                <div class="btn-group">
                    <a href="/stages" class="btn btn-outline">
                        Nos stages
                    </a>
                    <a href="/contact" class="btn btn-outline">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Contrôles du slider -->
    <div class="slider-controls">
        <button class="slider-prev">&larr;</button>
        <div class="slider-dots"></div>
        <button class="slider-next">&rarr;</button>
    </div>
</section>

<!-- Statistiques -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            @php
                $stats = [
                    [
                        'icon' => '👥',
                        'number' => '150+',
                        'label' => 'Élèves satisfaits',
                        'description' => 'Depuis notre création'
                    ],
                    [
                        'icon' => '🏆',
                        'number' => '25',
                        'label' => 'Années d\'expérience',
                        'description' => 'Dans l\'enseignement'
                    ],
                    [
                        'icon' => '💃',
                        'number' => '6',
                        'label' => 'Danses enseignées',
                        'description' => 'Styles variés'
                    ],
                    [
                        'icon' => '🎓',
                        'number' => '12',
                        'label' => 'Professeurs qualifiés',
                        'description' => 'Experts passionnés'
                    ],
                    [
                        'icon' => '📅',
                        'number' => '50+',
                        'label' => 'Stages organisés',
                        'description' => 'Par an'
                    ],
                    [
                        'icon' => '🏫',
                        'number' => '8',
                        'label' => 'Salles de cours',
                        'description' => 'Dans toute la Normandie'
                    ]
                ];
            @endphp

            @foreach($stats as $stat)
            <div class="stat-card">
                <div class="stat-icon">{{ $stat['icon'] }}</div>
                <div class="stat-number">{{ $stat['number'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="stat-description">{{ $stat['description'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Nos Danses -->
<section class="dances-section">
    <div class="container">
        <h2 class="section-title">Nos Danses</h2>
        <p class="section-subtitle">
            Découvrez l'univers fascinant des danses de salon. Chaque style a sa propre histoire,
            sa musique et ses mouvements caractéristiques. Du rock dynamique au tango passionné,
            trouvez la danse qui vous correspond et laissez-vous emporter par la musique.
        </p>

        <div class="dances-grid">
            @php
                $dances = \App\Models\Dance::active()->orderBy('order')->get();
            @endphp

            @foreach($dances as $dance)
            <div class="dance-card">
                <a href="{{ route('dances.show', $dance->slug) }}">
                    <div class="dance-image">
                        <img src="{{ $dance->image_url }}" alt="{{ $dance->title }}" />
                        <div class="dance-overlay">
                            <span class="dance-link">Découvrir</span>
                        </div>
                    </div>
                    <div class="dance-content">
                        <h3>{{ $dance->title }}</h3>
                        <p>{{ $dance->ambiance ?? 'Découvrez cette danse passionnante' }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Notre Approche -->
<section class="approach-section">
    <div class="container">
        <div class="approach-content">
            <div class="approach-text">
                <h2>Notre Approche</h2>
                <p>
                    Notre pédagogie est adaptée à chaque élève, quel que soit son niveau ou son âge.
                    Nous privilégions l'apprentissage dans la bonne humeur, l'écoute et le respect mutuel.
                </p>
                <ul>
                    <li>🎯 Cours adaptés à votre niveau</li>
                    <li>👥 Groupes de 6 à 12 élèves maximum</li>
                    <li>🏆 Préparation aux examens et compétitions</li>
                    <li>💃 Pratique régulière et assidue</li>
                    <li>🎭 Spectacles et représentations</li>
                </ul>
            </div>
            <div class="approach-image">
                <img src="/storage/images/danses/salsa.jpg" alt="Notre approche pédagogique" />
            </div>
        </div>
    </div>
</section>

<!-- Appel à l'action -->
<section class="cta-section">
    <div class="container">
        <h2>Prêt à commencer votre aventure dans la danse ?</h2>
        <p>Contactez-nous pour un cours d'essai gratuit ou inscrivez-vous à nos stages !</p>
        <div class="cta-buttons">
            <a href="/contact" class="btn btn-primary">Nous contacter</a>
            <a href="/stages" class="btn btn-secondary">Voir les stages</a>
        </div>
    </div>
</section>

@endsection