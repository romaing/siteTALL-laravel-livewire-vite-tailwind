@extends('layouts.admin')

@section('page-title', $config['create_title'])

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">{{ $config['create_title'] }}</h1>
        <p class="mb-0 text-muted">{{ $config['create_description'] }}</p>
    </div>
    <a href="{{ route('admin.' . $config['route']) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>{{ $config['back_button'] }}
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-plus-circle me-2"></i>{{ $config['card_title'] }}
        </h5>
    </div>
    <div class="card-body">
        @livewire($config['livewire_component'])
    </div>
</div>

@endsection