@extends('layouts.admin')

@section('page-title', $config['title'])

@section('content')
<!-- Page Header -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">{{ $config['title'] }}</h1>
        <p class="mb-0 text-muted">{{ $config['description'] }}</p>
    </div>
    <a href="{{ route('admin.' . $config['route'] . '.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>{{ $config['add_button'] }}
    </a>
</div>

<!-- Liste des éléments -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">{{ $config['table_title'] }}</h6>
    </div>

    @if($items->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    @if($config['route_name'] === 'slides')
                        <th>Slide</th>
                        <th>Bouton</th>
                        <th>Lien</th>
                        <th>Ordre</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    @else
                        @foreach($config['columns'] as $column)
                            <th>{{ $column['label'] }}</th>
                        @endforeach
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
                <tbody id="sortable-{{ $config['route_name'] }}" @if($config['route_name'] === 'slides') data-sortable="true" @endif>
                    @forelse($items as $item)
                        <tr data-id="{{ $item->id }}">
                            @if($config['route_name'] === 'slides')
                                <!-- Version slides : colonnes séparées -->
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-grip-vertical text-muted sortable-handle me-3" style="cursor: grab;" title="Glisser pour réorganiser"></i>
                                        @if($item->media)
                                            <img src="{{ $item->media->url }}" alt="Slide" class="rounded-circle me-2" style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="fw-medium">{{ $item->title }}</div>
                                    </div>
                                </td>
                                <td class="align-middle text-center">{{ $item->button_text ?: '-' }}</td>
                                <td class="align-middle text-center">{{ $item->button_link ?: '-' }}</td>
                                <td class="align-middle text-center">{{ $item->order }}</td>
                                <td class="align-middle text-center">
                                    @if($item->active)
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <a href="{{ route('admin.' . $config['route'] . '.edit', $item) }}" class="btn btn-outline-primary btn-sm me-1" title="Modifier">
                                        <i class="bi bi-pencil me-1"></i>Éditer
                                    </a>
                                    <form action="{{ route('admin.' . $config['route'] . '.destroy', $item) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        @php $confirmMessage = str_replace("'", "\\'", $config['delete_confirm']); @endphp
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ $confirmMessage }}')" title="Supprimer">
                                            <i class="bi bi-trash me-1"></i>Supprimer
                                        </button>
                                    </form>
                                </td>
                            @else
                                @foreach($config['columns'] as $column)
                                    <td>
                                        @if(isset($column['image']) && $column['image'])
                                            @if(isset($column['format']) && $column['format'] === 'image_only')
                                                @if($item->media)
                                                    <img src="{{ $item->media->url }}" alt="Photo" class="rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                        <i class="fas fa-user text-muted"></i>
                                                    </div>
                                                @endif
                                            @else
                                                @if($item->media)
                                                    <img src="{{ $item->media->url }}" alt="Photo" class="rounded me-2" style="width: 50px; height: 35px; object-fit: cover;">
                                                @endif
                                                <div class="fw-medium d-inline">{{ $item->{$column['field']} }}</div>
                                            @endif
                                        @else
                                        @if(isset($column['field']))
                                            @if(isset($column['format']))
                                                @if($column['format'] === 'currency')
                                                    {{ number_format($item->{$column['field']}, 2) }} €
                                                @elseif($column['format'] === 'date')
                                                    {{ \Carbon\Carbon::parse($item->{$column['field']})->format('d/m/Y') }}
                                                @elseif($column['format'] === 'date_range')
                                                    {{ \Carbon\Carbon::parse($item->{$column['field']})->format('d/m/Y') }} -
                                                    {{ \Carbon\Carbon::parse($item->{$column['field'] . '_fin'})->format('d/m/Y') }}
                                                @elseif($column['format'] === 'array')
                                                    @if($item->{$column['field']})
                                                        {{ implode(', ', array_map('ucfirst', $item->{$column['field']})) }}
                                                    @else
                                                        -
                                                    @endif
                                                @elseif($column['format'] === 'status')
                                                    @if($item->{$column['field']} === 'ouvert')
                                                        <span class="badge bg-success">Ouvert</span>
                                                    @elseif($item->{$column['field']} === 'complet')
                                                        <span class="badge bg-warning">Complet</span>
                                                    @elseif($item->{$column['field']} === 'annule')
                                                        <span class="badge bg-danger">Annulé</span>
                                                    @elseif($item->{$column['field']} === true)
                                                        <span class="badge bg-success text-white">✓ Actif</span>
                                                    @elseif($item->{$column['field']} === false)
                                                        <span class="badge bg-danger text-white">✗ Inactif</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $item->{$column['field']})) }}</span>
                                                    @endif
                                                @elseif($column['format'] === 'name')
                                                    <div class="fw-bold">{{ $item->prenom }} {{ $item->nom }}</div>
                                                @else
                                                    {{ $item->{$column['field']} ?: '-' }}
                                                @endif
                                            @else
                                                {{ $item->{$column['field']} ?: '-' }}
                                            @endif
                                        @endif
                                     @endif
                                 </td>
                               @endforeach
                             <td>
                                 @if(isset($config['show_route']))
                                     <a href="{{ route('admin.' . $config['route'] . '.show', $item) }}" class="btn btn-outline-info btn-sm me-1" title="Voir les détails">
                                         <i class="bi bi-eye me-1"></i>Voir
                                     </a>
                                 @endif
                                 <a href="{{ route('admin.' . $config['route'] . '.edit', $item) }}" class="btn btn-outline-primary btn-sm me-1" title="Modifier">
                                     <i class="bi bi-pencil me-1"></i>Éditer
                                 </a>
                                 <form action="{{ route('admin.' . $config['route'] . '.destroy', $item) }}" method="POST" style="display: inline;">
                                     @csrf
                                     @method('DELETE')
                                     @php $confirmMessage = str_replace("'", "\\'", $config['delete_confirm']); @endphp
                                     <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ $confirmMessage }}')" title="Supprimer">
                                         <i class="bi bi-trash me-1"></i>Supprimer
                                     </button>
                                 </form>
                             </td>
                             @endif
                        </tr>
                    @empty
                         <tr>
                             <td colspan="{{ $config['route_name'] === 'slides' ? 6 : count($config['columns']) + 1 }}" class="text-center py-5">
                                <i class="bi {{ $config['empty_icon'] }}" style="font-size: 3rem; color: #ccc;"></i>
                                <h5 class="mt-3">{{ $config['empty_title'] }}</h5>
                                <p class="text-muted">{{ $config['empty_description'] }}</p>
                                <a href="{{ route('admin.' . $config['route'] . '.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>{{ $config['add_button'] }}
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $items->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi {{ $config['empty_icon'] }}" style="font-size: 3rem; color: #ccc;"></i>
            <h5 class="mt-3">{{ $config['empty_title'] }}</h5>
            <p class="text-muted">{{ $config['empty_description'] }}</p>
            <a href="{{ route('admin.' . $config['route'] . '.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>{{ $config['add_button'] }}
            </a>
        </div>
    @endif
