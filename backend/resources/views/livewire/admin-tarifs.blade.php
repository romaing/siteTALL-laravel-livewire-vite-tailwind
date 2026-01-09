<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Tarifs</h3>
            <button wire:click="toggleForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                {{ $showForm ? 'Annuler' : 'Ajouter un tarif' }}
            </button>
        </div>
        <p class="text-sm text-gray-600 mt-2">Gérer les tarifs des cours et stages de danse</p>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <!-- Formulaire -->
    @if($showForm)
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingTarif ? 'Modifier le tarif' : 'Ajouter un nouveau tarif' }}</h4>
            <form wire:submit.prevent="{{ $editingTarif ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du tarif</label>
                        <input type="text" wire:model="form.nom" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Cours mensuel adulte">
                        @error('form.nom') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix (€)</label>
                        <input type="number" step="0.01" wire:model="form.prix" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.prix') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durée (mois)</label>
                        <input type="number" min="1" wire:model="form.duree_mois" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.duree_mois') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Places disponibles</label>
                        <input type="number" min="0" wire:model="form.places_disponibles" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Laisser vide pour illimité">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de danse</label>
                        <select wire:model="form.type_danse" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous types</option>
                            <option value="rock">Rock Français</option>
                            <option value="salsa">Salsa Latine</option>
                            <option value="tango">Tango Argentin</option>
                            <option value="valse">Valse Viennoise</option>
                            <option value="chachacha">Cha-cha-cha</option>
                            <option value="rumba">Rumba</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
                        <select wire:model="form.niveau" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Tous niveaux</option>
                            <option value="débutant">Débutant</option>
                            <option value="intermédiaire">Intermédiaire</option>
                            <option value="avancé">Avancé</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                        <input type="date" wire:model="form.date_debut" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                        <input type="date" wire:model="form.date_fin" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.date_fin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="form.description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Description détaillée du tarif..."></textarea>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.actif" id="actif_tarif" class="rounded">
                    <label for="actif_tarif" class="ml-2 text-sm text-gray-700">Tarif actif</label>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" wire:click="toggleForm" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">{{ $editingTarif ? 'Modifier' : 'Créer' }} le tarif</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des tarifs -->
    @unless($showForm)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des tarifs</h3>
        </div>

        @if($tarifs->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarif</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Places</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($tarifs as $tarif)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $tarif->nom }}</div>
                            @if($tarif->description)
                                <div class="text-sm text-gray-500 truncate max-w-xs" title="{{ $tarif->description }}">{{ Str::limit($tarif->description, 40) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ number_format($tarif->prix, 2, ',', ' ') }}€
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $tarif->duree_mois }} mois
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($tarif->type_danse)
                                <span class="capitalize">{{ $tarif->type_danse }}</span>
                                @if($tarif->niveau)
                                    <br><span class="text-xs text-gray-400 capitalize">({{ $tarif->niveau }})</span>
                                @endif
                            @else
                                Tous types
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($tarif->places_disponibles)
                                {{ $tarif->places_disponibles }}
                            @else
                                ∞
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($tarif->actif) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $tarif->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button wire:click="edit({{ $tarif->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</button>
                            <button wire:click="delete({{ $tarif->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce tarif ?')" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $tarifs->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">💰</div>
            <h3 class="text-xl font-semibold mb-2">Aucun tarif</h3>
            <p class="text-gray-600 mb-4">Commencez par créer votre premier tarif</p>
            <button wire:click="$set('showForm', true)" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                Créer un tarif
            </button>
        </div>
        @endif
    </div>
    @endunless
</div>
