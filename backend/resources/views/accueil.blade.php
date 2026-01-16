@extends('layouts.public')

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