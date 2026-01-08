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
            <a href="#" class="btn btn-primary">
                Ajouter un stage
            </a>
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
                                <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Éditer</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Supprimer</a>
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
</div>
