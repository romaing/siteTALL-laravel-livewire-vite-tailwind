@extends('layouts.admin')

@section('page-title', 'Modifier le Slide')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier le Slide</h1>
    <a href="{{ route('admin.slides') }}" class="btn btn-secondary">Retour à la liste</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Modifier les informations du slide</h6>
    </div>
    <div class="card-body">
        @livewire('admin-slide-form', ['slide' => $slide])
    </div>
</div>
@endsection