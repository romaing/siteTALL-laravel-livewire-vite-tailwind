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
            <h4 class="text-md font-semibold text-gray-900 mb-4">Ajouter un nouveau cours</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre du cours</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Rock débutant">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Danse</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choisir une danse</option>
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
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choisir un niveau</option>
                        <option value="debutant">Débutant</option>
                        <option value="intermediaire">Intermédiaire</option>
                        <option value="avance">Avancé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Professeur</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choisir un professeur</option>
                        <option value="prof1">Professeur 1</option>
                        <option value="prof2">Professeur 2</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button wire:click="showForm = false" class="btn btn-outline">Annuler</button>
                <button class="btn btn-primary">Créer le cours</button>
            </div>
        </div>
    @endif

    <!-- Liste des cours -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des cours</h3>
        </div>
        
        @if(true)
        <div class="text-center py-12">
            <p class="text-gray-500">Aucun cours trouvé</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier cours</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Rock débutant
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            Débutant
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            Professeur 1
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="#" class="text-blue-600 hover:text-blue-900">Éditer</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif
    </div>
        
        <div class="text-center py-12">
            <p class="text-gray-500">Aucun cours trouvé</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier cours</p>
        </div>
    </div>
</div>