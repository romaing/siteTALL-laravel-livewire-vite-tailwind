<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Danses</h3>
            <button wire:click="toggleForm" class="btn btn-primary">
                {{ $showForm ? 'Annuler' : 'Ajouter une danse' }}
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
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingDance ? 'Modifier la danse' : 'Ajouter une nouvelle danse' }}</h4>
            <form wire:submit.prevent="{{ $editingDance ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" wire:model="form.slug" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="rock-francais">
                        @error('form.slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                        <input type="text" wire:model="form.title" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rock Français">
                        @error('form.title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tempo</label>
                        <input type="text" wire:model="form.tempo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="160-180 BPM">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Style</label>
                        <input type="text" wire:model="form.style" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Rock & Roll">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
                        <select wire:model="form.level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir un niveau</option>
                            <option value="débutant">Débutant</option>
                            <option value="intermédiaire">Intermédiaire</option>
                            <option value="avancé">Avancé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ambiance</label>
                        <input type="text" wire:model="form.ambiance" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Festive et énergique">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                        <input type="text" wire:model="form.image" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="/images/danses/rock.jpg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ordre d'affichage</label>
                        <input type="number" wire:model="form.order" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" min="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="form.description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    @error('form.description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Histoire</label>
                    <textarea wire:model="form.history" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.active" id="active_dance" class="rounded">
                    <label for="active_dance" class="ml-2 text-sm text-gray-700">Danse active</label>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" wire:click="toggleForm" class="btn btn-outline">Annuler</button>
                    <button type="submit" class="btn btn-primary">{{ $editingDance ? 'Modifier' : 'Créer' }} la danse</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des danses -->
    @unless($showForm)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des danses</h3>
        </div>

        @if($danses->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($danses as $danse)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $danse->title }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $danse->slug }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ ucfirst($danse->level) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($danse->active) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $danse->active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button wire:click="edit({{ $danse->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</button>
                            <button wire:click="delete({{ $danse->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette danse ?')" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $danses->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Aucune danse trouvée</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre première danse</p>
        </div>
        @endif
    </div>
    @endunless
</div>
