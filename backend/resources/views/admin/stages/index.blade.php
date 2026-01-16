@extends('layouts.admin')

@section('page-title', 'Gestion des Stages')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Gestion des Stages</h1>
        <p class="mb-0 text-muted">Administrer les stages de danse</p>
    </div>
    <a href="{{ route('admin.stages.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter un stage
    </a>
</div>

<!-- Liste des stages -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des stages</h6>
    </div>

    @if($stages->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Dates</th>
                    <th>Lieu</th>
                    <th>Prix</th>
                    <th>Places</th>
                    <th>Niveau</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
                <tbody>
                    @forelse($stages as $stage)
                        <tr>
                            <td>{{ $stage->titre }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($stage->date_debut)->format('d/m/Y') }} -
                                {{ \Carbon\Carbon::parse($stage->date_fin)->format('d/m/Y') }}
                            </td>
                            <td>{{ $stage->lieu }}</td>
                            <td>{{ number_format($stage->prix, 2) }} €</td>
                            <td>{{ $stage->capacite }}</td>
                            <td>{{ ucfirst($stage->niveau) }}</td>
                            <td>
                                @if($stage->statut === 'ouvert')
                                    <span class="badge bg-success">Ouvert</span>
                                @elseif($stage->statut === 'complet')
                                    <span class="badge bg-warning">Complet</span>
                                @elseif($stage->statut === 'annule')
                                    <span class="badge bg-danger">Annulé</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $stage->statut)) }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.stages.show', $stage) }}" class="btn btn-outline-info btn-sm me-1" title="Voir les détails">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-outline-primary btn-sm me-1" title="Modifier ce stage">
                                    <i class="bi bi-pencil me-1"></i>Éditer
                                </a>
                                <form action="{{ route('admin.stages.destroy', $stage) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')" title="Supprimer ce stage">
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
            {{ $stages->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-calendar-event" style="font-size: 3rem; color: #ccc;"></i>
            <h5 class="mt-3">Aucun stage trouvé</h5>
            <p class="text-muted">Commencez par ajouter votre premier stage.</p>
            <a href="{{ route('admin.stages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un stage
            </a>
        </div>
    @endif
</div>
@endsection