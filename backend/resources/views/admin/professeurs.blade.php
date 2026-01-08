@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Gestion des Professeurs
                    </h1>
                    <a href="{{ route('professeurs.index') }}" class="btn btn-outline">
                        Voir le site
                    </a>
                </div>
            </div>
            
            @livewire('admin-professeurs')
        </div>
    </div>
</div>
@endsection