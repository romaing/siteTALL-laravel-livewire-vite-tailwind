@extends('layouts.admin')

@section('page-title', 'Gestion des Professeurs')
@section('page-subtitle', 'Administrer les professeurs de danse')

@section('content')
<div class="bg-white rounded-lg shadow p-8 text-center">
    <div class="text-6xl mb-4">👨‍🏫</div>
    <h3 class="text-2xl font-bold text-gray-900 mb-4">Gestion des Professeurs</h3>
    <p class="text-gray-600 mb-6">Cette section permet de gérer les professeurs de danse.</p>
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-tools text-yellow-600 mr-3"></i>
            <div>
                <p class="font-medium text-yellow-800">Fonctionnalité en développement</p>
                <p class="text-yellow-700 text-sm">L'administration des professeurs sera bientôt disponible.</p>
            </div>
        </div>
    </div>
</div>
@endsection