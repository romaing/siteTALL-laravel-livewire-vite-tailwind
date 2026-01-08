<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Bibliothèque des médias</h3>
            <button wire:click="$set('showUploadForm', true)" class="btn-primary">
                Ajouter des médias
            </button>
        </div>
        <p class="text-sm text-gray-600 mt-2">Gérez vos images et fichiers médias</p>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <!-- Upload Form -->
    @if($showUploadForm)
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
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
                    <button type="button" wire:click="$set('showUploadForm', false)" class="btn-action-secondary">
                        Annuler
                    </button>
                    <button type="submit" class="btn-action-primary">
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
                                    <button wire:click="deleteMedia({{ $item->id }})"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce média ?')"
                                            class="p-2 bg-red-600 hover:bg-red-700 text-white rounded-full transition-colors">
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
                <button wire:click="$set('showUploadForm', true)" class="btn-primary">
                    Ajouter un média
                </button>
            </div>
        @endif
    </div>
</div>
