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
    <!-- Informations générales -->
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="bi bi-info-circle me-2"></i>Informations du slide
        </h5>
        <div class="row">
            <div class="col-md-8">
                <div class="form-group mb-3">
                    <label for="title" class="form-label">Titre du slide *</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                           wire:model="title" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label for="order" class="form-label">Ordre d'affichage</label>
                    <input type="number" class="form-control @error('order') is-invalid @enderror"
                           wire:model="order" min="0">
                    @error('order')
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
    </div>

    <!-- Image du slide -->
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="bi bi-image me-2"></i>Image du slide
        </h5>
        @livewire('media-picker', ['fieldName' => 'media_id', 'currentMediaId' => $media_id], key('media-picker-slide-form'))
    </div>

    <!-- Bouton et lien -->
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="bi bi-mouse me-2"></i>Bouton d'action
        </h5>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="button_text" class="form-label">Texte du bouton</label>
                    <input type="text" class="form-control @error('button_text') is-invalid @enderror"
                           wire:model="button_text" placeholder="Ex: En savoir plus">
                    @error('button_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="button_link" class="form-label">Lien du bouton</label>
                            <input type="text" class="form-control @error('button_link') is-invalid @enderror"
                                   wire:model="button_link" placeholder="/page ou https://site.com">
                            <div class="form-text">Chemin relatif (ex: /professeurs) ou URL complète (ex: https://site.com)</div>
                            @error('button_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
            </div>
        </div>
    </div>

    <!-- Configuration -->
    <div class="mb-4">
        <h5 class="mb-3">
            <i class="bi bi-palette me-2"></i>Configuration visuelle
        </h5>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="background_color" class="form-label">Couleur de fond</label>
                    <input type="color" class="form-control @error('background_color') is-invalid @enderror"
                           wire:model="background_color">
                    @error('background_color')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check mb-3 d-flex align-items-center">
                    <input class="form-check-input me-2" type="checkbox" wire:model="active" id="active">
                    <label class="form-check-label" for="active">
                        Slide actif
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-success me-2" wire:loading.attr="disabled">
            <span wire:loading.remove>
                <i class="bi bi-check-circle me-2"></i>{{ $slide ? 'Mettre à jour' : 'Créer' }} le slide
            </span>
            <span wire:loading>
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Enregistrement...
            </span>
        </button>
        <a href="{{ route('admin.slides') }}" class="btn btn-secondary" wire:ignore>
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