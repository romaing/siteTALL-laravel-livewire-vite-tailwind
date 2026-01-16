@extends('layouts.admin')

@section('page-title', $config['edit_title'])

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">{{ $config['edit_title'] }}</h1>
        <p class="mb-0 text-muted">{{ $config['edit_description'] }}</p>
    </div>
    <a href="{{ route('admin.' . $config['route']) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>{{ $config['back_button'] }}
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>{{ $config['edit_card_title'] }}
        </h5>
    </div>
    <div class="card-body">
        @php
            $modelVar = $config['model_variable'];
        @endphp
        @livewire($config['livewire_component'], [$config['model_param'] => $$modelVar])
    </div>
</div>

@endsection