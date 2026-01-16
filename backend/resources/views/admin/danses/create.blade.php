@extends('layouts.admin')

@section('page-title', 'Ajouter une Danse')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter une Danse</h1>
    <a href="{{ route('admin.danses') }}" class="btn btn-secondary">Retour à la liste</a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-plus-circle me-2"></i>Informations de la danse
        </h5>
    </div>
    <div class="card-body">
        @livewire('admin-dance-form')
    </div>
</div>
@endsection