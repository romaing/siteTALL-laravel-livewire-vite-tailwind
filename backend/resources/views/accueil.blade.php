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
            <div class="hero-slide active slide-salsa" style="background: linear-gradient(135deg, rgba(250, 126, 30, 0.8), rgba(253, 160, 133, 0.7)), url('/images/danses/salsa.jpg'); background-size: cover; background-position: center;">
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
            <div class="hero-slide slide-rock" style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8)), url('/images/danses/rock.jpg'); background-size: cover; background-position: center;">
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
            <div class="hero-slide slide-tango" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.7)), url('/images/danses/tango.jpg'); background-size: cover; background-position: center;">
                <div class="hero-content">
                    <h1>{{ $slide->title }}</h1>
                    <p>{{ $slide->description }}</p>
                    <div class="btn-group">
                        <a href="{{ $slide->button_link }}" class="btn btn-outline">
                            {{ $slide->button_text }}
                        </a>
                        <a href="/contact" class="btn btn-outline">
                            S'inscrire
                        </a>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
        @else
            <!-- Slides par défaut si aucun slide en BDD -->
            <div class="hero-slide active" style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8)), url('/images/danses/rock.jpg'); background-size: cover; background-position: center;">
                <div class="hero-content">
                    <h1>Maîtrisez le Rock Français</h1>
                    <p>Découvrez la joie du rock français, danse énergique et conviviale parfaite pour débutants et confirmés. Laissez-vous emporter par le rythme endiablé !</p>
                    <div class="btn-group">
                        <a href="/cours" class="btn btn-primary">Voir nos cours</a>
                        <a href="/stages" class="btn btn-outline">Nos stages</a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Indicateurs du slider -->
    <div class="slider-indicators">
        <span class="indicator active" data-slide="0"></span>
        <span class="indicator" data-slide="1"></span>
        <span class="indicator" data-slide="2"></span>
    </div>

    <!-- Navigation du slider -->
    <button class="slider-nav slider-prev" aria-label="Slide précédent">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="15,18 9,12 15,6"></polyline>
        </svg>
    </button>
    <button class="slider-nav slider-next" aria-label="Slide suivant">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9,18 15,12 9,6"></polyline>
        </svg>
    </button>
</section>

