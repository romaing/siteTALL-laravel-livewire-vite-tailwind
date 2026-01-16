@extends('layouts.admin')

@section('page-title', 'Ajouter un Stage')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter un Stage</h1>
    <a href="{{ route('admin.stages') }}" class="d-none d-sm-inline-block btn btn-secondary shadow-sm">
        <i class="bi bi-arrow-left fa-sm text-white-50 me-2"></i>Retour à la liste
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-plus-circle me-2"></i>Informations du stage
        </h5>
    </div>
    <div class="card-body">
        @livewire('admin-stage-form')
    </div>
</div>
@endsection