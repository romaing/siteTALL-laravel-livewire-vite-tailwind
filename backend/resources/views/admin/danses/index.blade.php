@extends('layouts.admin')

@section('page-title', 'Gestion des Danses')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Gestion des Danses</h1>
        <p class="mb-0 text-muted">Administrer les types de danse</p>
    </div>
    <a href="{{ route('admin.danses.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter une danse
    </a>
</div>

<!-- Liste des danses -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des danses</h6>
    </div>

    @if($dances->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
                <tbody>
                    @forelse($dances as $dance)
                        <tr>
                            <td>{{ $dance->nom }}</td>
                            <td>{{ $dance->description ?: '-' }}</td>
                            <td>
                                @if($dance->actif)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-danger">Inactif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.danses.show', $dance) }}" class="btn btn-outline-info btn-sm me-1" title="Voir les détails">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('admin.danses.edit', $dance) }}" class="btn btn-outline-primary btn-sm me-1" title="Modifier cette danse">
                                    <i class="bi bi-pencil me-1"></i>Éditer
                                </a>
                                <form action="{{ route('admin.danses.destroy', $dance) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette danse ?')" title="Supprimer cette danse">
                                        <i class="bi bi-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $dances->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-music-note" style="font-size: 3rem; color: #ccc;"></i>
            <h5 class="mt-3">Aucune danse trouvée</h5>
            <p class="text-muted">Commencez par ajouter votre première danse.</p>
            <a href="{{ route('admin.danses.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajouter une danse
            </a>
        </div>
    @endif
</div>
@endsection