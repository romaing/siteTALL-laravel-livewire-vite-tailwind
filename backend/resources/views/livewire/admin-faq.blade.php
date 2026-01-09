<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Questions FAQ</h3>
            <button wire:click="toggleForm" class="btn-primary">
                {{ $showForm ? 'Annuler' : 'Ajouter une question' }}
            </button>
        </div>
        <p class="text-sm text-gray-600 mt-2">Créez et gérez les questions fréquemment posées</p>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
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
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Questions FAQ existantes</h3>
            @if($faqs->count() > 1)
                <button wire:click="updatedPendingOrderData" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                    Sauvegarder l'ordre
                </button>
            @endif
        </div>

        <!-- Input caché pour la communication JavaScript -> Livewire -->
        <input type="hidden" wire:model.live="pendingOrderData" id="pending-order-data-faq">

        @if($faqs->count() > 0)
        <div class="sortable-list space-y-3 p-6" id="faqs-list">
            @foreach($faqs as $faq)
            <div class="faq-item bg-white p-6 rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow" data-id="{{ $faq->id }}">
                <div class="flex items-start justify-between">
                    <!-- Drag Handle -->
                    <div class="drag-handle cursor-move mr-4 p-2 rounded hover:bg-gray-100 text-gray-400 hover:text-gray-600" title="Glisser pour réorganiser">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                @if($faq->icon)
                                    <span class="text-2xl">{{ $faq->icon }}</span>
                                @else
                                    <span class="text-2xl">❓</span>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-900">{{ $faq->question }}</h4>
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit($faq->answer, 150) }}</p>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="text-xs text-gray-500">Position: <span class="faq-order">{{ $faq->order + 1 }}</span></span>
                                    <span class="text-xs {{ $faq->active ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $faq->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center gap-2 ml-4">
                        <button wire:click="toggleActive({{ $faq->id }})"
                                class="p-2 {{ $faq->active ? 'text-green-600 hover:bg-green-50' : 'text-red-600 hover:bg-red-50' }} rounded-md transition-colors"
                                title="{{ $faq->active ? 'Désactiver' : 'Activer' }}">
                            <i class="fas {{ $faq->active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                        </button>

                        <button wire:click="edit({{ $faq->id }})" class="btn-icon-primary" title="Modifier">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>

                        <button wire:click="delete({{ $faq->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette question FAQ ?')" class="btn-icon-danger" title="Supprimer">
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
            <div class="text-6xl mb-4">❓</div>
            <h3 class="text-xl font-semibold mb-2">Aucune question FAQ</h3>
            <p class="text-gray-600 mb-4">Créez votre première question fréquemment posée</p>
            <button wire:click="toggleForm" class="btn-primary">
                Créer la première question
            </button>
        </div>
        @endif
    </div>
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
