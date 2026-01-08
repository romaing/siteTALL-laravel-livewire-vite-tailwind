@extends('layouts.admin')

@section('page-header')
    <h1 class="text-2xl font-bold text-gray-900">Gestion des Danses</h1>
    <p class="text-gray-600">Créez et gérez les types de danse enseignés</p>
@endsection

@section('content')
<livewire:admin-danses />
@endsection