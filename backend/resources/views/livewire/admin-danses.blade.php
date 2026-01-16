<div>
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Gestion des Danses</h1>
            <p class="mb-0 text-muted">Créez et gérez les types de danse enseignés</p>
        </div>
        @unless($showForm)
        <button wire:click="toggleForm" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajouter une danse
        </button>
        @endunless
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulaire -->
    @if($showForm)
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title mb-4">{{ $editingDance ? 'Modifier la danse' : 'Ajouter une nouvelle danse' }}</h4>
                <form wire:submit.prevent="{{ $editingDance ? 'update' : 'create' }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" wire:model="form.slug" class="form-control" placeholder="rock-francais">
                            @error('form.slug') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" wire:model="form.title" class="form-control" placeholder="Rock Français">
                            @error('form.title') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempo</label>
                            <input type="text" wire:model="form.tempo" class="form-control" placeholder="160-180 BPM">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Style</label>
                            <input type="text" wire:model="form.style" class="form-control" placeholder="Rock & Roll">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Niveau</label>
                            <select wire:model="form.level" class="form-select">
                                <option value="">Choisir un niveau</option>
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ambiance</label>
                            <input type="text" wire:model="form.ambiance" class="form-control" placeholder="Festive et énergique">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image</label>
                            <input type="text" wire:model="form.image" class="form-control" placeholder="/images/danses/rock.jpg">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ordre d'affichage</label>
                            <input type="number" wire:model="form.order" class="form-control" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea wire:model="form.description" rows="3" class="form-control"></textarea>
                        @error('form.description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Histoire</label>
                        <textarea wire:model="form.history" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" wire:model="form.active" id="active_dance" class="form-check-input">
                        <label for="active_dance" class="form-check-label">Danse active</label>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" wire:click="toggleForm" class="btn btn-secondary">Annuler</button>
                        <button type="submit" class="btn btn-primary">{{ $editingDance ? 'Modifier' : 'Créer' }} la danse</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Liste des danses -->
    @unless($showForm)
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des danses</h6>
        </div>

        @if($danses->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Titre</th>
                        <th>Slug</th>
                        <th>Niveau</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($danses as $danse)
                    <tr>
                        <td class="align-middle">
                            <div class="fw-bold">{{ $danse->title }}</div>
                        </td>
                        <td class="align-middle">{{ $danse->slug }}</td>
                        <td class="align-middle">{{ ucfirst($danse->level) }}</td>
                        <td class="align-middle">
                            <span class="badge {{ $danse->active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $danse->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <button wire:click="edit({{ $danse->id }})" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                <i class="fas fa-edit"></i> Éditer
                            </button>
                            <button wire:click="delete({{ $danse->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette danse ?')" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $danses->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <p class="text-muted">Aucune danse trouvée</p>
            <p class="text-muted small mt-2">Utilisez le bouton ci-dessus pour ajouter votre première danse</p>
        </div>
        @endif
    </div>
    @endunless
</div>
