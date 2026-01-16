<div>
    <!-- Media Picker Button -->
    <div class="mb-3">

        @if($selectedMedia)
            <!-- Selected Media Display -->
            <div class="d-flex align-items-center p-3 border rounded bg-light">
                <div class="flex-shrink-0 me-3">
                    <img src="{{ $selectedMedia->url }}" alt="{{ $selectedMedia->name }}" class="rounded" style="width: 64px; height: 64px; object-fit: cover;">
                </div>
                <div class="flex-grow-1">
                    <p class="mb-1 fw-medium">{{ $selectedMedia->name }}</p>
                    <small class="text-muted">{{ number_format($selectedMedia->file_size / 1024, 1) }} KB</small>
                </div>
                <div class="ms-3">
                    <button wire:click="openModal({{ $selectedMedia->id }})" type="button" class="btn btn-sm btn-outline-primary me-2">
                        <i class="bi bi-pencil me-1"></i>Changer
                    </button>
                    <button wire:click="removeSelection" type="button" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>Supprimer
                    </button>
                </div>
            </div>
        @else
            <!-- No Media Selected -->
            <div class="border border-2 border-dashed border-secondary rounded p-4 text-center">
                <div class="text-secondary mb-3">
                    <i class="bi bi-image display-4"></i>
                </div>
                <p class="text-muted mb-3">Aucune image sélectionnée</p>
                <button wire:click="openModal" type="button" class="btn btn-primary">
                    <i class="bi bi-folder2-open me-2"></i>Parcourir la bibliothèque
                </button>
            </div>
        @endif
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);" wire:click="closeModal">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content" wire:click.stop>
                    <div class="modal-header">
                        <h5 class="modal-title">Sélectionner une image</h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body">
                        @if($media->count() > 0)
                            <div class="row g-3" style="max-height: 400px; overflow-y: auto;">
                                @foreach($media as $item)
                                    <div class="col-md-2 col-sm-4 col-6">
                                        <div class="card h-100 cursor-pointer border-{{ $selectedMedia && $selectedMedia->id == $item->id ? 'primary' : 'light' }}"
                                             wire:click="selectMedia({{ $item->id }})"
                                             style="cursor: pointer;">
                                            <div class="ratio ratio-1x1">
                                                <img src="{{ $item->url }}" alt="{{ $item->name }}" class="card-img-top object-fit-cover">
                                                @if($selectedMedia && $selectedMedia->id == $item->id)
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                        <i class="bi bi-check-circle-fill text-primary display-6"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="card-body p-2">
                                                <p class="card-text small text-center mb-0" title="{{ $item->name }}">
                                                    {{ Str::limit($item->name, 15) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Indicateur du nombre d'images -->
                            <div class="mt-4 text-center">
                                <small class="text-muted">
                                    {{ $media->count() }} images disponibles dans la bibliothèque
                                </small>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-image text-secondary display-1 mb-3"></i>
                                <p class="text-muted">Aucune image dans la bibliothèque</p>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </button>
                        <button type="button" class="btn btn-primary" wire:click="closeModal">
                            <i class="bi bi-check-circle me-2"></i>Terminer la sélection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
