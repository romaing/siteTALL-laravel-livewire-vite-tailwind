@extends('layouts.admin')

@section('page-title', 'Ajouter un Cours')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Ajouter un Cours</h1>
        <p class="mb-0 text-muted">Créez un nouveau cours de danse</p>
    </div>
    <a href="{{ route('admin.cours') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-plus-circle me-2"></i>Informations du cours
        </h5>
    </div>
    <div class="card-body">
        @livewire('admin-cours-form')
    </div>
</div>
