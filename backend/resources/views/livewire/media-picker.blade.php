<div>
    <!-- Media Picker Button -->
    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Image</label>

        @if($selectedMedia)
            <!-- Selected Media Display -->
            <div class="flex items-center space-x-4 p-4 border border-gray-300 rounded-lg bg-gray-50">
                <div class="w-16 h-16 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                    <img src="{{ $selectedMedia->url }}" alt="{{ $selectedMedia->name }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ $selectedMedia->name }}</p>
                    <p class="text-xs text-gray-500">{{ number_format($selectedMedia->file_size / 1024, 1) }} KB</p>
                </div>
                <div class="flex space-x-2">
                    <button wire:click="openModal({{ $selectedMedia->id }})" class="text-blue-600 hover:text-blue-800 text-sm underline">
                        Changer
                    </button>
                    <button wire:click="removeSelection" class="text-red-600 hover:text-red-800 text-sm underline">
                        Supprimer
                    </button>
                </div>
            </div>
        @else
            <!-- No Media Selected -->
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">Aucune image sélectionnée</p>
                <button wire:click="openModal" type="button" class="btn-action-primary">
                    Parcourir la bibliothèque
                </button>
            </div>
        @endif
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeModal"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Sélectionner une image</h3>
                            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        @if($media->count() > 0)
                            <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 max-h-96 overflow-y-auto">
                                @foreach($media as $item)
                                    <div class="relative group cursor-pointer" wire:click="selectMedia({{ $item->id }})">
                                        <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 {{ $selectedMedia && $selectedMedia->id == $item->id ? 'border-blue-500' : 'border-transparent hover:border-blue-300' }} transition-colors">
                                            <img src="{{ $item->url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                        </div>
                                        @if($selectedMedia && $selectedMedia->id == $item->id)
                                            <div class="absolute inset-0 bg-blue-500 bg-opacity-20 rounded-lg flex items-center justify-center">
                                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="mt-1">
                                            <p class="text-xs font-medium text-gray-900 truncate" title="{{ $item->name }}">
                                                {{ $item->name }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="mt-4">
                                {{ $media->links() }}
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="text-4xl mb-4">🖼️</div>
                                <p class="text-gray-600">Aucune image dans la bibliothèque</p>
                            </div>
                        @endif
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="closeModal" type="button" class="btn-action-primary">
                            Terminer la sélection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
