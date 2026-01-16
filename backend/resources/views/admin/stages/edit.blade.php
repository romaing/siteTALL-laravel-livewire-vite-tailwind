@extends('layouts.admin')

@section('page-title', 'Modifier le Stage')

@section('content')


<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Modifier le Stage</h1>
        <p class="mb-0 text-muted">Modifiez les informations du stage sélectionné</p>
    </div>
    <a href="{{ route('admin.stages') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>Modifier les informations du stage
        </h5>
    </div>
    <div class="card-body">
        @livewire('admin-stage-form', ['stage' => $stage])
    </div>
</div>
@endsection