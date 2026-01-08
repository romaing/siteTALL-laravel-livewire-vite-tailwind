@extends('layouts.admin')

@section('page-title', 'Gestion des Cours')
@section('page-subtitle', 'Administrer les cours de danse')

@section('content')
<div class="bg-white rounded-lg shadow p-8 text-center">
    <div class="text-6xl mb-4">📚</div>
    <h3 class="text-2xl font-bold text-gray-900 mb-4">Gestion des Cours</h3>
    <p class="text-gray-600 mb-6">Cette section permet de gérer les cours de danse proposés.</p>
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-tools text-blue-600 mr-3"></i>
            <div>
                <p class="font-medium text-blue-800">Fonctionnalité en développement</p>
                <p class="text-blue-700 text-sm">L'administration des cours sera bientôt disponible.</p>
            </div>
        </div>
    </div>
</div>
@endsection