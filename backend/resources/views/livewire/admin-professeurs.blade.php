<div>
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Gestion des Professeurs</h3>
            <button wire:click="showForm = !showForm" class="btn btn-primary">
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
            <h4 class="text-md font-semibold text-gray-900 mb-4">Ajouter un nouveau professeur</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ex: Jean Dupont">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="professeur@exemple.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="06 12 34 56 78">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Spécialités</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Choisir une spécialité</option>
                        <option value="rock">Rock Français</option>
                        <option value="salsa">Salsa Latine</option>
                        <option value="tango">Tango Argentin</option>
                        <option value="valse">Valse Viennoise</option>
                        <option value="chachacha">Cha-cha-cha</option>
                        <option value="rumba">Rumba</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button wire:click="showForm = false" class="btn btn-outline">Annuler</button>
                <button class="btn btn-primary">Créer le professeur</button>
            </div>
        </div>
    @endif

    <!-- Liste des professeurs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Liste des professeurs</h3>
        </div>
        
        <div class="text-center py-12">
            <p class="text-gray-500">Aucun professeur trouvé</p>
            <p class="text-sm text-gray-400 mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier professeur</p>
        </div>
    </div>
</div>