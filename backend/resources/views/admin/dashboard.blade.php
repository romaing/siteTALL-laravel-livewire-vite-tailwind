@extends('layouts.admin')

@section('page-header')
    <h1 class="text-2xl font-bold text-gray-900">Tableau de Bord</h1>
    <p class="text-gray-600">Vue d'ensemble de l'école de danse</p>
@endsection

@section('content')
    
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h3 class="text-2xl font-bold text-primary mb-2">12</h3>
            <p class="text-gray-600">Stages actifs</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h3 class="text-2xl font-bold text-primary mb-2">8</h3>
            <p class="text-gray-600">Cours réguliers</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h3 class="text-2xl font-bold text-primary mb-2">6</h3>
            <p class="text-gray-600">Professeurs</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h3 class="text-2xl font-bold text-primary mb-2">45</h3>
            <p class="text-gray-600">Inscriptions</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Activités Récentes</h2>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <span>Nouvelle inscription - Stage Rock Week-end</span>
                <span class="text-sm text-gray-500">Il y a 2h</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <span>Modification - Stage Tango Avril</span>
                <span class="text-sm text-gray-500">Il y a 5h</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <span>Nouveau professeur - Marie Dubois</span>
                <span class="text-sm text-gray-500">Hier</span>
            </div>
        </div>
    </div>
</div>
@endsection