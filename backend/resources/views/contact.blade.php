@extends('layouts.public')

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="section-title">Contactez-nous</h1>
            <hr class="divider" />
            <p class="text-xl text-gray-600">
                Une question ? Besoin d'informations ? N'hésitez pas à nous contacter.
            </p>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-8 reveal">
            @livewire('contact-form')
        </div>

        <div class="mt-12 text-center reveal">
            <h2 class="text-2xl font-bold mb-6">Autres moyens de nous contacter</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center reveal">
                    <div class="mb-2"><i class="bi bi-envelope fs-2 text-primary"></i></div>
                    <h3 class="font-semibold mb-1">Email</h3>
                    <p class="text-gray-600">contact@danse-normandie.fr</p>
                </div>
                <div class="text-center reveal">
                    <div class="mb-2"><i class="bi bi-telephone fs-2 text-primary"></i></div>
                    <h3 class="font-semibold mb-1">Téléphone</h3>
                    <p class="text-gray-600">06 12 34 56 78</p>
                </div>
                <div class="text-center reveal">
                    <div class="mb-2"><i class="bi bi-geo-alt fs-2 text-primary"></i></div>
                    <h3 class="font-semibold mb-1">Adresse</h3>
                    <p class="text-gray-600">Rouen, Normandie</p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection