@extends('layouts.admin')

@section('page-title', 'Gestion des Tarifs')
@section('page-subtitle', 'Administrer les prix et forfaits')

@section('content')
<div class="bg-white rounded-lg shadow p-8 text-center">
    <div class="text-6xl mb-4">💰</div>
    <h3 class="text-2xl font-bold text-gray-900 mb-4">Gestion des Tarifs</h3>
    <p class="text-gray-600 mb-6">Cette section permet de gérer les prix et forfaits de cours.</p>
    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
        <div class="flex items-center">
            <i class="fas fa-tools text-purple-600 mr-3"></i>
            <div>
                <p class="font-medium text-purple-800">Fonctionnalité en développement</p>
                <p class="text-purple-700 text-sm">L'administration des tarifs sera bientôt disponible.</p>
            </div>
        </div>
    </div>
</div>
@endsection