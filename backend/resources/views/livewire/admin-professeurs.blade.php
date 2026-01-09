<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Professeurs</h3>
            <button wire:click="toggleForm" class="btn btn-primary">
                {{ $showForm ? 'Annuler' : 'Ajouter un professeur' }}
            </button>
        </div>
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
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingProfesseur ? 'Modifier le professeur' : 'Ajouter un nouveau professeur' }}</h4>
            <form wire:submit.prevent="{{ $editingProfesseur ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                        <input type="text" wire:model="form.nom" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Dupont">
                        @error('form.nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom</label>
                        <input type="text" wire:model="form.prenom" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Jean">
                        @error('form.prenom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" wire:model="form.email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="professeur@exemple.com">
                        @error('form.email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" wire:model="form.telephone" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="06 12 34 56 78">
                        @error('form.telephone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Photo du professeur</label>
                        <div class="flex items-center gap-4">
                            @if($selectedMedia)
                                <div class="relative">
                                    <img src="{{ $selectedMedia->url }}" alt="Photo sélectionnée" class="w-20 h-20 object-cover rounded-lg border">
                                    <button type="button" wire:click="removeMedia" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                                        ×
                                    </button>
                                </div>
                            @endif
                            <button type="button" wire:click="openMediaPicker" class="btn-action-secondary">
                                {{ $selectedMedia ? 'Changer de photo' : 'Sélectionner une photo' }}
                            </button>
        </div>
    </div>

    <!-- Media Picker Modal -->
    @if($showMediaPicker)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="media-picker-modal">
        <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Sélectionner une photo</h3>
                    <button wire:click="closeMediaPicker" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Media Grid for Picker -->
                @php
                    $media = \App\Models\Media::where('mime_type', 'like', 'image/%')->paginate(24);
                @endphp

                @if($media->count() > 0)
                    <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                        @foreach($media as $item)
                            <div class="relative group cursor-pointer" wire:click="selectMedia({{ $item->id }})">
                                <div class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 border-transparent hover:border-blue-500 transition-colors">
                                    <img src="{{ $item->url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="mt-1">
                                    <p class="text-xs font-medium text-gray-900 truncate">{{ $item->name }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $media->links() }}
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">Aucune image disponible dans la bibliothèque</p>
                        <p class="text-sm text-gray-400 mt-2">Allez dans Médias pour uploader des images</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Biographie</label>
                    <textarea wire:model="form.biographie" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Spécialités (sélection multiple)</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                        @foreach(['rock' => 'Rock Français', 'salsa' => 'Salsa Latine', 'tango' => 'Tango Argentin', 'valse' => 'Valse Viennoise', 'chachacha' => 'Cha-cha-cha', 'rumba' => 'Rumba'] as $key => $label)
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="form.specialites" value="{{ $key }}" class="rounded mr-2">
                                <span class="text-sm">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.actif" id="actif_prof" class="rounded">
                    <label for="actif_prof" class="ml-2 text-sm text-gray-700">Professeur actif</label>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" wire:click="toggleForm" class="btn btn-outline">Annuler</button>
                    <button type="submit" class="btn btn-primary">{{ $editingProfesseur ? 'Modifier' : 'Créer' }} le professeur</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des professeurs -->
    @unless($showForm)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des professeurs</h3>
        </div>

        @if($professeurs->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Spécialités</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($professeurs as $professeur)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $professeur->prenom }} {{ $professeur->nom }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($professeur->media)
                                <img src="{{ $professeur->media->url }}" alt="Photo de {{ $professeur->prenom }} {{ $professeur->nom }}" class="h-12 w-12 rounded-full object-cover border border-gray-200">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-user text-gray-400 text-lg"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $professeur->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $professeur->telephone ?: '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($professeur->specialites)
                                {{ implode(', ', array_map('ucfirst', $professeur->specialites)) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($professeur->actif) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $professeur->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button wire:click="edit({{ $professeur->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</button>
                            <button wire:click="delete({{ $professeur->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?')" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $professeurs->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Aucun professeur trouvé</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier professeur</p>
        </div>
        @endif
    </div>
    @endunless
</div>