<div>
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Gestion des Cours</h1>
            <p class="mb-0 text-muted">Administrer les cours de danse</p>
        </div>
        <a href="{{ route('admin.cours.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajouter un cours
        </a>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Liste des cours -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des cours</h6>
        </div>

        @if($cours->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Cours</th>
                        <th>Jour</th>
                        <th>Horaire</th>
                        <th>Niveau</th>
                        <th>Professeurs</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cours as $cour)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $cour->titre }}</div>
                            <div class="text-muted small">{{ ucfirst($cour->type_danse) }}</div>
                        </td>
                        <td>{{ ucfirst($cour->jour_semaine) }}</td>
                        <td>{{ $cour->heure_debut->format('H:i') }} - {{ $cour->heure_fin->format('H:i') }}</td>
                        <td>{{ ucfirst($cour->niveau) }}</td>
                        <td>
                            @if($cour->professeurs->count() > 0)
                                <div class="d-flex gap-1">
                                    @foreach($cour->professeurs as $prof)
                                        @if($prof->media)
                                            <img src="{{ $prof->media->url }}" alt="{{ $prof->prenom }} {{ $prof->nom }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;" title="{{ $prof->prenom }} {{ $prof->nom }}">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="{{ $prof->prenom }} {{ $prof->nom }}">
                                                <span class="text-white small fw-medium">{{ substr($prof->prenom, 0, 1) }}{{ substr($prof->nom, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $cour->prix_mensuel }}€</td>
                        <td>
                            <a href="{{ route('admin.cours.edit', $cour) }}"
                               class="btn btn-sm btn-outline-primary me-1"
                               title="Modifier ce cours">
                                <i class="fas fa-edit"></i> Éditer
                            </a>
                            <button wire:click="delete({{ $cour->id }})"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Supprimer ce cours">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $cours->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <p class="text-muted">Aucun cours trouvé</p>
            <p class="text-muted small mt-2">Utilisez le bouton ci-dessus pour ajouter votre premier cours</p>
        </div>
        @endif
    </div>
 </div>
