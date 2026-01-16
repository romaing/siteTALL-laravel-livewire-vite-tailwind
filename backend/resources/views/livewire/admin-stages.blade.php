<div>
    <!-- Filtres et recherche -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex gap-3 flex-grow-1 me-3">
            <div class="flex-grow-1">
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Rechercher un stage..."
                    class="form-control"
                >
            </div>
            <select wire:model.live="filter" class="form-select" style="width: auto;">
                <option value="all">Tous les statuts</option>
                <option value="a_venir">À venir</option>
                <option value="ouvert">Ouvert</option>
                <option value="complet">Complet</option>
                <option value="annule">Annulé</option>
            </select>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.stages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un stage
            </a>
        </div>
    </div>

    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 mb-1 text-gray-800">Gestion des Stages</h1>
        <p class="mb-0 text-muted">Administrer les stages de danse</p>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-2 col-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted small">Total</h5>
                    <h2 class="card-text fw-bold">{{ $stats['total'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted small">À venir</h5>
                    <h2 class="card-text fw-bold text-primary">{{ $stats['a_venir'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted small">Ouverts</h5>
                    <h2 class="card-text fw-bold text-success">{{ $stats['ouvert'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted small">Complets</h5>
                    <h2 class="card-text fw-bold text-warning">{{ $stats['complet'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title text-muted small">Annulés</h5>
                    <h2 class="card-text fw-bold text-danger">{{ $stats['annule'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des stages -->
    @unless($showCreateModal || $showEditModal)
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des stages</h6>
        </div>

        @if ($stages->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Lieu</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stages as $stage)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $stage->titre }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($stage->description, 50) }}</div>
                            </td>
                            <td>{{ $stage->date_debut->format('d/m/Y') }}</td>
                            <td>{{ $stage->lieu }}</td>
                            <td>
                                <span class="badge
                                    @if ($stage->statut === 'a_venir') bg-primary
                                    @elseif ($stage->statut === 'ouvert') bg-success
                                    @elseif ($stage->statut === 'complet') bg-warning
                                    @elseif ($stage->statut === 'annule') bg-danger
                                    @endif">
                                    {{ $stage->statut }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.stages.edit', $stage) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier ce stage">
                                    <i class="fas fa-edit"></i> Éditer
                                </a>
                                <button wire:click="delete({{ $stage->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')" class="btn btn-sm btn-outline-danger" title="Supprimer ce stage">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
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
            <p class="text-muted">Aucun stage trouvé</p>
            <p class="text-muted small mt-2">Utilisez le bouton ci-dessus pour ajouter votre premier stage</p>
        </div>
    @endif
    </div>
    @endunless

    <!-- Create Modal -->
    @if($showCreateModal)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Créer un nouveau stage</h5>
                    <button type="button" class="btn-close" wire:click="closeModals"></button>
                </div>
                <div class="modal-body">
                <form wire:submit.prevent="create" id="create-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" wire:model="form.titre" class="form-control">
                            @error('form.titre') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select wire:model="form.statut" class="form-select">
                                <option value="a_venir">À venir</option>
                                <option value="ouvert">Ouvert</option>
                                <option value="complet">Complet</option>
                                <option value="annule">Annulé</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea wire:model="form.description" rows="3" class="form-control"></textarea>
                        @error('form.description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" wire:model="form.date_debut" class="form-control">
                            @error('form.date_debut') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" wire:model="form.date_fin" class="form-control">
                            @error('form.date_fin') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lieu</label>
                            <input type="text" wire:model="form.lieu" class="form-control">
                            @error('form.lieu') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" wire:model="form.ville" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Capacité</label>
                            <input type="number" wire:model="form.capacite" class="form-control">
                            @error('form.capacite') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" wire:model="form.prix" class="form-control">
                            @error('form.prix') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Niveau</label>
                            <select wire:model="form.niveau" class="form-select">
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                                <option value="tous niveaux">Tous niveaux</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Professeur</label>
                        <select wire:model="form.professeur_id" class="form-select">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}">{{ $prof->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photo URL</label>
                        <input type="url" wire:model="form.photo_url" class="form-control">
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Modal -->
    @if($showEditModal)
    <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le stage</h5>
                    <button type="button" class="btn-close" wire:click="closeModals"></button>
                </div>
                <div class="modal-body">
                <form wire:submit.prevent="update" id="edit-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" wire:model="form.titre" class="form-control">
                            @error('form.titre') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select wire:model="form.statut" class="form-select">
                                <option value="a_venir">À venir</option>
                                <option value="ouvert">Ouvert</option>
                                <option value="complet">Complet</option>
                                <option value="annule">Annulé</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea wire:model="form.description" rows="3" class="form-control"></textarea>
                        @error('form.description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début</label>
                            <input type="date" wire:model="form.date_debut" class="form-control">
                            @error('form.date_debut') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" wire:model="form.date_fin" class="form-control">
                            @error('form.date_fin') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lieu</label>
                            <input type="text" wire:model="form.lieu" class="form-control">
                            @error('form.lieu') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <input type="text" wire:model="form.ville" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Capacité</label>
                            <input type="number" wire:model="form.capacite" class="form-control">
                            @error('form.capacite') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" wire:model="form.prix" class="form-control">
                            @error('form.prix') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Niveau</label>
                            <select wire:model="form.niveau" class="form-select">
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                                <option value="tous niveaux">Tous niveaux</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Professeur</label>
                        <select wire:model="form.professeur_id" class="form-select">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}">{{ $prof->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photo URL</label>
                        <input type="url" wire:model="form.photo_url" class="form-control">
                    </div>
                </form>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeModals">Annuler</button>
                    <button type="submit" form="edit-form" class="btn btn-primary">Modifier</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-md shadow-lg z-50">
            {{ session('message') }}
        </div>
    @endif
</div>
