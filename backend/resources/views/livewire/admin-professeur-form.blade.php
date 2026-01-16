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
        <div class="col-md-6">
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror" wire:model="nom" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" class="form-control @error('prenom') is-invalid @enderror" wire:model="prenom" required>
                @error('prenom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" class="form-control @error('telephone') is-invalid @enderror" wire:model="telephone">
                @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="biographie">Biographie</label>
        <textarea class="form-control @error('biographie') is-invalid @enderror" wire:model="biographie" rows="4"></textarea>
        @error('biographie')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Photo du professeur</label>
        <div class="mt-2">
            @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-professeur-form'))
        </div>
    </div>

    <div class="form-group">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" wire:model="actif" id="actif">
            <label class="form-check-label" for="actif">Professeur actif</label>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled" wire:loading.class="btn-loading">
            <span wire:loading.remove>
                <i class="bi bi-check-circle me-2"></i>{{ $professeur ? 'Mettre à jour' : 'Créer' }} le professeur
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Enregistrement...
            </span>
        </button>
        <a href="{{ route('admin.professeurs') }}" class="btn btn-secondary" wire:ignore>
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