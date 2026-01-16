@extends('layouts.admin')

@section('page-title', 'Détails du Média')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Détails du Média</h1>
        <p class="mb-0 text-muted">{{ $media->name }}</p>
    </div>
    <div>
        <a href="{{ url('admin/media/' . $media->id . '/edit') }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil me-2"></i>Modifier
        </a>
        <a href="{{ route('admin.media') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour à la bibliothèque
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body text-center">
                <!-- Debug: {{ $media->url }} -->
                <img src="{{ $media->url }}" alt="{{ $media->name }}" class="img-fluid rounded" onerror="console.log('Image failed to load:', '{{ $media->url }}')">
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Informations</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <td><strong>Nom :</strong></td>
                            <td>{{ $media->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Fichier :</strong></td>
                            <td><small>{{ $media->file_name }}</small></td>
                        </tr>
                        <tr>
                            <td><strong>Type :</strong></td>
                            <td>{{ $media->mime_type }}</td>
                        </tr>
                        <tr>
                            <td><strong>Taille :</strong></td>
                            <td>{{ number_format($media->file_size / 1024, 1) }} KB</td>
                        </tr>
                        <tr>
                            <td><strong>Collection :</strong></td>
                            <td>
                                @if($media->collection)
                                    <span class="badge bg-primary">{{ ucfirst($media->collection) }}</span>
                                @else
                                    <span class="text-muted">Aucune</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Créé le :</strong></td>
                            <td>{{ $media->created_at ? $media->created_at->format('d/m/Y H:i') : 'Non défini' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Modifié le :</strong></td>
                            <td>{{ $media->updated_at ? $media->updated_at->format('d/m/Y H:i') : 'Non défini' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-3">
                    <p class="mb-2"><strong>URL directe :</strong></p>
                    <input type="text" class="form-control form-control-sm" value="{{ $media->url }}" readonly onclick="this.select()">
                </div>

                <div class="mt-3">
                        <form action="{{ url('admin/media/' . $media->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce média ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-trash me-2"></i>Supprimer ce média
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection