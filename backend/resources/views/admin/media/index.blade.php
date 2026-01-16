@extends('layouts.admin')

@section('page-title', 'Bibliothèque de Médias')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Bibliothèque de Médias</h1>
        <p class="mb-0 text-muted">Gérez vos images et fichiers multimédias</p>
    </div>
    <a href="{{ route('admin.media.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter des médias
    </a>
</div>

<!-- Collections Filter -->
@if($collections->count() > 0)
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <h6 class="card-title mb-3">Collections</h6>
                <div class="btn-group flex-wrap" role="group">
                    <a href="{{ route('admin.media') }}" class="btn btn-outline-secondary btn-sm {{ !request('collection') ? 'active' : '' }}">
                        Toutes
                    </a>
                    @foreach($collections as $collection)
                        <a href="{{ route('admin.media', ['collection' => $collection]) }}" class="btn btn-outline-secondary btn-sm {{ request('collection') === $collection ? 'active' : '' }}">
                            {{ ucfirst($collection) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Media Grid -->
@if($media->count() > 0)
<div class="row">
    @foreach($media as $item)
    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card h-100">
            <div class="ratio ratio-1x1">
                <img src="{{ $item->url }}" class="card-img-top object-fit-cover" alt="{{ $item->name }}">
            </div>
            <div class="card-body p-2">
                <h6 class="card-title small mb-1" title="{{ $item->name }}">
                    {{ Str::limit($item->name, 20) }}
                </h6>
                <p class="card-text small text-muted mb-2">
                    {{ number_format($item->file_size / 1024, 1) }} KB
                    @if($item->collection)
                        <span class="badge bg-secondary ms-1">{{ $item->collection }}</span>
                    @endif
                </p>
                <div class="btn-group btn-group-sm w-100" role="group">
                    <a href="{{ url('admin/media/' . $item->id) }}" class="btn btn-outline-info btn-sm" title="Voir">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ url('admin/media/' . $item->id . '/edit') }}" class="btn btn-outline-warning btn-sm" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ url('admin/media/' . $item->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce média ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $media->links() }}
</div>
@else
<!-- Empty State -->
<div class="text-center py-5">
    <i class="bi bi-images text-secondary display-1 mb-3"></i>
    <h5 class="text-muted">Aucun média trouvé</h5>
    <p class="text-muted">Commencez par ajouter vos premières images.</p>
    <a href="{{ route('admin.media.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter des médias
    </a>
</div>
@endif
@endsection