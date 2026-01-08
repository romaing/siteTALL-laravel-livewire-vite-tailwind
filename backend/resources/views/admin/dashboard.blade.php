@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    Tableau de Bord Administration
                </h1>
                <p class="mt-2 text-gray-600">
                    Gérez tous les contenus du site Danse Normandie
                </p>
            </div>
            
            @livewire('admin-dashboard')
        </div>
    </div>
</div>
@endsection