<!-- Prochains Stages -->
    <section style="background: #f8f9fa;" class="reveal">
        <div class="container">
            <h2 class="section-title">Prochains Stages</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 32px;">
            <div class="card" style="padding: 40px; text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 24px;">🗓️</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                    Bientôt disponibles
                </h3>
                <p style="color: #666; margin-bottom: 24px;">
                    Nos prochains stages sont en préparation. Contactez-nous pour être informé des nouvelles dates.
                </p>
                <a href="/contact" class="btn btn-outline">
                    S'informer
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Nos Danses -->
    <section style="background: #f8f9fa;" class="reveal">
        <div class="container">
            <h2 class="section-title">Nos Danses</h2>
            <p style="font-size: 1.2rem; color: #666; line-height: 1.6; margin-bottom: 40px;">
                Découvrez l'univers fascinant des danses de salon. Chaque style a sa propre histoire,
                sa musique et ses mouvements caractéristiques. Du rock dynamique au tango passionné,
                trouvez la danse qui vous correspond et laissez-vous emporter par la musique.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px; margin-top: 60px;">
            <!-- Rock -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/rock.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(255, 107, 107, 0.7), rgba(255, 142, 142, 0.7));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #ff6b6b; font-size: 0.9rem; border: 2px solid rgba(255, 255, 255, 0.3);">
                        Populaire
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Rock Français
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        Le rock français est une danse joyeuse et énergique qui a marqué les années 60-70.
                        Facile à apprendre, parfait pour les débutants, il se danse sur des musiques entraînantes
                        et crée une ambiance festive instantanée.
                    </p>
                    <a href="/danses/rock" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir le rock
                    </a>
                </div>
            </div>

            <!-- Salsa -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/salsa.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(250, 126, 30, 0.8), rgba(253, 160, 133, 0.6));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #fa7e1e; font-size: 0.9rem;">
                        Passionnant
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Salsa Latine
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        Originaire de Cuba, la salsa est une danse latine sensuelle et rythmée.
                        Mouvements de hanches appuyés, figures complexes et musicalité font de la salsa
                        une expérience complète et exaltante.
                    </p>
                    <a href="/danses/salsa" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir la salsa
                    </a>
                </div>


            </div>



            <!-- Tango -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/tango.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(48, 207, 208, 0.8), rgba(51, 8, 103, 0.6));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #30cfd0; font-size: 0.9rem; border: 2px solid rgba(255, 255, 255, 0.3);">
                        Intense
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Tango Argentin
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        Le tango argentin est une danse passionnée et expressive.
                        Connexion profonde entre partenaires, improvisation et émotion caractérisent
                        cette danse élégante qui raconte une histoire à chaque pas.
                    </p>
                    <a href="/danses/tango" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir le tango
                    </a>
                </div>
            </div>

            <!-- Valse -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/valse.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(168, 237, 234, 0.8), rgba(254, 214, 227, 0.6));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #a8edea; font-size: 0.9rem; border: 2px solid rgba(255, 255, 255, 0.3);">
                        Élégant
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Valse Viennoise
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        La valse viennoise est la reine des bals de soirée.
                        Mouvements fluides, élégance et rotation continue créent une sensation
                        de légèreté et de romance sur des airs classiques ou modernes.
                    </p>
                    <a href="/danses/valse" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir la valse
                    </a>
                </div>
            </div>

            <!-- Cha-cha-cha -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/chachacha.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(255, 236, 210, 0.8), rgba(252, 198, 159, 0.6));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #ffecd2; font-size: 0.9rem;">
                        Rythmé
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Cha-cha-cha
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        Le cha-cha-cha est une danse cubaine joyeuse et rythmée.
                        Caractérisé par son rythme syncopé et ses jeux de pieds rapides,
                        il est parfait pour les fêtes et les soirées animées.
                    </p>
                    <a href="/danses/chachacha" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir le cha-cha-cha
                    </a>
                </div>
            </div>

            <!-- Rumba -->
            <div class="card reveal" style="overflow: hidden; border-radius: 20px;">
                <div style="height: 250px; background: url('/images/danses/rumba.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; position: relative;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(255, 154, 158, 0.7), rgba(254, 239, 239, 0.6));"></div>
                    <div style="position: absolute; top: 20px; left: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 8px 16px; border-radius: 20px; font-weight: 600; color: #ff9a9e; font-size: 0.9rem; border: 2px solid rgba(255, 255, 255, 0.3);">
                        Romantique
                    </div>
                </div>
                <div style="padding: 40px;">
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #1a1a1a;">
                        Rumba
                    </h3>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 24px; font-size: 1.05rem;">
                        La rumba est une danse latine sensuelle et passionnée.
                        Mouvements fluides des hanches, connexion corporelle et élégance
                        font de la rumba une expérience à la fois technique et artistique.
                    </p>
                    <a href="/danses/rumba" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        Découvrir la rumba
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notre Approche -->
    <section style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);" class="reveal">
        <div class="container">
            <h2 class="section-title">Notre Approche</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-top: 60px;">
            <div class="card" style="padding: 40px;">
                <div style="font-size: 3rem; margin-bottom: 20px; color: #667eea;">🎯</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px;">Pédagogie adaptée</h3>
                <p style="color: #666; line-height: 1.6;">
                    Des cours adaptés à chaque niveau, du débutant confirmé à l'expérimenté.
                    Notre méthode progressive garantit des résultats rapides.
                </p>
            </div>

            <div class="card" style="padding: 40px;">
                <div style="font-size: 3rem; margin-bottom: 20px; color: #764ba2;">👥</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px;">Ambiance conviviale</h3>
                <p style="color: #666; line-height: 1.6;">
                    Une atmosphère chaleureuse et bienveillante où chacun peut s'épanouir
                    et progresser à son rythme dans la bonne humeur.
                </p>
            </div>

            <div class="card" style="padding: 40px;">
                <div style="font-size: 3rem; margin-bottom: 20px; color: #667eea;">📍</div>
                <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px;">En Normandie</h3>
                <p style="color: #666; line-height: 1.6;">
                    Des stages et cours dans toute la Normandie pour vous permettre
                    d'apprendre la danse près de chez vous.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Appel à l'action -->
    <section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center;" class="reveal">
    <div class="container">
        <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 24px;">
            Envie de danser ?
        </h2>
        <p style="font-size: 1.3rem; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; opacity: 0.9;">
            Rejoignez notre école de danse et découvrez le plaisir de danser en couple.
            Contactez-nous dès maintenant pour plus d'informations.
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="/contact" class="btn" style="background: white; color: #667eea;">
                Nous contacter
            </a>
            <a href="/stages" class="btn btn-outline" style="border-color: white; color: white;">
                Voir les stages
            </a>
        </div>
    </div>
</section>
@endsection
