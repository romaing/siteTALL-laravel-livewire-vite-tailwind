@extends('layouts.admin')

@section('page-title', 'Ajouter des Médias')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Ajouter des Médias</h1>
        <p class="mb-0 text-muted">Téléchargez de nouvelles images dans votre bibliothèque</p>
    </div>
    <a href="{{ route('admin.media') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Retour à la bibliothèque
    </a>
</div>

<!-- Upload Forms -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">
            <i class="bi bi-upload me-2"></i>Ajouter des médias
        </h5>
    </div>
    <div class="card-body">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="uploadTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $errors->has('files') || $errors->has('collection') && !request('image_url') ? 'active' : '' }}"
                        id="files-tab" data-bs-toggle="tab" data-bs-target="#files" type="button" role="tab">
                    <i class="bi bi-folder me-2"></i>Fichiers du disque
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $errors->has('image_url') || $errors->has('name') || (request('image_url') && $errors->any()) ? 'active' : '' }}"
                        id="url-tab" data-bs-toggle="tab" data-bs-target="#url" type="button" role="tab">
                    <i class="bi bi-globe me-2"></i>Depuis Internet
                </button>
            </li>
        </ul>

        <!-- Tab content -->
        <div class="tab-content mt-4" id="uploadTabsContent">
            <!-- Upload depuis fichiers -->
            <div class="tab-pane fade {{ $errors->has('files') || $errors->has('collection') && !request('image_url') ? 'show active' : '' }}"
                 id="files" role="tabpanel">
                <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="files" class="form-label">Sélectionner des fichiers *</label>
                        <input type="file" class="form-control @error('files') is-invalid @enderror"
                               id="files" name="files[]" multiple accept="image/*" required>
                        <div class="form-text">
                            Formats acceptés : JPEG, PNG, GIF, SVG. Taille maximale : 2MB par fichier.
                        </div>
                        @error('files')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="collection" class="form-label">Collection</label>
                        <input type="text" class="form-control @error('collection') is-invalid @enderror"
                               id="collection" name="collection" value="{{ old('collection') }}"
                               placeholder="Général, Images, Professeurs, etc." list="collections-list">
                        <datalist id="collections-list">
                            <option value="Général">
                            <option value="Images">
                            <option value="Professeurs">
                            <option value="Danses">
                            <option value="Stages">
                            <option value="Slides">
                        </datalist>
                        <div class="form-text">
                            Organisez vos images par collection. Tapez un nom existant ou créez-en un nouveau.
                        </div>
                        @error('collection')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-2"></i>Télécharger les fichiers
                        </button>
                    </div>
                </form>
            </div>

            <!-- Upload depuis URL -->
            <div class="tab-pane fade {{ $errors->has('image_url') || $errors->has('name') || (request('image_url') && $errors->any()) ? 'show active' : '' }}"
                 id="url" role="tabpanel">
                <form action="{{ route('admin.media.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="image_url" class="form-label">URL de l'image *</label>
                        <input type="url" class="form-control @error('image_url') is-invalid @enderror"
                               id="image_url" name="image_url" value="{{ old('image_url') }}" placeholder="https://exemple.com/image.jpg" required>
                        <div class="form-text">
                            Entrez l'URL complète d'une image accessible sur Internet.
                        </div>
                        @error('image_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nom de l'image *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" placeholder="Nom descriptif de l'image" required>
                        <div class="form-text">
                            Donnez un nom descriptif à votre image pour une meilleure organisation.
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="collection" class="form-label">Collection</label>
                        <input type="text" class="form-control @error('collection') is-invalid @enderror"
                               id="collection_url" name="collection" value="{{ old('collection') }}"
                               placeholder="Général, Images, Professeurs, etc." list="collections-list-url">
                        <datalist id="collections-list-url">
                            <option value="Général">
                            <option value="Images">
                            <option value="Professeurs">
                            <option value="Danses">
                            <option value="Stages">
                            <option value="Slides">
                        </datalist>
                        <div class="form-text">
                            Organisez vos images par collection. Tapez un nom existant ou créez-en un nouveau.
                        </div>
                        @error('collection')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-cloud-download me-2"></i>Télécharger depuis Internet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Conseils d'optimisation -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Conseils d'optimisation</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="bi bi-folder me-2"></i>Fichiers locaux</h6>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Utilisez des images de haute qualité (au minimum 800x600px)</small>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Optimisez la taille des fichiers (idéalement < 500KB)</small>
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Nommez vos fichiers de manière descriptive</small>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-globe me-2"></i>Images depuis Internet</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Vérifiez que l'URL est accessible et publique</small>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Préférez des images de bonne qualité</small>
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Utilisez les collections pour organiser vos médias</small>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection