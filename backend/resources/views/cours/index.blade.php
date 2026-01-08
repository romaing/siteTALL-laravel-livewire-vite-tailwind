@extends('layouts.public')

@section('content')
<div class="page-content">
<div class="container mx-auto px-4 py-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold mb-4">Nos Cours Réguliers</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Rejoignez nos cours hebdomadaires pour apprendre et progresser à votre rythme dans une ambiance conviviale.
        </p>
    </div>

    <livewire:cours-list />
</div>
</div>
@endsection