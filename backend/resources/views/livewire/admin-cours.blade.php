<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Cours</h3>
            <button wire:click="toggleForm" class="btn btn-primary">
                {{ $showForm ? 'Annuler' : 'Ajouter un cours' }}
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
            <h4 class="text-md font-semibold text-gray-900 mb-4">{{ $editingCours ? 'Modifier le cours' : 'Ajouter un nouveau cours' }}</h4>
            <form wire:submit.prevent="{{ $editingCours ? 'update' : 'create' }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre du cours</label>
                        <input type="text" wire:model="form.titre" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Rock débutant">
                        @error('form.titre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Danse</label>
                        <select wire:model="form.type_danse" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir une danse</option>
                            <option value="rock">Rock Français</option>
                            <option value="salsa">Salsa Latine</option>
                            <option value="tango">Tango Argentin</option>
                            <option value="valse">Valse Viennoise</option>
                            <option value="chachacha">Cha-cha-cha</option>
                            <option value="rumba">Rumba</option>
                        </select>
                        @error('form.type_danse') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Niveau</label>
                        <select wire:model="form.niveau" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir un niveau</option>
                            <option value="débutant">Débutant</option>
                            <option value="intermédiaire">Intermédiaire</option>
                            <option value="avancé">Avancé</option>
                        </select>
                        @error('form.niveau') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jour de la semaine</label>
                        <select wire:model="form.jour_semaine" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Choisir un jour</option>
                            <option value="lundi">Lundi</option>
                            <option value="mardi">Mardi</option>
                            <option value="mercredi">Mercredi</option>
                            <option value="jeudi">Jeudi</option>
                            <option value="vendredi">Vendredi</option>
                            <option value="samedi">Samedi</option>
                            <option value="dimanche">Dimanche</option>
                        </select>
                        @error('form.jour_semaine') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure début</label>
                        <input type="time" wire:model="form.heure_debut" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.heure_debut') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Heure fin</label>
                        <input type="time" wire:model="form.heure_fin" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.heure_fin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix mensuel (€)</label>
                        <input type="number" step="0.01" wire:model="form.prix_mensuel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('form.prix_mensuel') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix essai (€)</label>
                        <input type="number" step="0.01" wire:model="form.prix_essai" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lieu</label>
                        <input type="text" wire:model="form.lieu" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
                        <input type="text" wire:model="form.ville" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Professeurs</label>
                        <div class="space-y-2">
                            @foreach($professeurs as $prof)
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="selectedProfesseurs" value="{{ $prof->id }}" class="rounded mr-2">
                                    <span class="text-sm">{{ $prof->prenom }} {{ $prof->nom }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('selectedProfesseurs.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea wire:model="form.description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" wire:model="form.actif" id="actif" class="rounded">
                    <label for="actif" class="ml-2 text-sm text-gray-700">Cours actif</label>
                </div>
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" wire:click="toggleForm" class="btn btn-outline">Annuler</button>
                    <button type="submit" class="btn btn-primary">{{ $editingCours ? 'Modifier' : 'Créer' }} le cours</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Liste des cours -->
    @unless($showForm)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des cours</h3>
        </div>

        @if($cours->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jour</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeurs</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($cours as $cour)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $cour->titre }}</div>
                            <div class="text-sm text-gray-500">{{ ucfirst($cour->type_danse) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ ucfirst($cour->jour_semaine) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $cour->heure_debut->format('H:i') }} - {{ $cour->heure_fin->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ ucfirst($cour->niveau) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            @if($cour->professeurs->count() > 0)
                                <div class="flex gap-2">
                                    @foreach($cour->professeurs as $prof)
                                        @if($prof->media)
                                            <img src="{{ $prof->media->url }}" alt="{{ $prof->prenom }} {{ $prof->nom }}" class="w-10 h-10 rounded-full object-cover border-2 border-gray-200 hover:border-blue-300 transition-colors" title="{{ $prof->prenom }} {{ $prof->nom }}">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-gray-300 border-2 border-gray-200 flex items-center justify-center" title="{{ $prof->prenom }} {{ $prof->nom }}">
                                                <span class="text-xs text-gray-600 font-medium">{{ substr($prof->prenom, 0, 1) }}{{ substr($prof->nom, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $cour->prix_mensuel }}€
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button wire:click="edit({{ $cour->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</button>
                            <button wire:click="delete({{ $cour->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $cours->links() }}
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Aucun cours trouvé</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier cours</p>
        </div>
        @endif
    </div>
    @endunless
</div>
