<div>
    <!-- Filtres et recherche -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live="search"
                    placeholder="Rechercher un stage..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            <select wire:model.live="filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="all">Tous les statuts</option>
                <option value="a_venir">À venir</option>
                <option value="ouvert">Ouvert</option>
                <option value="complet">Complet</option>
                <option value="annule">Annulé</option>
            </select>
            <button wire:click="openCreateModal" class="btn btn-primary">
                Ajouter un stage
            </button>
        </div>
        </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow-sm text-center">
        <h3 class="text-sm text-gray-600">Total</h3>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm text-center">
        <h3 class="text-sm text-gray-600">À venir</h3>
        <p class="text-2xl font-bold text-blue-600">{{ $stats['a_venir'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm text-center">
        <h3 class="text-sm text-gray-600">Ouverts</h3>
        <p class="text-2xl font-bold text-green-600">{{ $stats['ouvert'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm text-center">
        <h3 class="text-sm text-gray-600">Complets</h3>
        <p class="text-2xl font-bold text-orange-600">{{ $stats['complet'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-lg shadow-sm text-center">
        <h3 class="text-sm text-gray-600">Annulés</h3>
        <p class="text-2xl font-bold text-red-600">{{ $stats['annule'] }}</p>
    </div>
    </div>

    <!-- Liste des stages -->
    @unless($showCreateModal || $showEditModal)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Liste des stages</h3>
    </div>
    
    @if ($stages->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lieu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($stages as $stage)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $stage->titre }}</div>
                                <div class="text-sm text-gray-500">{{ \Illuminate\Support\Str::limit($stage->description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $stage->date_debut->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $stage->lieu }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    @if ($stage->statut === 'a_venir') bg-blue-100 text-blue-800
                                    @elseif ($stage->statut === 'ouvert') bg-green-100 text-green-800
                                    @elseif ($stage->statut === 'complet') bg-orange-100 text-orange-800
                                    @elseif ($stage->statut === 'annule') bg-red-100 text-red-800
                                    @endif">
                                    {{ $stage->statut }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button wire:click="openEditModal({{ $stage->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</button>
                                <button wire:click="delete({{ $stage->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stage ?')" class="text-red-600 hover:text-red-900">Supprimer</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $stages->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500">Aucun stage trouvé</p>
            </div>
        @endif
    </div>
    @endunless

    <!-- Create Modal -->
    @if($showCreateModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="create-modal">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Créer un nouveau stage</h3>
                <form wire:submit.prevent="create" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titre</label>
                            <input type="text" wire:model="form.titre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.titre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <select wire:model="form.statut" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="a_venir">À venir</option>
                                <option value="ouvert">Ouvert</option>
                                <option value="complet">Complet</option>
                                <option value="annule">Annulé</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="form.description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        @error('form.description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date début</label>
                            <input type="date" wire:model="form.date_debut" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.date_debut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date fin</label>
                            <input type="date" wire:model="form.date_fin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.date_fin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lieu</label>
                            <input type="text" wire:model="form.lieu" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.lieu') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ville</label>
                            <input type="text" wire:model="form.ville" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacité</label>
                            <input type="number" wire:model="form.capacite" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.capacite') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prix (€)</label>
                            <input type="number" step="0.01" wire:model="form.prix" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.prix') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Niveau</label>
                            <select wire:model="form.niveau" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                                <option value="tous niveaux">Tous niveaux</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Professeur</label>
                        <select wire:model="form.professeur_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}">{{ $prof->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Photo URL</label>
                        <input type="url" wire:model="form.photo_url" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Annuler</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Modal -->
    @if($showEditModal)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="edit-modal">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Modifier le stage</h3>
                <form wire:submit.prevent="update" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titre</label>
                            <input type="text" wire:model="form.titre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.titre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <select wire:model="form.statut" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="a_venir">À venir</option>
                                <option value="ouvert">Ouvert</option>
                                <option value="complet">Complet</option>
                                <option value="annule">Annulé</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="form.description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                        @error('form.description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date début</label>
                            <input type="date" wire:model="form.date_debut" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.date_debut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date fin</label>
                            <input type="date" wire:model="form.date_fin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.date_fin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lieu</label>
                            <input type="text" wire:model="form.lieu" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.lieu') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ville</label>
                            <input type="text" wire:model="form.ville" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacité</label>
                            <input type="number" wire:model="form.capacite" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.capacite') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prix (€)</label>
                            <input type="number" step="0.01" wire:model="form.prix" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('form.prix') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Niveau</label>
                            <select wire:model="form.niveau" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="débutant">Débutant</option>
                                <option value="intermédiaire">Intermédiaire</option>
                                <option value="avancé">Avancé</option>
                                <option value="tous niveaux">Tous niveaux</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Professeur</label>
                        <select wire:model="form.professeur_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Sélectionner un professeur</option>
                            @foreach($professeurs as $prof)
                                <option value="{{ $prof->id }}">{{ $prof->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Photo URL</label>
                        <input type="url" wire:model="form.photo_url" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Annuler</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Modifier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-md shadow-lg z-50">
            {{ session('message') }}
        </div>
    @endif
</div>
