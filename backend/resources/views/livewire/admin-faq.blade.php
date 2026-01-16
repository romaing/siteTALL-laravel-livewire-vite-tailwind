<div>

    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Gestion des Questions FAQ</h1>
            <p class="mb-0 text-muted">Administrer les questions FAQ</p>
        </div>
        <button wire:click="toggleForm" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>{{ $showForm ? 'Annuler' : 'Ajouter une question' }}
        </button>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulaire -->
    @if($showForm)
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingFaq ? 'Modifier la question' : 'Créer une nouvelle question FAQ' }}</h4>
            <form wire:submit.prevent="{{ $editingFaq ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Question</label>
                        <input type="text" wire:model="form.question" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Quelle est votre question ?">
                        @error('form.question') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icône/Emoji (optionnel)</label>
                        <div class="relative">
                            <input type="text" wire:model.live="tempIcon"
                                   value="{{ old('tempIcon', $tempIcon ?? $form['icon'] ?? '') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10"
                                   placeholder="🤸‍♀️">

                            <!-- Bouton dropdown -->
                            <button type="button"
                                    wire:click="toggleEmojiPicker"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Popup sélecteur d'emojis -->
                        @if($showEmojiPicker ?? false)
                            <div class="absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto" style="z-index: 1000;">
                                <div class="p-2">
                                    @php
                                        $popularEmojis = ['🤸‍♀️', '👫', '👗', '📅', '💰', '💃', '🕺', '🎭', '🎶', '❤️', '🎨', '📚', '🎵', '🏃‍♀️', '💡'];
                                    @endphp
                                    @foreach($popularEmojis as $emoji)
                                        <button type="button"
                                                wire:click="selectEmoji('{{ $emoji }}')"
                                                class="w-full text-left px-3 py-2 text-lg hover:bg-gray-100 rounded {{ ($tempIcon ?? $form['icon']) === $emoji ? 'bg-blue-50 text-blue-700' : '' }}">
                                            {{ $emoji }} <span class="text-xs text-gray-500 ml-2">Cliquer pour sélectionner</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ordre d'affichage</label>
                        <input type="number" wire:model="form.order" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" min="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Réponse</label>
                    <textarea wire:model="form.answer" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Votre réponse détaillée..."></textarea>
                    @error('form.answer') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.active" id="active_faq" class="rounded">
                    <label for="active_faq" class="ml-2 text-sm text-gray-700">Question active</label>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" wire:click="toggleForm" class="btn-action-secondary">Annuler</button>
                    <button type="submit" class="btn-action-primary">{{ $editingFaq ? 'Modifier' : 'Créer' }} la question</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des FAQ -->
    @unless($showForm)
        @if($faqs->count() > 0)
        <!-- Table header -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Liste des FAQ</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Question</th>
                                <th>Icône</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sortable-faqs" data-sortable="true">
                            @foreach($faqs as $faq)
                            <tr data-id="{{ $faq->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-grip-vertical text-muted sortable-handle me-3" style="cursor: grab;" title="Glisser pour réorganiser"></i>
                                        <div class="fw-bold">{{ $faq->question }}</div>
                                    </div>
                                </td>
                                <td>
                                    @if($faq->icon)
                                        <span class="fs-4">{{ $faq->icon }}</span>
                                    @else
                                        <span class="fs-4">❓</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $faq->active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $faq->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="#" wire:click="edit({{ $faq->id }})" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                        <i class="fas fa-edit"></i> Éditer
                                    </a>
                                    <button wire:click="delete({{ $faq->id }})"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette question ?')"
                                            class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer">
                {{ $faqs->links() }}
            </div>
        </div>

        <!-- Sauvegarde de l'ordre (masquée par défaut) -->
        <div class="mt-3" x-data="{ showSave: false }" x-show="showSave" x-transition>
            <div class="alert alert-info d-flex align-items-center justify-content-between">
                <div>
                    <i class="bi bi-info-circle me-2"></i>
                    L'ordre des questions FAQ a été modifié. Voulez-vous sauvegarder ces changements ?
                </div>
                <button wire:click="updatedPendingOrderData" class="btn btn-primary btn-sm">
                    <i class="bi bi-check-circle me-1"></i>Sauvegarder l'ordre
                </button>
            </div>
        </div>

        <!-- Input caché pour la communication JavaScript -> Livewire -->
        <input type="hidden" wire:model.live="pendingOrderData" id="pending-order-data-faq">

        <!-- JavaScript pour le drag & drop -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔧 Chargement drag & drop FAQ...');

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
                const sortableElement = document.getElementById('sortable-faqs');
                console.log('🔍 Élément sortable FAQ trouvé:', !!sortableElement);

                if (sortableElement && typeof Sortable !== 'undefined') {
                    console.log('✅ Initialisation SortableJS pour FAQ...');
                    Sortable.create(sortableElement, {
                        handle: '.sortable-handle',
                        animation: 150,
                        onStart: function(evt) {
                            console.log('🎯 Drag FAQ started');
                        },
                        onEnd: function(evt) {
                            console.log('🎯 Drag FAQ ended, updating order...');

                            // Afficher le bouton de sauvegarde
                            const saveAlert = document.querySelector('[x-data*="showSave"]');
                            if (saveAlert && saveAlert.__x) {
                                saveAlert.__x.$data.showSave = true;
                            }

                            // Mettre à jour l'ordre dans la base de données
                            const orderData = [];
                            const rows = sortableElement.querySelectorAll('tr[data-id]');

                            rows.forEach((row, index) => {
                                const faqId = row.getAttribute('data-id');
                                orderData.push({
                                    id: faqId,
                                    order: index
                                });
                            });

                            console.log('📤 Sending FAQ order data:', orderData);

                            // Envoyer les données à Livewire
                            const pendingInput = document.getElementById('pending-order-data-faq');
                            if (pendingInput) {
                                pendingInput.value = JSON.stringify(orderData);
                                pendingInput.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        }
                    });
                    console.log('✅ Drag & drop FAQ initialisé avec succès');
                } else {
                    console.error('❌ Impossible d\'initialiser drag & drop FAQ');
                    if (!sortableElement) console.error('❌ Élément #sortable-faqs non trouvé');
                    if (typeof Sortable === 'undefined') console.error('❌ SortableJS non chargé');
                }
            }
        });
        </script>
        @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">❓</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune question FAQ</h3>
            <p class="text-gray-600 mb-6">Commencez par créer votre première question fréquemment posée.</p>
            <button wire:click="toggleForm" class="btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Créer la première question
            </button>
        </div>
        @endif
    @endunless

    <!-- JavaScript pour le Drag & Drop -->
    <script>
        let draggedElement = null;
        let placeholder = null;

        function initDragDrop() {
            const list = document.getElementById('faqs-list');
            if (!list) return;

            list.addEventListener('mousedown', handleMouseDown);
            list.addEventListener('mousemove', handleMouseMove);
            list.addEventListener('mouseup', handleMouseUp);

            list.addEventListener('dragstart', (e) => e.preventDefault());
        }

        function handleMouseDown(e) {
            const handle = e.target.closest('.drag-handle');
            if (!handle) return;

            e.preventDefault();

            draggedElement = handle.closest('.faq-item');
            if (!draggedElement) return;

            placeholder = document.createElement('div');
            placeholder.className = 'faq-placeholder bg-gray-200 border-2 border-dashed border-gray-400 rounded-lg p-8 text-center text-gray-500';
            placeholder.innerHTML = 'Déposez ici';

            draggedElement.classList.add('dragging');
            draggedElement.style.opacity = '0.5';
            draggedElement.style.transform = 'rotate(2deg)';
            draggedElement.style.zIndex = '1000';

            draggedElement.parentNode.insertBefore(placeholder, draggedElement.nextSibling);
        }

        function handleMouseMove(e) {
            if (!draggedElement) return;

            const items = Array.from(document.querySelectorAll('.faq-item')).filter(item =>
                !item.classList.contains('faq-placeholder') &&
                item !== draggedElement
            );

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

                document.getElementById('faqs-list').insertBefore(placeholder, isAbove ? closestItem : closestItem.nextSibling);
            }
        }

        function handleMouseUp(e) {
            if (!draggedElement || !placeholder) return;

            placeholder.parentNode.insertBefore(draggedElement, placeholder);
            placeholder.remove();

            draggedElement.classList.remove('dragging');
            draggedElement.style.opacity = '';
            draggedElement.style.transform = '';
            draggedElement.style.zIndex = '';

            updateOrderNumbers();
            saveOrder();

            draggedElement = null;
            placeholder = null;
        }

        function updateOrderNumbers() {
            const orderElements = document.querySelectorAll('.faq-order');
            orderElements.forEach((el, index) => {
                el.textContent = index + 1;
            });
        }

        function saveOrder() {
            const list = document.getElementById('faqs-list');
            if (!list) return;

            const items = Array.from(list.children).filter(item =>
                item.classList.contains('faq-item')
            );

            const orderData = items.map((item, index) => ({
                id: parseInt(item.dataset.id),
                order: index
            }));

            const hiddenInput = document.getElementById('pending-order-data-faq');
            if (hiddenInput) {
                hiddenInput.value = JSON.stringify(orderData);
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initDragDrop, 500);

            // Attacher des listeners aux boutons de modification
            setTimeout(() => {
                attachEditListeners();
            }, 100);

            // Déboguer les changements du champ emoji
            const emojiInput = document.querySelector('input[wire\\:model\\.live="tempIcon"]');
            if (emojiInput) {

                observer.observe(emojiInput, { attributes: true, attributeFilter: ['value'] });
            }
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
            const form = document.querySelector('form.space-y-4');
            if (form && form.offsetParent !== null) {
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            } else {
                // Réessayer dans 200ms au cas où
                setTimeout(scrollToForm, 200);
            }
        }
    </script>

    <style>
        .faq-item.dragging {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .faq-placeholder {
            transition: all 0.2s ease;
        }

        .drag-handle:hover {
            color: #2563eb;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</div>
