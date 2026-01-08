@extends('layouts.public')

@section('content')
<div class="container">
    <div class="text-center mb-12">
        <h1 class="section-title">Rock Français</h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
            Le rock français est une danse joyeuse et énergique qui a marqué les bals des années 60-70. 
            Facile à apprendre et parfait pour débuter, il crée une ambiance festive instantanée.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <div class="card">
            <img src="/images/danses/rock.jpg" alt="Rock français" style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px;">
            <div class="card-body">
                <h3 class="card-title">Origines</h3>
                <p class="card-text">
                    Né en France dans les années 1950, le rock français s'est rapidement popularisé 
                    avec des artistes comme Johnny Hallyday. C'est une adaptation américaine 
                    du rock and roll traditionnel avec des rythmes plus dansants et une énergie 
                    communicative.
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Caractéristiques</h3>
                <p class="card-text">
                    • <strong>Tempo</strong> : 4/4 (temps fort)<br>
                    • <strong>Style</strong> : Énergique et convivial<br>
                    • <strong>Niveau</strong> : Accessible aux débutants<br>
                    • <strong>Ambiance</strong> : Festive et sociale
                </p>
            </div>
        </div>
    </div>

    <div class="card mb-12">
        <div class="card-body">
            <h3 class="card-title">Programme d'apprentissage</h3>
            <p class="card-text">
                <strong>Niveau Débutant (6 séances)</strong><br>
                • Base des pas fondamentaux (pas de base, pas chassés)<br>
                • Rythme et musicalité<br>
                • Leaders et suivants simples<br>
                <br>
                <strong>Niveau Intermédiaire (6 séances)</strong><br>
                • Figures techniques (tours, figures de base)<br>
                • Improvisation guidée<br>
                • Variations et chorégraphies
                <br>
                <strong>Niveau Avancé (6 séances)</strong><br>
                • Figures complexes et variations<br>
                • Improvisation et création<br>
                • Style personnel et expression
            </p>
        </div>
    </div>

    <div class="text-center mb-12">
        <a href="/stages" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 32px;">
            Voir les stages de rock
        </a>
        <a href="/" class="btn btn-outline" style="font-size: 1.1rem; padding: 12px 32px; margin-left: 12px;">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection