@extends('layouts.admin')

@section('page-title', 'Gestion des Stages')
@section('page-subtitle', 'Administrer les stages de danse')

@section('content')
<div class="bg-white rounded-lg shadow p-8 text-center">
    <div class="text-6xl mb-4">🎭</div>
    <h3 class="text-2xl font-bold text-gray-900 mb-4">Gestion des Stages</h3>
    <p class="text-gray-600 mb-6">Cette section permet de gérer les stages de danse organisés.</p>
    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-tools text-green-600 mr-3"></i>
            <div>
                <p class="font-medium text-green-800">Fonctionnalité en développement</p>
                <p class="text-green-700 text-sm">L'administration des stages sera bientôt disponible.</p>
            </div>
        </div>
    </div>
</div>
@endsection