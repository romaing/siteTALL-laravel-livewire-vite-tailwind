<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Slides du Slider Hero</h3>
            <button wire:click="toggleForm" class="btn-primary">
                {{ $showForm ? 'Annuler' : 'Ajouter un slide' }}
            </button>
        </div>
        <p class="text-sm text-gray-600 mt-2">Créez et gérez les slides qui apparaissent sur la page d'accueil</p>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <!-- Formulaire -->
    @if($showForm)
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingSlide ? 'Modifier la slide' : 'Nouveau slide' }}</h4>
            <form wire:submit.prevent="{{ $editingSlide ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre du slide</label>
                        <input type="text" wire:model="form.title" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Maîtrisez le Rock">
                        @error('form.title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Badge (optionnel)</label>
                        <input type="text" wire:model="form.badge" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rock Français">
                    </div>
                    <div>
                        @livewire('media-picker', [
                            'fieldName' => 'image',
                            'currentMediaId' => $selectedMediaId
                        ], key('media-picker'))
                        @error('form.image_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Couleur de fond (CSS)</label>
                        <input type="text" wire:model="form.background_color" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="linear-gradient(135deg, #667eea 0%, #764ba2 100%)">
                        @error('form.background_color') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Texte du bouton</label>
                        <input type="text" wire:model="form.button_text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="En savoir plus">
                        @error('form.button_text') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lien du bouton</label>
                        <input type="text" wire:model="form.button_link" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="/danses/rock">
                        @error('form.button_link') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ordre d'affichage</label>
                        <input type="number" wire:model="form.order" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" min="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="form.description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Découvrez la joie du rock français..."></textarea>
                    @error('form.description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.active" id="active_slide" class="rounded">
                    <label for="active_slide" class="ml-2 text-sm text-gray-700">Slide actif</label>
                </div>
                <div class="flex justify-end gap-4 mt-6">
                    <button type="button" wire:click="toggleForm" class="btn-action-secondary">Annuler</button>
                    <button type="submit" class="btn-action-primary">{{ $editingSlide ? 'Modifier' : 'Créer' }} le slide</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des slides -->
    @unless($showForm)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Slides existants</h3>
        </div>

        <!-- Input caché pour la communication JavaScript -> Livewire -->
        <input type="hidden" wire:model.live="pendingOrderData" id="pending-order-data">

        @if($slides->count() > 0)
        <div class="sortable-list space-y-3" id="slides-list">
            @foreach($slides as $slide)
            <div class="slide-item bg-white p-6 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow" data-id="{{ $slide->id }}">
                <div class="flex items-center justify-between">
                    <!-- Drag Handle -->
                    <div class="drag-handle cursor-move mr-4 p-2 rounded hover:bg-gray-100 text-gray-400 hover:text-gray-600" title="Glisser pour réorganiser">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center gap-4">
                            <div class="w-48 h-32 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                                @if($slide->image_url)
                                    <img src="{{ asset('storage/' . $slide->image_url) }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">{{ $slide->title }}</h4>
                                @if($slide->badge)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mt-1">{{ $slide->badge }}</span>
                                @endif
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($slide->description, 100) }}</p>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="text-xs text-gray-500">Position: <span class="slide-order">{{ $slide->order + 1 }}</span></span>
                                    <span class="text-xs {{ $slide->active ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $slide->active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center gap-2 ml-4">


                        <!-- Boutons d'action -->
                        <button wire:click="edit({{ $slide->id }})" class="btn-icon-primary" title="Modifier">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $slide->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce slide ?')" class="btn-icon-danger" title="Supprimer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">🎭</div>
            <h3 class="text-xl font-semibold mb-2">Aucun slide créé</h3>
            <p class="text-gray-600 mb-4">Créez votre premier slide pour le slider de la page d'accueil</p>
            <button wire:click="toggleForm" class="btn-primary">
                Créer le premier slide
            </button>
        </div>
        @endif

        <!-- Message d'aide pour le drag & drop -->
        @if($slides->count() > 1)
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-800 font-medium">Glissez-déposez pour réorganiser</p>
                        <p class="text-xs text-blue-600 mt-1">Cliquez et maintenez sur l'icône ⠿ pour déplacer les slides</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endunless

    <!-- JavaScript pour le Drag & Drop -->
    <script>
        let draggedElement = null;
        let placeholder = null;

        function initDragDrop() {
            const list = document.getElementById('slides-list');
            if (!list) {
                return;
            }

            // Attacher les événements
            list.addEventListener('mousedown', handleMouseDown);
            list.addEventListener('mousemove', handleMouseMove);
            list.addEventListener('mouseup', handleMouseUp);

            // Prévention du drag natif
            list.addEventListener('dragstart', (e) => e.preventDefault());
        }

        function handleMouseDown(e) {
            const handle = e.target.closest('.drag-handle');
            if (!handle) return;

            e.preventDefault();

            draggedElement = handle.closest('.slide-item');
            if (!draggedElement) return;

            // Créer un placeholder
            placeholder = document.createElement('div');
            placeholder.className = 'slide-placeholder bg-gray-200 border-2 border-dashed border-gray-400 rounded-lg p-8 text-center text-gray-500';
            placeholder.innerHTML = 'Déposez ici';

            // Styles pour l'élément dragged
            draggedElement.classList.add('dragging');
            draggedElement.style.opacity = '0.5';
            draggedElement.style.transform = 'rotate(2deg)';
            draggedElement.style.zIndex = '1000';

            // Insérer le placeholder
            draggedElement.parentNode.insertBefore(placeholder, draggedElement.nextSibling);
        }

        function handleMouseMove(e) {
            if (!draggedElement) return;

            const list = document.getElementById('slides-list');
            const items = Array.from(list.children).filter(item =>
                !item.classList.contains('slide-placeholder') &&
                item !== draggedElement
            );

            // Trouver l'élément le plus proche
            let closestItem = null;
            let closestDistance = Infinity;

            items.forEach(item => {
                const rect = item.getBoundingClientRect();
                const centerY = rect.top + rect.height / 2;
                const distance = Math.abs(e.clientY - centerY);

                if (distance < closestDistance) {
                    closestDistance = distance;
                    closestItem = item;
                }
            });

            if (closestItem) {
                const rect = closestItem.getBoundingClientRect();
                const isAbove = e.clientY < rect.top + rect.height / 2;

                if (isAbove) {
                    list.insertBefore(placeholder, closestItem);
                } else {
                    list.insertBefore(placeholder, closestItem.nextSibling);
                }
            }
        }

        function handleMouseUp(e) {
            if (!draggedElement || !placeholder) return;

            // Insérer l'élément à la position du placeholder
            placeholder.parentNode.insertBefore(draggedElement, placeholder);

            // Nettoyer
            placeholder.remove();
            draggedElement.classList.remove('dragging');
            draggedElement.style.opacity = '';
            draggedElement.style.transform = '';
            draggedElement.style.zIndex = '';

            // Mettre à jour les numéros et sauvegarder
            updateOrderNumbers();
            saveOrder();

            draggedElement = null;
            placeholder = null;
        }

        function updateOrderNumbers() {
            const orderElements = document.querySelectorAll('.slide-order');
            orderElements.forEach((el, index) => {
                el.textContent = index + 1;
            });
        }

        function saveOrder() {
            const list = document.getElementById('slides-list');
            if (!list) return;

            const items = Array.from(list.children).filter(item =>
                item.classList.contains('slide-item')
            );

            const orderData = items.map((item, index) => ({
                id: parseInt(item.dataset.id),
                order: index
            }));

            // Utiliser le champ caché wire:model.live pour déclencher la mise à jour
            const hiddenInput = document.getElementById('pending-order-data');
            if (hiddenInput) {
                hiddenInput.value = JSON.stringify(orderData);
                // Déclencher l'événement change pour Livewire
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initDragDrop, 500);
        });

        // Attacher un listener aux boutons "Modifier"
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initDragDrop, 500);

            // Attacher des listeners aux boutons de modification
            setTimeout(() => {
                attachEditListeners();
            }, 100);
        });

        function attachEditListeners() {
            const editButtons = document.querySelectorAll('button[wire\\:click*="edit"]');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Attendre que Livewire mette à jour le DOM
                    setTimeout(() => {
                        scrollToForm();
                    }, 300);
                });
            });
        }

        function scrollToForm() {
            const form = document.querySelector('form');
            if (form && form.offsetParent !== null) {
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                // Réessayer dans 200ms au cas où
                setTimeout(scrollToForm, 200);
            }
        }

        document.addEventListener('livewire:updated', function() {
            setTimeout(() => {
                updateOrderNumbers();
            }, 100);
        });
    </script>

    <style>
        .slide-item.dragging {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .slide-placeholder {
            transition: all 0.2s ease;
        }

        .drag-handle:hover {
            color: #2563eb;
        }
    </style>
</div>
