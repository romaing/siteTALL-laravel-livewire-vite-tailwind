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
            <!-- Informations de base -->
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-3">
                        <label for="titre" class="form-label">Titre du cours *</label>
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
                        <label for="type_danse" class="form-label">Type de danse *</label>
                        <input type="text" class="form-control @error('type_danse') is-invalid @enderror"
                               wire:model="type_danse" required placeholder="Salsa, Tango...">
                        @error('type_danse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="niveau" class="form-label">Niveau *</label>
                        <select class="form-control @error('niveau') is-invalid @enderror" wire:model="niveau" required>
                            <option value="">Tous niveaux</option>
                            <option value="débutant">Débutant</option>
                            <option value="intermédiaire">Intermédiaire</option>
                            <option value="avancé">Avancé</option>
                        </select>
                        @error('niveau')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Horaires -->
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="jour_semaine" class="form-label">Jour *</label>
                        <select class="form-control @error('jour_semaine') is-invalid @enderror" wire:model="jour_semaine" required>
                            <option value="">Jour</option>
                            <option value="lundi">Lundi</option>
                            <option value="mardi">Mardi</option>
                            <option value="mercredi">Mercredi</option>
                            <option value="jeudi">Jeudi</option>
                            <option value="vendredi">Vendredi</option>
                            <option value="samedi">Samedi</option>
                            <option value="dimanche">Dimanche</option>
                        </select>
                        @error('jour_semaine')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="heure_debut" class="form-label">Début *</label>
                        <input type="time" class="form-control @error('heure_debut') is-invalid @enderror"
                               wire:model="heure_debut" required>
                        @error('heure_debut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="heure_fin" class="form-label">Fin *</label>
                        <input type="time" class="form-control @error('heure_fin') is-invalid @enderror"
                               wire:model="heure_fin" required>
                        @error('heure_fin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Lieu -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="lieu" class="form-label">Lieu *</label>
                        <input type="text" class="form-control @error('lieu') is-invalid @enderror"
                               wire:model="lieu" required placeholder="Salle de danse...">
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

            <!-- Prix -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="prix_mensuel" class="form-label">Prix mensuel (€)</label>
                        <input type="number" class="form-control @error('prix_mensuel') is-invalid @enderror"
                               wire:model="prix_mensuel" step="0.01" min="0" placeholder="50.00">
                        @error('prix_mensuel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="prix_essai" class="form-label">Prix essai (€)</label>
                        <input type="number" class="form-control @error('prix_essai') is-invalid @enderror"
                               wire:model="prix_essai" step="0.01" min="0" placeholder="15.00">
                        @error('prix_essai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Checkbox actif -->
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" wire:model="actif" id="actif">
                <label class="form-check-label" for="actif">
                    Cours actif
                </label>
            </div>

            <div class="form-group mb-4">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                          wire:model="description" rows="3"></textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Professeurs -->
            <div class="form-group mb-4">
                <label class="form-label fw-bold">Professeurs</label>
                <div class="border rounded p-3 bg-light">
                    @foreach($professeurs as $professeur)
                        <div class="form-check d-flex align-items-center mb-2">
                            <input class="form-check-input me-3" type="checkbox"
                                   wire:model="professeurs_selectionnes"
                                   value="{{ $professeur->id }}"
                                   id="professeur_{{ $professeur->id }}">
                            <label class="form-check-label flex-grow-1" for="professeur_{{ $professeur->id }}">
                                <strong>{{ $professeur->prenom }} {{ $professeur->nom }}</strong>
                                @if($professeur->specialites)
                                    <span class="text-muted ms-3">{{ implode(', ', array_map('ucfirst', $professeur->specialites)) }}</span>
                                @endif
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('professeurs_selectionnes')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Image du cours -->
            <div class="form-group mb-4">
                <label class="form-label fw-bold">Image du cours</label>
                <div class="mt-2">
                    @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-cours-form'))
                </div>
            </div>

            <!-- Boutons -->
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        <i class="bi bi-check-circle me-2"></i>{{ $cour ? 'Mettre à jour' : 'Créer' }} le cours
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Enregistrement...
                    </span>
                </button>
                <a href="{{ route('admin.cours') }}" class="btn btn-secondary" wire:ignore>
                    <i class="bi bi-x-circle me-2"></i>Annuler
                </a>
            </div>
        </div>
    </div>

    <style>
        .btn-loading {
            opacity: 0.7;
            pointer-events: none;
        }
    </style>
</form>
