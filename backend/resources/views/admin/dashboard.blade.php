@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row -->
<div class="row">
    @php
        $stats = [
            [
                'title' => 'Cours actifs',
                'value' => \App\Models\Cours::where('actif', true)->count(),
                'icon' => 'fas fa-graduation-cap',
                'color' => 'primary'
            ],
            [
                'title' => 'Professeurs',
                'value' => \App\Models\Professeur::where('actif', true)->count(),
                'icon' => 'fas fa-users',
                'color' => 'success'
            ],
            [
                'title' => 'Stages',
                'value' => \App\Models\Stage::count(),
                'icon' => 'fas fa-calendar-alt',
                'color' => 'info'
            ]
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-{{ $stat['color'] }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-{{ $stat['color'] }} text-uppercase mb-1">
                            {{ $stat['title'] }}
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stat['value'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="{{ $stat['icon'] }} fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection