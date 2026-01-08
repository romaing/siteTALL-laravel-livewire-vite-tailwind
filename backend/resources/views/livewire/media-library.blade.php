<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Bibliothèque des médias</h3>
            <button wire:click="$set('showUploadForm', true)" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                Ajouter des médias
            </button>
        </div>
        <p class="text-sm text-gray-600 mt-2">Gérez vos images et fichiers médias</p>
    </div>

    <!-- Collections Tabs -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex space-x-1 overflow-x-auto">
                    <!-- Onglet Tout -->
                    <button wire:click="setActiveCollection('all')"
                            class="px-4 py-2 text-sm font-medium rounded-md transition-colors whitespace-nowrap
                                   {{ $activeCollection === 'all'
                                       ? 'bg-blue-100 text-blue-700 border-blue-200'
                                       : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
                        Tout ({{ \App\Models\Media::count() }})
                    </button>

                    <!-- Onglets Collections -->
                    @foreach($collections as $collection)
                        <button wire:click="setActiveCollection('{{ $collection }}')"
                                class="px-4 py-2 text-sm font-medium rounded-md transition-colors whitespace-nowrap
                                       {{ $activeCollection === $collection
                                           ? 'bg-blue-100 text-blue-700 border-blue-200'
                                           : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
                            {{ ucfirst($collection) }} ({{ \App\Models\Media::where('collection', $collection)->count() }})
                        </button>
                    @endforeach
                </div>

                <!-- Bouton ajouter collection -->
                <button wire:click="openAddCollectionModal"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors"
                        title="Ajouter une collection">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Collection
                </button>
            </div>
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

    <!-- Upload Form -->
    @if($showUploadForm)
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-md font-semibold text-gray-900 mb-4">Uploader de nouveaux médias</h4>
            <form wire:submit.prevent="updatedFiles" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sélectionner des fichiers (images uniquement, max 5MB chacun)
                    </label>
                    <input type="file" wire:model="files" multiple accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('files.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showUploadForm', false)" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Uploader
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Media Grid -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Vos médias</h3>
        </div>

        @if($media->count() > 0)
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($media as $item)
                        <div class="relative group">
                            <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 border-transparent hover:border-blue-500 transition-colors cursor-pointer"
                                  wire:click="selectMedia({{ $item->id }})">
                                @if(str_starts_with($item->mime_type, 'image/'))
                                    <img src="{{ $item->url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Overlay with actions -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-opacity rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <div class="flex gap-2">
                                    <button wire:click="openEditModal({{ $item->id }})"
                                            class="p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full transition-colors"
                                            title="Éditer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button wire:click="deleteMedia({{ $item->id }})"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce média ?')"
                                            class="p-2 bg-red-600 hover:bg-red-700 text-white rounded-full transition-colors"
                                            title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- File info -->
                            <div class="mt-2">
                                <p class="text-sm font-medium text-gray-900 truncate" title="{{ $item->name }}">
                                    {{ $item->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ number_format($item->file_size / 1024, 1) }} KB
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $media->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🖼️</div>
                <h3 class="text-xl font-semibold mb-2">Aucun média</h3>
                <p class="text-gray-600 mb-4">Commencez par uploader vos premiers médias</p>
                <button wire:click="$set('showUploadForm', true)" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                    Ajouter un média
                </button>
            </div>
        @endif
    </div>

    <!-- Add Collection Modal -->
    @if($showAddCollectionModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="add-collection-modal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Ajouter une collection</h3>
                    <button wire:click="closeAddCollectionModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="addCollection" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la collection</label>
                        <input type="text" wire:model="newCollectionName" placeholder="ex: événements, témoignages, etc." class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('newCollectionName') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-500 mt-1">Les collections sont créées automatiquement quand vous assignez des médias à une collection.</p>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" wire:click="closeAddCollectionModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            Créer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Media Modal -->
    @if($showEditModal && $editingMedia)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="edit-media-modal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Modifier le média</h3>
                    <button wire:click="closeEditModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="updateMedia" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du média</label>
                        <input type="text" wire:model="editForm.name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('editForm.name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Collection</label>
                        <select wire:model="editForm.collection" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Aucune collection</option>
                            @foreach($collections as $collection)
                                <option value="{{ $collection }}">{{ ucfirst($collection) }}</option>
                            @endforeach
                            <option value="professeurs">Professeurs</option>
                            <option value="stages">Stages</option>
                            <option value="danses">Danses</option>
                            <option value="general">Général</option>
                        </select>
                    </div>

                    <!-- Preview -->
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                        @if(str_starts_with($editingMedia->mime_type, 'image/'))
                            <img src="{{ $editingMedia->url }}" alt="Preview" class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-medium">{{ $editingMedia->file_name }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($editingMedia->file_size / 1024, 1) }} KB</p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" wire:click="closeEditModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                            Annuler
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            Modifier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>