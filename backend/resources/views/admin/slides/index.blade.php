@extends('layouts.admin')

@section('page-title', 'Gestion des Slides')

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Gestion des Slides</h1>
        <p class="mb-0 text-muted">Administrer les slides du carrousel</p>
    </div>
    <a href="{{ route('admin.slides.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajouter un slide
    </a>
</div>

<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Liste des slides</h6>
    </div>

    @if($slides->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Ordre</th>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
                <tbody id="sortable-slides">
                    @forelse($slides as $slide)
                        <tr data-id="{{ $slide->id }}">
                            <td>
                                <i class="bi bi-grip-vertical text-muted sortable-handle" style="cursor: grab;"></i>
                                <span class="ms-2">{{ $slide->order ?? $loop->iteration }}</span>
                            </td>
                             <td>
                                 @if($slide->image_url)
                                     <img src="{{ asset('storage' . $slide->image_url) }}" alt="{{ $slide->title }}" class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                 @else
                                     <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 40px;">
                                         <i class="bi bi-image text-muted"></i>
                                     </div>
                                 @endif
                             </td>
                             <td>{{ $slide->title }}</td>
                             <td>
                                 @if($slide->active)
                                     <span class="badge bg-success">Actif</span>
                                 @else
                                     <span class="badge bg-danger">Inactif</span>
                                 @endif
                             </td>
                            <td>
                                <a href="{{ route('admin.slides.edit', $slide) }}" class="btn btn-outline-primary btn-sm" title="Modifier ce slide">
                                    <i class="bi bi-pencil me-1"></i>Éditer
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $slides->links() }}
        </div>
    @else
        <div class="text-center py-4">
            <p>Aucun slide trouvé</p>
            <a href="{{ route('admin.slides.create') }}" class="btn btn-primary">Créer le premier slide</a>
        </div>
    @endif
</div>

<!-- JavaScript pour le drag & drop -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
console.log('🚀 Script slides chargé');

// Test immédiat pour voir si les éléments existent
const testElement = document.getElementById('sortable-slides');
console.log('🔍 Test immédiat - sortable-slides trouvé:', !!testElement);

document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 DOMContentLoaded - Initialisation drag & drop slides...');

    const sortableSlides = document.getElementById('sortable-slides');
    console.log('🔍 Élément sortable trouvé:', !!sortableSlides);
    console.log('🔍 SortableJS chargé:', typeof Sortable !== 'undefined');

    if (sortableSlides && typeof Sortable !== 'undefined') {
        console.log('✅ Création instance Sortable...');

        Sortable.create(sortableSlides, {
            handle: '.sortable-handle',
            animation: 150,
            onStart: function(evt) {
                console.log('🎯 Drag started:', evt.item);
            },
            onEnd: function(evt) {
                console.log('🎯 Drag ended, updating order...');
                updateSlideOrder();
            }
        });

        console.log('✅ Drag & drop initialisé avec succès');
    } else {
        console.error('❌ Impossible d\'initialiser drag & drop');
        if (!sortableSlides) console.error('❌ Élément #sortable-slides non trouvé');
        if (typeof Sortable === 'undefined') console.error('❌ SortableJS non chargé');
    }

    function updateSlideOrder() {
        const slides = document.querySelectorAll('#sortable-slides tr');
        const orderData = [];

        console.log('📝 Mise à jour ordre slides, éléments trouvés:', slides.length);

        slides.forEach((slide, index) => {
            const slideId = slide.getAttribute('data-id');
            console.log('📝 Slide', index + 1, '- ID:', slideId);

            if (slideId) {
                orderData.push({
                    id: slideId,
                    order: index + 1
                });

                // Update the order number display
                const orderSpan = slide.querySelector('td:first-child span');
                if (orderSpan) {
                    orderSpan.textContent = index + 1;
                }
            }
        });

        console.log('📤 Envoi données ordre:', orderData);

        // Send to server
        fetch('/admin/slides/update-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ order: orderData })
        })
        .then(response => {
            console.log('📡 Réponse serveur:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📡 Données réponse:', data);
            if (data.success) {
                console.log('✅ Ordre des slides mis à jour avec succès');
            } else {
                console.error('❌ Erreur lors de la mise à jour de l\'ordre');
            }
        })
        .catch(error => {
            console.error('❌ Erreur réseau:', error);
        });
    }
});
</script>
@endpush
@endsection