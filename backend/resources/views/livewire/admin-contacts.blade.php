<div class="admin-contacts-wrapper">
    <!-- Header with Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total messages</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Non lus</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['unread'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Lus</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['read'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aujourd'hui</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Message::whereDate('created_at', today())->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 sm:mb-0">Messages de contact</h3>

                <!-- Filters -->
                <div class="flex space-x-2">
                    <button wire:click="$set('filter', 'all')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'all' ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Tous ({{ $stats['total'] }})
                    </button>
                    <button wire:click="$set('filter', 'unread')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'unread' ? 'bg-red-100 text-red-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Non lus ({{ $stats['unread'] }})
                    </button>
                    <button wire:click="$set('filter', 'read')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'read' ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Lus ({{ $stats['read'] }})
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Actions -->
        @if(count($selectedMessages) > 0)
        <div class="p-4 bg-blue-50 border-t border-blue-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-blue-700 font-medium">
                    {{ count($selectedMessages) }} message(s) sélectionné(s)
                </span>
                <div class="flex space-x-2">
                    <button wire:click="markSelectedAsRead"
                            class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                        Marquer comme lus
                    </button>
                    <button wire:click="markSelectedAsUnread"
                            class="px-3 py-1 text-sm bg-gray-600 text-white rounded hover:bg-gray-700">
                        Marquer comme non lus
                    </button>
                    <button wire:click="deleteSelected"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer les messages sélectionnés ?')"
                            class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">
                        Supprimer
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Messages List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($contacts->count() > 0)
            <!-- Header with Select All -->
            <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
                <label class="flex items-center">
                    <input type="checkbox"
                           wire:model.live="selectAll"
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700 font-medium">Tout sélectionner</span>
                </label>
            </div>

            <div class="divide-y divide-gray-200">
                @foreach($contacts as $contact)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <!-- Checkbox Column -->
                            <div class="flex-shrink-0 mr-4">
                                <input type="checkbox"
                                       wire:model.live="selectedMessages"
                                       value="{{ $contact->id }}"
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2 mb-2">
                                    <div class="flex-shrink-0">
                                        @if($contact->statut === 'non_lu')
                                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                        @else
                                            <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                                        @endif
                                    </div>
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        {{ $contact->nom }}
                                    </h4>
                                    @if($contact->statut === 'non_lu')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Nouveau
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-600 truncate mb-1">
                                    {{ $contact->sujet ?? 'Message de contact' }}
                                </p>

                                <p class="text-sm text-gray-500 mb-2 line-clamp-2">
                                    {{ Str::limit($contact->message, 100) }}
                                </p>

                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $contact->email }}
                                    @if($contact->telephone)
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-phone mr-1"></i>
                                        {{ $contact->telephone }}
                                    @endif
                                    <span class="mx-2">•</span>
                                    {{ $contact->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <div class="flex-shrink-0 ml-4">
                                <div class="flex space-x-2">
                                    <button wire:click.stop="selectMessage({{ $contact->id }})"
                                            class="text-blue-600 hover:text-blue-800 text-sm"
                                            title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($contact->statut === 'non_lu')
                                        <button wire:click.stop="markAsRead({{ $contact->id }})"
                                                class="text-blue-600 hover:text-blue-800 text-sm"
                                                title="Marquer comme lu">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @else
                                        <button wire:click.stop="markAsUnread({{ $contact->id }})"
                                                class="text-gray-600 hover:text-gray-800 text-sm"
                                                title="Marquer comme non lu">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    @endif

                                    <button wire:click.stop="deleteMessage({{ $contact->id }})"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')"
                                            class="text-red-600 hover:text-red-800 text-sm"
                                            title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-4">
                {{ $contacts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold mb-2">Aucun message</h3>
                <p class="text-gray-600">
                    @if($filter === 'unread')
                        Aucun message non lu.
                    @elseif($filter === 'read')
                        Aucun message lu.
                    @else
                        Aucun message de contact pour le moment.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <!-- Message Modal Container -->
    <div class="message-modal-container">
        @if($showMessageModal && $selectedMessage)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeModal"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Message de {{ $selectedMessage->nom }}</h3>
                            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Message Info -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="text-sm text-gray-900">{{ $selectedMessage->email }}</p>
                                </div>
                                @if($selectedMessage->telephone)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                                        <p class="text-sm text-gray-900">{{ $selectedMessage->telephone }}</p>
                                    </div>
                                @endif
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Date</label>
                                    <p class="text-sm text-gray-900">{{ $selectedMessage->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Message Content -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sujet</label>
                            <p class="text-sm text-gray-600 mb-4">{{ $selectedMessage->sujet }}</p>

                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <div class="bg-gray-50 rounded-lg p-4 max-h-60 overflow-y-auto">
                                <p class="text-gray-900 whitespace-pre-line">{{ $selectedMessage->message }}</p>
                            </div>
                        </div>

                        <!-- Admin Notes -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes administrateur</label>
                            <textarea wire:model="adminNotes"
                                      rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Ajouter des notes internes..."></textarea>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="saveNotes" class="btn-action-primary mr-3">
                            Sauvegarder les notes
                        </button>
                        <button wire:click="closeModal" type="button" class="btn-action-secondary">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $contact->email }}
                                    @if($contact->telephone)
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-phone mr-1"></i>
                                        {{ $contact->telephone }}
                                    @endif
                                    <span class="mx-2">•</span>
                                    {{ $contact->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <div class="flex-shrink-0 ml-4">
                                <div class="flex space-x-2">
                                    @if($contact->statut === 'non_lu')
                                        <button wire:click.stop="markAsRead({{ $contact->id }})"
                                                class="text-blue-600 hover:text-blue-800 text-sm"
                                                title="Marquer comme lu">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @else
                                        <button wire:click.stop="markAsUnread({{ $contact->id }})"
                                                class="text-gray-600 hover:text-gray-800 text-sm"
                                                title="Marquer comme non lu">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    @endif

                                    <button wire:click.stop="deleteMessage({{ $contact->id }})"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?')"
                                            class="text-red-600 hover:text-red-800 text-sm"
                                            title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-4">
                {{ $contacts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold mb-2">Aucun message</h3>
                <p class="text-gray-600">
                    @if($filter === 'unread')
                        Aucun message non lu.
                    @elseif($filter === 'read')
                        Aucun message lu.
                    @else
                        Aucun message de contact pour le moment.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- Message Modal Container -->
    <div class="message-modal-container">
        @if($showMessageModal && $selectedMessage)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeModal"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Message de {{ $selectedMessage->nom }}</h3>
                            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Message Info -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="text-sm text-gray-900">{{ $selectedMessage->email }}</p>
                                </div>
                                @if($selectedMessage->telephone)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Téléphone</label>
                                        <p class="text-sm text-gray-900">{{ $selectedMessage->telephone }}</p>
                                    </div>
                                @endif
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Date</label>
                                    <p class="text-sm text-gray-900">{{ $selectedMessage->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Message Content -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sujet</label>
                            <p class="text-sm text-gray-600 mb-4">{{ $selectedMessage->sujet }}</p>

                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <div class="bg-gray-50 rounded-lg p-4 max-h-60 overflow-y-auto">
                                <p class="text-gray-900 whitespace-pre-line">{{ $selectedMessage->message }}</p>
                            </div>
                        </div>

                        <!-- Admin Notes -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notes administrateur</label>
                            <textarea wire:model="adminNotes"
                                      rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Ajouter des notes internes..."></textarea>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="saveNotes" class="btn-action-primary mr-3">
                            Sauvegarder les notes
                        </button>
                        <button wire:click="closeModal" type="button" class="btn-action-secondary">
                            Fermer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endif