</div>
@endsection

@if($config['route_name'] === 'slides')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Chargement drag & drop slides...');

    // Attendre que SortableJS soit chargé
    if (typeof Sortable === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js';
        script.onload = function() {
            initSortable();
        };
        document.head.appendChild(script);
    } else {
        initSortable();
    }

    function initSortable() {
        const sortableElement = document.getElementById('sortable-slides');
        console.log('🔍 Élément sortable trouvé:', !!sortableElement);

        if (sortableElement && typeof Sortable !== 'undefined') {
            console.log('✅ Initialisation SortableJS...');
            Sortable.create(sortableElement, {
                handle: '.sortable-handle',
                animation: 150,
                onStart: function(evt) {
                    console.log('🎯 Drag started');
                },
                onEnd: function(evt) {
                    console.log('🎯 Drag ended, updating order...');

                    // Mettre à jour l'ordre dans la base de données
                    const orderData = [];
                    const rows = sortableElement.querySelectorAll('tr[data-id]');

                    rows.forEach((row, index) => {
                        const slideId = row.getAttribute('data-id');
                        orderData.push({
                            id: slideId,
                            order: index + 1
                        });
                    });

                    console.log('📤 Sending order data:', orderData);

                    // Envoyer la requête AJAX pour mettre à jour l'ordre
                    fetch('{{ route("admin.slides.update-order") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({ order: orderData })
                    })
                    .then(response => {
                        console.log('📥 Response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('📥 Response data:', data);
                        if (data.success) {
                            console.log('✅ Order updated successfully');
                            // La page se recharge automatiquement via Livewire ou on peut mettre à jour localement
                            location.reload();
                        } else {
                            console.error('❌ Order update failed');
                        }
                    })
                    .catch(error => {
                        console.error('❌ Error updating order:', error);
                        location.reload();
                    });
                }
            });
            console.log('✅ Drag & drop initialisé avec succès');
        } else {
            console.error('❌ Impossible d\'initialiser drag & drop');
            if (!sortableElement) console.error('❌ Élément #sortable-slides non trouvé');
            if (typeof Sortable === 'undefined') console.error('❌ SortableJS non chargé');
        }
    }
});
</script>
@endif