@extends('layouts.public')

@section('content')
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Questions Fréquentes</h1>
            <p class="text-xl text-gray-600">
                Retrouvez les réponses aux questions les plus courantes.
            </p>
        </div>
        
        <div class="space-y-6">
            @php
                $faqs = \App\Models\Faq::active()->get();
            @endphp

            @forelse($faqs as $faq)
            <div class="bg-white rounded-lg shadow-md p-6 reveal">
                <h3 class="text-xl font-semibold mb-3">
                    {{ $faq->icon ?? '❓' }} {{ $faq->question }}
                </h3>
                <div class="text-gray-600 prose max-w-none">
                    {!! nl2br(e($faq->answer)) !!}
                </div>
            </div>
            @empty
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="text-4xl mb-4">❓</div>
                <h3 class="text-xl font-semibold mb-3">Aucune question disponible</h3>
                <p class="text-gray-600">Les questions fréquemment posées seront bientôt disponibles.</p>
            </div>
            @endforelse
        </div>
        
        <div class="mt-12 text-center bg-purple-100 rounded-lg p-8">
            <h2 class="text-2xl font-bold mb-4">Vous ne trouvez pas votre réponse ?</h2>
            <p class="text-gray-600 mb-6">
                Notre équipe est à votre disposition pour répondre à toutes vos questions.
            </p>
            <a href="/contact" class="btn btn-primary">
                Nous contacter
            </a>
        </div>
    </div>
</div>
</div>
@endsection