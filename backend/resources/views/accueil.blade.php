@extends('layouts.public')

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Danse Normandie - École de danse de salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="page-top">
@section('content')
<!-- Masthead-->
<header class="masthead">
    @php
        $slides = App\Models\Slide::active()->ordered()->get();
    @endphp
    <div id="heroSlider" class="hero-slider">
        @foreach($slides as $index => $slide)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}"
                 data-bg="{{ $slide->background_color ?: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' }}"
                 data-image="{{ $slide->media ? asset('storage/' . $slide->media->path) : '' }}">
                <div class="container px-4 px-lg-5 h-100">
                    <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center" style="max-width: 80%; margin: 0 auto;">
                        <div class="col-lg-8 align-self-end">
                            <h1 class="text-white font-weight-bold" style="font-size: 3.5rem;">{{ $slide->title }}</h1>
                            <hr class="divider" />
                        </div>
                        <div class="col-lg-8 align-self-baseline">
                            <p class="text-white mb-5">{{ $slide->description }}</p>
                            @if($slide->button_text && $slide->button_link)
                                <a class="btn btn-primary btn-xl" href="{{ $slide->button_link }}">{{ $slide->button_text }}</a>
                            @else
                                <a class="btn btn-primary btn-xl" href="#about">En Savoir Plus</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Controls -->
    <button class="slider-control slider-prev" id="slider-prev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="slider-control slider-next" id="slider-next">
        <i class="fas fa-chevron-right"></i>
    </button>

    <!-- Indicators -->
    <div class="slider-indicators">
        @foreach($slides as $index => $slide)
            <button class="slider-indicator {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></button>
        @endforeach
    </div>
</header>

<style>
.masthead {
    height: 100vh;
    position: relative;
    overflow: hidden;
}

.hero-slider {
    position: relative;
    height: 100%;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.5s ease;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-slide.active {
    opacity: 1;
}

.hero-slide::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.3);
    z-index: 1;
}

.hero-slide .container {
    position: relative;
    z-index: 2;
}

/* Controls */
.slider-control {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    color: black;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
    transition: background 0.3s;
}

.slider-control:hover {
    background: rgba(255, 255, 255, 0.4);
}

.slider-prev {
    left: 20px;
}

.slider-next {
    right: 20px;
}

/* Indicators */
.slider-indicators {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 10;
}

.slider-indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: background 0.3s;
}

.slider-indicator.active {
    background: white;
}

/* Divider for sections */
.divider {
    width: 60px;
    height: 3px;
    background-color: #000;
    margin: 1rem auto;
}

/* Hover overlay for dance cards */
.card:hover .hover-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply backgrounds to hero slides
    const slides = document.querySelectorAll('.hero-slide');
    console.log('🎨 Applying backgrounds to', slides.length, 'hero slides');

    slides.forEach((slide, index) => {
        const bgColor = slide.getAttribute('data-bg');
        const imageUrl = slide.getAttribute('data-image');

        if (bgColor) {
            slide.style.background = bgColor;
        }

        if (imageUrl) {
            slide.style.backgroundImage = `url('${imageUrl}')`;
            slide.style.backgroundSize = 'cover';
            slide.style.backgroundPosition = 'center';
            console.log('📸 Slide', index + 1, 'using image:', imageUrl);
        }
    });

    console.log('✅ Hero backgrounds initialized!');

    // Slider functionality
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    const indicators = document.querySelectorAll('.slider-indicator');

    let currentSlide = 0;
    let slideInterval;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(ind => ind.classList.remove('active'));

        currentSlide = index;
        if (currentSlide >= slides.length) currentSlide = 0;
        if (currentSlide < 0) currentSlide = slides.length - 1;

        slides[currentSlide].classList.add('active');
        if (indicators[currentSlide]) {
            indicators[currentSlide].classList.add('active');
        }
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    // Event listeners
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => showSlide(index));
    });

    // Auto slide
    function startAutoSlide() {
        slideInterval = setInterval(nextSlide, 5000);
    }

    function resetAutoSlide() {
        clearInterval(slideInterval);
        startAutoSlide();
    }

    startAutoSlide();

    // Pause on hover
    const slider = document.getElementById('heroSlider');
    if (slider) {
        slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        slider.addEventListener('mouseleave', startAutoSlide);
    }

    console.log('🎠 Slider initialized with', slides.length, 'slides');
});
</script>

<!-- Services-->
<section class="page-section" id="services">
    <div class="container px-4 px-lg-5">
        <h2 class="text-center mt-0" style="font-size: 2.5rem; font-weight: 700; font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">À Votre Service</h2>
        <hr class="divider" />
        <div class="row gx-4 gx-lg-5">
            @php
                $stats = [
                    [
                        'icon' => 'bi-people',
                        'number' => '150+',
                        'label' => 'Élèves satisfaits',
                        'description' => 'Depuis notre création'
                    ],
                    [
                        'icon' => 'bi-trophy',
                        'number' => '25',
                        'label' => 'Années d\'expérience',
                        'description' => 'Dans l\'enseignement'
                    ],
                    [
                        'icon' => 'bi-music-note-beamed',
                        'number' => '6',
                        'label' => 'Danses enseignées',
                        'description' => 'Styles variés'
                    ],
                    [
                        'icon' => 'bi-person-check',
                        'number' => '12',
                        'label' => 'Professeurs qualifiés',
                        'description' => 'Experts passionnés'
                    ],
                    [
                        'icon' => 'bi-calendar-event',
                        'number' => '50+',
                        'label' => 'Stages organisés',
                        'description' => 'Par an'
                    ],
                    [
                        'icon' => 'bi-building',
                        'number' => '8',
                        'label' => 'Salles de cours',
                        'description' => 'Dans toute la Normandie'
                    ]
                ];
            @endphp

            @foreach($stats as $stat)
            <div class="col-lg-4 col-md-6 text-center mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-2"><i class="bi {{ $stat['icon'] }} fs-1 text-primary"></i></div>
                        <h3 class="h4 mb-2">{{ $stat['number'] }} {{ $stat['label'] }}</h3>
                        <p class="card-text">{{ $stat['description'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Nos Danses -->
    <section class="page-section bg-gray-100">
    <div class="container px-4 px-lg-5">
        <h2 class="text-center mt-0" style="font-size: 2.5rem; font-weight: 700; font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Nos Danses</h2>
        <hr class="divider" />
        <div class="row gx-4 gx-lg-5">
            @php
                $dances = \App\Models\Dance::active()->orderBy('order')->get();
            @endphp

            @foreach($dances as $dance)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <a href="{{ route('dances.show', $dance->slug) }}" class="text-decoration-none">
                        <div class="card-img-container" style="position: relative; overflow: hidden; aspect-ratio: 1;">
                            <img src="{{ $dance->image_url }}" class="card-img-top" alt="{{ $dance->title }}" style="width: 100%; height: 100%; object-fit: cover;" />
                            <div class="card-title-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.7); padding: 10px;">
                                <h5 class="text-white text-center mb-0">{{ $dance->title }}</h5>
                            </div>
                            <div class="hover-overlay d-flex flex-column align-items-center justify-content-center" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); opacity: 0; transition: opacity 0.3s;">
                                <p class="text-white text-center mb-3">{{ $dance->description ?? $dance->ambiance ?? 'Découvrez cette danse passionnante' }}</p>
                                <button class="btn btn-primary">Découvrir</button>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Notre Approche -->
<section class="page-section bg-light">
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <div class="col-lg-6">
                <h2 class="text-center mt-0" style="font-size: 2.5rem; font-weight: 700; font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">Notre Approche</h2>
                <hr class="divider" />
                <p class="mb-4">
                    Notre pédagogie est adaptée à chaque élève, quel que soit son niveau ou son âge.
                    Nous privilégions l'apprentissage dans la bonne humeur, l'écoute et le respect mutuel.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Cours adaptés à votre niveau</li>
                    <li class="mb-2"><i class="bi bi-people-fill text-primary me-2"></i>Groupes de 6 à 12 élèves maximum</li>
                    <li class="mb-2"><i class="bi bi-trophy-fill text-primary me-2"></i>Préparation aux examens et compétitions</li>
                    <li class="mb-2"><i class="bi bi-dance text-primary me-2"></i>Pratique régulière et assidue</li>
                    <li class="mb-2"><i class="bi bi-theater-masks text-primary me-2"></i>Spectacles et représentations</li>
                </ul>
            </div>
            <div class="col-lg-6 text-center">
                <img src="/storage/images/danses/salsa.jpg" alt="Notre approche pédagogique" class="img-fluid rounded" style="max-width: 100%; height: auto;" />
            </div>
        </div>
    </div>
</section>

<!-- Call to action-->
<section class="page-section bg-dark text-white">
    <div class="container px-4 px-lg-5 text-center">
        <h2 class="mb-4">Prêt à commencer votre aventure dans la danse ?</h2>
        <p class="mb-4">Contactez-nous pour un cours d'essai gratuit ou inscrivez-vous à nos stages !</p>
        <a class="btn btn-light btn-xl me-3" href="/contact">Nous contacter</a>
        <a class="btn btn-outline-light btn-xl" href="/stages">Voir les stages</a>
    </div>
</section>

@endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
</body>
</html>