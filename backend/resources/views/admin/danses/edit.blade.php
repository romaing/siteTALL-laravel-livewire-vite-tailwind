@extends('layouts.admin')

@section('page-title', 'Modifier la Danse')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Modifier la Danse</h1>
        <p class="mb-0 text-muted">Modifiez les informations de la danse sélectionnée</p>
    </div>
    <a href="{{ route('admin.danses') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>Modifier les informations de la danse
        </h5>
    </div>
    <div class="card-body">
        @livewire('admin-dance-form', ['dance' => $dance])
    </div>
</div>
@endsection