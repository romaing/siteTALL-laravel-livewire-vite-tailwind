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
    <!-- Informations essentielles -->
    <div class="row">
        <div class="col-md-8">
            <div class="form-group mb-3">
                <label for="title" class="form-label">Titre de la danse *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror"
                       wire:model="title" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group mb-3">
                <label for="order" class="form-label">Ordre</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror"
                       wire:model="order" min="0" placeholder="1">
                @error('order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror"
                  wire:model="description" rows="3" placeholder="Courte description de la danse"></textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Caractéristiques simples -->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="tempo" class="form-label">Tempo</label>
                <input type="text" class="form-control @error('tempo') is-invalid @enderror"
                       wire:model="tempo" placeholder="Rapide, Lent">
                @error('tempo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="level" class="form-label">Niveau</label>
                <select class="form-control @error('level') is-invalid @enderror" wire:model="level">
                    <option value="">Tous niveaux</option>
                    <option value="débutant">Débutant</option>
                    <option value="intermédiaire">Intermédiaire</option>
                    <option value="avancé">Avancé</option>
                </select>
                @error('level')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="history" class="form-label">Histoire (optionnel)</label>
        <textarea class="form-control @error('history') is-invalid @enderror"
                  wire:model="history" rows="2" placeholder="Courte histoire de la danse"></textarea>
        @error('history')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Image de la danse -->
    <div class="form-group mb-4">
        <label class="form-label fw-bold">Image de la danse</label>
        <div class="mt-2">
            @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-dance-form'))
        </div>
    </div>

    <!-- Checkbox actif -->
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" wire:model="active" id="active">
        <label class="form-check-label" for="active">
            Danse active
        </label>
    </div>

    <!-- Boutons -->
    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled">
            <span wire:loading.remove>
                <i class="bi bi-check-circle me-2"></i>{{ $dance ? 'Mettre à jour' : 'Créer' }} la danse
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Enregistrement...
            </span>
        </button>
        <a href="{{ route('admin.danses') }}" class="btn btn-secondary" wire:ignore>
            <i class="bi bi-x-circle me-2"></i>Annuler
        </a>
    </div>
