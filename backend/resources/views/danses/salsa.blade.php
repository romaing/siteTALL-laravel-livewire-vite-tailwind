@extends('layouts.public')

@section('content')
<div class="container">
    <div class="text-center mb-12">
        <h1 class="section-title">Salsa Latine</h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
            Originaire de Cuba, la salsa est une danse latine passionnée qui a conquis le monde entier. 
            Rythmée et sensuelle, elle combine des influences africaines et européennes 
            pour créer une expérience dansante et communicative.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <div class="card">
            <img src="https://unsplash.com/fr/photos/salsa-latine-couple/?q=salsa+cubain&w=800&q=80&auto=format&fit=crop&sat=50)" alt="Salsa latine" style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px;">
            <div class="card-body">
                <h3 class="card-title">Histoire</h3>
                <p class="text-gray-600">
                    Née dans les années 1920 à Cuba, la salsa est née de l'influence de 
                    rythmes cubains comme la rumba, mais avec un rythme plus rapide 
                    et des influences du jazz américain. Son nom vient du mot espagnol 
                    « sauce », qui signifie « sauce » ou « saveur ».
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Styles de Salsa</h3>
                <p class="text-gray-600">
                    <strong>Salsa Cubaine</strong> : Style traditionnel de La Havane<br>
                    <strong>Salsa Portoricaine</strong> : Style influencé par les États-Unis<br>
                    <strong>Salsa Romantique</strong> : Style plus lent et romantique<br>
                    <strong>Salsa LA Style</strong> : Style très rapide avec syncopes
                </p>
            </div>
        </div>
    </div>

    <div class="card mb-12">
        <div class="card-body">
            <h3 class="card-title">Caractéristiques techniques</h3>
            <p class="text-gray-600">
                • <strong>Tempo</strong> : 4/4 temps<br>
                • <strong>Style</strong> : Passionné et sensuel<br>
                <strong>Éléments clés</strong> : Coup de hanche (break step)<br>
                • <strong>Rythme</strong> : 1-3, 2-3, 4-4
            </p>
        </div>
    </div>

    <div class="text-center mb-12">
        <a href="/stages" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 32px;">
            Voir nos stages de salsa
        </a>
        <a href="/" class="btn btn-outline" style="font-size: 1.1rem; padding: 12px 32px; margin-left: 12px;">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection