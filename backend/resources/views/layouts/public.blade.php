<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Danse Normandie - École de danse de salon</title>

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .btn {
            border-radius: 50rem !important;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            color: #1a1a1a;
            background: #ffffff;
            overflow-x: hidden;
        }
        
        /* Typography */
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        nav a {
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        nav a:hover {
            color: #667eea;
        }
        
        .logo {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 10px 25px -5px rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px -5px rgba(102, 126, 234, 0.35);
        }
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.4);
            color: #667eea;
            border: 2px solid #667eea;
            backdrop-filter: blur(10px);
        }
        
        .btn-outline:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        
        /* Hero Section - CSS PROPRE */
        .hero {
            position: relative;
            width: 100%;
            height: 100vh; /* Hauteur fixe pour couvrir tout l'écran */
            overflow: hidden;
            padding: 0;
            margin: 0;
        }

        /* Hero Slider */
        .hero-slider {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.8s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
        }

        .hero-content {
            width: 100%;
            padding: 0 24px;
            text-align: left;
            z-index: 2;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,144C960,149,1056,139,1152,128C1248,117,1344,107,1392,101.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
        }
        
        .hero-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 2;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 300px;
        }
        
        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: clamp(1.1rem, 2vw, 1.4rem);
            color: white !important;
            margin-bottom: 40px;
            max-width: 600px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }
        
        .btn-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        
        /* Dance Cards */
        .dance-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 40px;
            margin: 60px 0;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 24px;
        }
        
        .dance-card-large {
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dance-card-large:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }
        
        .dance-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .dance-card-large h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1a1a1a;
        }
        
        .dance-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 24px;
            font-size: 1.05rem;
        }
        
        /* Page Content */
        .page-content {
            padding-top: 120px;
            padding-bottom: 60px;
        }

        /* Sections */
        section {
            padding: 100px 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            text-align: center;
            margin-bottom: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Footer */
        footer {
            background: #1a1a1a;
            color: rgba(255, 255, 255, 0.8);
            padding: 60px 0 30px;
        }
        
        footer h3, footer h4 {
            color: white;
            margin-bottom: 20px;
        }
        
        footer a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        footer a:hover {
            color: #667eea;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }


        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            opacity: 0;
            visibility: hidden;
            transition: all 0.8s ease;
            display: flex;
            align-items: center;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
        }

        /* .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: inherit;
            z-index: -1;
        } */

        .slide-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* Indicateurs du slider */
        .slider-indicators {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 100;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .indicator.active {
            background: white;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        /* Navigation du slider */
        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .slider-nav:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) scale(1.1);
        }

        .slider-prev {
            left: 30px;
        }

        .slider-next {
            right: 30px;
        }

        /* Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal:nth-child(odd) {
            transition-delay: 0.1s;
        }

        .reveal:nth-child(even) {
            transition-delay: 0.2s;
        }

        /* Divider for sections */
        .divider {
            width: 60px;
            height: 3px;
            background-color: #000;
            margin: 0.5rem auto 2rem auto;
        }

        /* Section titles */
        .section-title {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        /* Masthead styles */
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

        /* Slide content */
        .slide-content {
            max-width: 80%;
            margin: 0 auto;
        }

        .slide-title {
            font-size: 3.5rem;
        }

        /* Card styles */
        .card-img-container {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1;
        }

        .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-title-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            padding: 10px;
        }

        .hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.8);
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* Approach image */
        .approach-image {
            max-width: 100%;
            height: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .btn-group {
                flex-direction: column;
                align-items: flex-start;
            }

            .dance-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 16px;
            }

            .slider-nav {
                width: 40px;
                height: 40px;
            }

            .slider-prev {
                left: 15px;
            }

            .slider-next {
                right: 15px;
            }

            .slider-indicators {
                bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: space-between; align-items: center; height: 80px;">
            <div>
                <a href="/" class="logo">
                    Danse Normandie
                </a>
            </div>

            <div style="display: flex; gap: 32px; align-items: center;">
                <a href="/">Accueil</a>
                <a href="/stages">Stages</a>
                <a href="/cours">Cours</a>
                <a href="/professeurs">Professeurs</a>
                <a href="/tarifs">Tarifs</a>
                <a href="/contact" class="btn btn-outline">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main style="margin-bottom: 0; padding-bottom: 0;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 24px;">
            <div class="footer-grid">
                <div>
                    <h3>Danse Normandie</h3>
                    <p>École de danse de salon en Normandie. Rock, salsa, tango et bien plus encore.</p>
                </div>
                
                <div>
                    <h4>Navigation</h4>
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 16px;">
                        <a href="/stages">Stages</a>
                        <a href="/cours">Cours</a>
                        <a href="/professeurs">Professeurs</a>
                        <a href="/tarifs">Tarifs</a>
                    </div>
                </div>
                
                <div>
                    <h4>Danses</h4>
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 16px;">
                        <a href="#">Rock</a>
                        <a href="#">Salsa</a>
                        <a href="#">Tango</a>
                        <a href="#">Valse</a>
                    </div>
                </div>
                
                <div>
                    <h4>Contact</h4>
                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 16px;">
                        <a href="/contact">Nous contacter</a>
                        <a href="/faq">FAQ</a>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 30px; text-align: center;">
                <p>&copy; 2026 Danse Normandie. Tous droits réservés.</p>
                <p style="margin-top: 10px; font-size: 0.85rem; opacity: 0.7;">
                    <a href="/admin/dashboard" style="color: rgba(255, 255, 255, 0.6); text-decoration: none;">Administration</a>
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts

    <!-- Scroll Reveal Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');

            function revealOnScroll() {
                reveals.forEach(reveal => {
                    const elementTop = reveal.getBoundingClientRect().top;
                    const elementVisible = 150;

                    if (elementTop < window.innerHeight - elementVisible) {
                        reveal.classList.add('revealed');
                    }
                });
            }

            // Initial check
            revealOnScroll();

            // Check on scroll
            window.addEventListener('scroll', revealOnScroll);
        });
    </script>

    <!-- Hero Slider JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            console.log('Found slides:', slides.length, slides);
            if (slides.length === 0) return; // No slides, skip slider initialization

            const indicators = document.querySelectorAll('.indicator');
            const prevBtn = document.querySelector('.slider-prev');
            const nextBtn = document.querySelector('.slider-next');

            let currentSlide = 0;
            let slideInterval;

            function showSlide(index) {
                // Masquer tous les slides
                slides.forEach(slide => {
                    slide.classList.remove('active');
                });
                indicators.forEach(indicator => {
                    indicator.classList.remove('active');
                });

                // Afficher le slide actuel
                slides[index].classList.add('active');
                indicators[index].classList.add('active');

                // Appliquer le style de fond dynamique
                const currentSlideEl = slides[index];
                const bgColor = currentSlideEl.getAttribute('data-bg');
                const bgImage = currentSlideEl.getAttribute('data-image');

                if (bgColor && bgImage) {
                    currentSlideEl.style.background = bgColor + ", url('" + bgImage + "')";
                    currentSlideEl.style.backgroundSize = 'cover';
                    currentSlideEl.style.backgroundPosition = 'center';
                }

                currentSlide = index;
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % slides.length;
                showSlide(currentSlide);
            }

            function prevSlide() {
                currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(currentSlide);
            }

            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000); // Changement toutes les 5 secondes
            }

            function stopAutoSlide() {
                clearInterval(slideInterval);
            }

            // Événements des boutons - AUTO-SLIDE DÉSACTIVÉ
            if (nextBtn) {
                nextBtn.addEventListener('click', function() {
                    nextSlide();
                    // stopAutoSlide();
                    // startAutoSlide(); // Redémarrer l'auto-slide - DÉSACTIVÉ
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function() {
                    prevSlide();
                    // stopAutoSlide();
                    // startAutoSlide(); // Redémarrer l'auto-slide - DÉSACTIVÉ
                });
            }

            // Événements des indicateurs - AUTO-SLIDE DÉSACTIVÉ
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', function() {
                    showSlide(index);
                    // stopAutoSlide();
                    // startAutoSlide(); // Redémarrer l'auto-slide - DÉSACTIVÉ
                });
            });

            // Pause au survol - AUTO-SLIDE DÉSACTIVÉ
            // const heroSection = document.querySelector('.hero');
            // if (heroSection) {
            //     heroSection.addEventListener('mouseenter', stopAutoSlide);
            //     heroSection.addEventListener('mouseleave', startAutoSlide);
            // }

            // Démarrer l'auto-slide - DÉSACTIVÉ COMPLET
            // startAutoSlide();
        });
    </script>
</body>
</html>