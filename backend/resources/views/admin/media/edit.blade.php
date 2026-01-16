@extends('layouts.admin')

@section('page-title', 'Modifier le Média')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Modifier le Média</h1>
        <p class="mb-0 text-muted">Modifiez les informations du média sélectionné</p>
    </div>
    <a href="{{ route('admin.media') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour à la bibliothèque
    </a>
</div>

<!-- Main Card -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-pencil-square me-2"></i>Modifier les informations du média
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ url('admin/media/' . $media->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Informations générales -->
            <div class="mb-4">
                <h5 class="mb-3">
                    <i class="bi bi-info-circle me-2"></i>Informations du média
                </h5>
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Nom *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $media->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="collection" class="form-label">Collection</label>
                            <input type="text" class="form-control @error('collection') is-invalid @enderror"
                                   id="collection" name="collection" value="{{ old('collection', $media->collection) }}"
                                   placeholder="Général, Images, Professeurs, etc." list="collections-list-edit">
                            <datalist id="collections-list-edit">
                                <option value="Général">
                                <option value="Images">
                                <option value="Professeurs">
                                <option value="Danses">
                                <option value="Stages">
                                <option value="Slides">
                            </datalist>
                            <div class="form-text">
                                Organisez vos images par collection. Tapez un nom existant ou créez-en un nouveau.
                            </div>
                            @error('collection')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aperçu du média -->
            <div class="mb-4">
                <h5 class="mb-3">
                    <i class="bi bi-image me-2"></i>Aperçu du média
                </h5>
                <div class="row">
                    <div class="col-md-6">
                        <img src="{{ $media->url }}" alt="{{ $media->name }}" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">
                            <p class="mb-2"><strong>Nom du fichier :</strong> {{ $media->file_name }}</p>
                            <p class="mb-2"><strong>Type :</strong> {{ $media->mime_type }}</p>
                            <p class="mb-2"><strong>Taille :</strong> {{ number_format($media->file_size / 1024, 1) }} KB</p>
                            <p class="mb-2"><strong>Collection :</strong>
                                @if($media->collection)
                                    <span class="badge bg-primary">{{ ucfirst($media->collection) }}</span>
                                @else
                                    <span class="text-muted">Général</span>
                                @endif
                            </p>
                            <p class="mb-0"><strong>Ajouté le :</strong> {{ $media->created_at ? $media->created_at->format('d/m/Y H:i') : 'Non défini' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection