@extends('layouts.public')

@section('content')
<div class="page-content">
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="section-title">Nos Professeurs</h1>
                <hr class="divider" />
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Découvrez notre équipe de professeurs passionnés, experts dans l'enseignement de la danse de salon.
                </p>
            </div>

            @livewire('professeur-list')
        </div>
    </section>
</div>
@endsection