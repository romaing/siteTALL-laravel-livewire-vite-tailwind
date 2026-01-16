@if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->has('general'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first('general') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form wire:submit="save">
    <div class="row">
        <div class="col-md-8">
                    <!-- Informations de base -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="titre" class="form-label">Titre du stage *</label>
                                <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                       wire:model="titre" required>
                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="date_debut" class="form-label">Date de début *</label>
                                <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                       wire:model="date_debut" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="date_fin" class="form-label">Date de fin *</label>
                                <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                       wire:model="date_fin" required>
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  wire:model="description" rows="3"></textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Localisation simplifiée -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="lieu" class="form-label">Lieu</label>
                                <input type="text" class="form-control @error('lieu') is-invalid @enderror"
                                       wire:model="lieu" placeholder="Salle de danse...">
                                @error('lieu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="ville" class="form-label">Ville</label>
                                <input type="text" class="form-control @error('ville') is-invalid @enderror"
                                       wire:model="ville">
                                @error('ville')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Configuration rapide -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="prix" class="form-label">Prix (€)</label>
                        <input type="number" class="form-control @error('prix') is-invalid @enderror"
                               wire:model="prix" step="0.01" min="0" placeholder="0.00">
                        @error('prix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="capacite" class="form-label">Capacité</label>
                        <input type="number" class="form-control @error('capacite') is-invalid @enderror"
                               wire:model="capacite" min="1" placeholder="20">
                        @error('capacite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="statut" class="form-label">Statut *</label>
                        <select class="form-control @error('statut') is-invalid @enderror" wire:model="statut" required>
                            <option value="brouillon">Brouillon</option>
                            <option value="ouvert">Ouvert</option>
                            <option value="complet">Complet</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="professeur_id" class="form-label">Professeur</label>
                        <select class="form-control @error('professeur_id') is-invalid @enderror" wire:model="professeur_id">
                            <option value="">Aucun</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}">{{ $professeur->prenom }} {{ $professeur->nom }}</option>
                            @endforeach
                        </select>
                        @error('professeur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" wire:model="actif" id="actif">
                        <label class="form-check-label" for="actif">
                            Stage actif
                        </label>
                    </div>
                </div>
            </div>

            <!-- Image du stage -->
            <div class="form-group">
                <label class="form-label fw-bold">Image du stage</label>
                <div class="mt-2">
                    @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-stage-form'))
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled">
            <span wire:loading.remove>
                <i class="bi bi-check-circle me-2"></i>{{ $stage ? 'Mettre à jour' : 'Créer' }} le stage
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Enregistrement...
            </span>
        </button>
        <a href="{{ route('admin.stages') }}" class="btn btn-secondary" wire:ignore>
            <i class="bi bi-x-circle me-2"></i>Annuler
        </a>
    </div>
                <div class="card-body">
                    @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-stage-form'))
                </div>
            </div>
        </div>
                <div class="card-body">
                    @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-stage-form'))
                </div>
            </div>

            <!-- Configuration -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">Configuration</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <label for="capacite" class="form-label">Capacité</label>
                                <input type="number" class="form-control @error('capacite') is-invalid @enderror"
                                       wire:model="capacite" min="1">
                                @error('capacite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <label for="places_disponibles" class="form-label">Places libres</label>
                                <input type="number" class="form-control @error('places_disponibles') is-invalid @enderror"
                                       wire:model="places_disponibles" min="0">
                                @error('places_disponibles')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="prix" class="form-label">Prix (€)</label>
                        <input type="number" class="form-control @error('prix') is-invalid @enderror"
                               wire:model="prix" step="0.01" min="0">
                        @error('prix')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="niveau" class="form-label">Niveau</label>
                        <select class="form-control @error('niveau') is-invalid @enderror" wire:model="niveau">
                            <option value="">Tous niveaux</option>
                            <option value="débutant">Débutant</option>
                            <option value="intermédiaire">Intermédiaire</option>
                            <option value="avancé">Avancé</option>
                            <option value="confirmé">Confirmé</option>
                        </select>
                        @error('niveau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="statut" class="form-label">Statut *</label>
                        <select class="form-control @error('statut') is-invalid @enderror" wire:model="statut" required>
                            <option value="brouillon">Brouillon</option>
                            <option value="ouvert">Ouvert aux inscriptions</option>
                            <option value="complet">Complet</option>
                            <option value="annule">Annulé</option>
                            <option value="termine">Terminé</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="professeur_id" class="form-label">Professeur principal</label>
                        <select class="form-control @error('professeur_id') is-invalid @enderror" wire:model="professeur_id">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $professeur)
                                <option value="{{ $professeur->id }}">{{ $professeur->prenom }} {{ $professeur->nom }}</option>
                            @endforeach
                        </select>
                        @error('professeur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Options supplémentaires -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">Options supplémentaires</h6>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" wire:model="hebergement_disponible" id="hebergement_disponible">
                        <label class="form-check-label" for="hebergement_disponible">
                            Hébergement disponible
                        </label>
                    </div>

                    @if($hebergement_disponible)
                        <div class="form-group mb-3">
                            <label for="infos_hebergement" class="form-label">Informations hébergement</label>
                            <textarea class="form-control @error('infos_hebergement') is-invalid @enderror"
                                      wire:model="infos_hebergement" rows="2"></textarea>
                            @error('infos_hebergement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" wire:model="repas_inclus" id="repas_inclus">
                        <label class="form-check-label" for="repas_inclus">
                            Repas inclus
                        </label>
                    </div>

                    @if($repas_inclus)
                        <div class="form-group mb-3">
                            <label for="infos_repas" class="form-label">Informations repas</label>
                            <textarea class="form-control @error('infos_repas') is-invalid @enderror"
                                      wire:model="infos_repas" rows="2"></textarea>
                            @error('infos_repas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled">
            <span wire:loading.remove>
                <i class="bi bi-check-circle me-2"></i>{{ $stage ? 'Mettre à jour' : 'Créer' }} le stage
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Enregistrement...
            </span>
        </button>
        <a href="{{ route('admin.stages') }}" class="btn btn-secondary" wire:ignore>
            <i class="bi bi-x-circle me-2"></i>Annuler
        </a>
    </div>

    <style>
        .btn-loading {
            opacity: 0.7;
            pointer-events: none;
        }
    </style>
</form>