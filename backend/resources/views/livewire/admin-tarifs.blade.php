<div>

    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Gestion des Tarifs</h1>
            <p class="mb-0 text-muted">Administrer les tarifs</p>
        </div>
        @unless($showForm)
        <a href="#" wire:click="toggleForm" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Ajouter un tarif
        </a>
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
                <h4 class="card-title mb-4">{{ $editingTarif ? 'Modifier le tarif' : 'Ajouter un nouveau tarif' }}</h4>
                <form wire:submit.prevent="{{ $editingTarif ? 'update' : 'create' }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du tarif</label>
                            <input type="text" wire:model="form.nom" class="form-control" placeholder="Ex: Cours mensuel adulte">
                            @error('form.nom') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" wire:model="form.prix" class="form-control">
                            @error('form.prix') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Durée (mois)</label>
                            <input type="number" min="1" wire:model="form.duree_mois" class="form-control">
                            @error('form.duree_mois') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Places disponibles</label>
                            <input type="number" min="0" wire:model="form.places_disponibles" class="form-control" placeholder="Laisser vide pour illimité">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type de danse</label>
                            <select wire:model="form.type_danse" class="form-select">
                                <option value="">Tous types</option>
                                <option value="rock">Rock Français</option>
                                <option value="salsa">Salsa Latine</option>
                                <option value="tango">Tango Argentin</option>
                                <option value="valse">Valse Viennoise</option>
                                <option value="chachacha">Cha-cha-cha</option>
                                <option value="rumba">Rumba</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Niveau</label>
                            <select wire:model="form.niveau" class="form-select">
                                <option value="">Tous niveaux</option>
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date début (optionnel)</label>
                            <input type="date" wire:model="form.date_debut" class="form-control">
                            <div class="form-text">Laissez vide pour un tarif sans période définie</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date fin (optionnel)</label>
                            <input type="date" wire:model="form.date_fin" class="form-control">
                            <div class="form-text">Laissez vide pour un tarif sans période définie</div>
                            @error('form.date_fin') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" wire:model="form.actif" id="actif_tarif" class="form-check-input">
                        <label for="actif_tarif" class="form-check-label">Tarif actif</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" wire:click="toggleForm" class="btn btn-secondary">Annuler</button>
                        <button type="submit" class="btn btn-primary">{{ $editingTarif ? 'Modifier' : 'Créer' }} le tarif</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Liste des tarifs -->
    @unless($showForm)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Liste des tarifs</h6>
            </div>

            @if($tarifs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tarif</th>
                                <th>Prix</th>
                                <th>Durée</th>
                                <th>Places</th>
                                <th>Type</th>
                                <th>Niveau</th>
                                <th>Période</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($tarifs as $tarif)
                                <tr>
                                    <td>{{ $tarif->nom }}</td>
                                    <td>{{ number_format($tarif->prix, 2, ',', ' ') }}€</td>
                                    <td>{{ $tarif->duree_mois }} mois</td>
                                    <td>
                                        @if($tarif->places_disponibles)
                                            {{ $tarif->places_disponibles }}
                                        @else
                                            Illimité
                                        @endif
                                    </td>
                                    <td>{{ $tarif->type_danse ? ucfirst($tarif->type_danse) : 'Tous types' }}</td>
                                    <td>{{ $tarif->niveau ? ucfirst($tarif->niveau) : 'Tous niveaux' }}</td>
                                    <td>
                                        @if($tarif->date_debut && $tarif->date_fin)
                                            {{ \Carbon\Carbon::parse($tarif->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($tarif->date_fin)->format('d/m/Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $tarif->actif ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $tarif->actif ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" wire:click="edit({{ $tarif->id }})" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                            <i class="fas fa-edit"></i> Éditer
                                        </a>
                                        <button wire:click="delete({{ $tarif->id }})"
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tarif ?')"
                                                class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    {{ $tarifs->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="display-1 mb-4">💰</div>
                    <h3 class="h4 text-dark mb-3">Aucun tarif trouvé</h3>
                    <p class="text-muted mb-4">Commencez par créer votre premier tarif de cours.</p>
                    <button wire:click="toggleForm" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Créer un tarif
                    </button>
                </div>
            @endif
        </div>
    @endunless
</div>
