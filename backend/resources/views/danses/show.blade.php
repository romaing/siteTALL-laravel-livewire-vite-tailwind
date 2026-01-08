@extends('layouts.public')

@section('content')
<div class="page-content">
<div class="container">
    <div class="text-center mb-12">
        <h1 class="section-title">{{ $dance->title }}</h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
            {{ $dance->description }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <div class="card">
            <img src="/images/danses/{{ $dance->image }}" alt="{{ $dance->title }}" style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px;">
            <div class="card-body">
                <h3 class="card-title">Histoire</h3>
                <p class="card-text">
                    @if($dance->history)
                        {{ $dance->history }}
                    @else
                        Découvrez cette magnifique danse avec nos professeurs expérimentés.
                    @endif
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Caractéristiques</h3>
                <p class="card-text">
                    @if($dance->tempo)
                        • <strong>Tempo</strong> : {{ $dance->tempo }}<br>
                    @endif
                    @if($dance->style)
                        • <strong>Style</strong> : {{ $dance->style }}<br>
                    @endif
                    @if($dance->level)
                        • <strong>Niveau</strong> : {{ $dance->level }}<br>
                    @endif
                    @if($dance->ambiance)
                        • <strong>Ambiance</strong> : {{ $dance->ambiance }}
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if($dance->program && count($dance->program) > 0)
    <div class="card mb-12">
        <div class="card-body">
            <h3 class="card-title">Programme d'apprentissage</h3>
            <div class="card-text">
                @foreach($dance->program as $level => $content)
                    <p>
                        <strong>{{ $level }}</strong><br>
                        @foreach(explode("\n", $content) as $line)
                            {{ $line }}<br>
                        @endforeach
                    </p>
                    @if(!$loop->last)<br><br>@endif
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="text-center mb-12">
        <a href="/stages" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 32px;">
            Voir les stages de {{ $dance->title }}
        </a>
        <a href="/" class="btn btn-outline" style="font-size: 1.1rem; padding: 12px 32px; margin-left: 12px;">
            Retour à l'accueil
        </a>
    </div>
</div>
</div>
@endsection