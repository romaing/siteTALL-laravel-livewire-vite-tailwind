<div>
    @if($cours->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cours as $cour)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $cour->titre }}</h3>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                            {{ ucfirst($cour->niveau) }}
                        </span>
                    </div>

                    <div class="space-y-3 mb-4">
                        <div class="flex items-center text-gray-600">
                            <span class="font-medium mr-2">🎵</span>
                            <span>{{ ucfirst($cour->type_danse) }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <span class="font-medium mr-2">📅</span>
                            <span>{{ ucfirst($cour->jour_semaine) }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <span class="font-medium mr-2">⏰</span>
                            <span>{{ $cour->heure_debut }} - {{ $cour->heure_fin }}</span>
                        </div>
                        @if($cour->lieu)
                        <div class="flex items-center text-gray-600">
                            <span class="font-medium mr-2">📍</span>
                            <span>{{ $cour->lieu }}</span>
                        </div>
                        @endif
                        <div class="flex items-center text-gray-600">
                            <span class="font-medium mr-2">💰</span>
                            <span>{{ $cour->prix_mensuel }}€/mois</span>
                        </div>
                    </div>

                    @if($cour->professeur)
                    <div class="border-t pt-4">
                        <div class="flex items-center">
                            @if($cour->professeur->photo_url)
                                <img src="{{ $cour->professeur->photo_url }}" alt="{{ $cour->professeur->prenom }} {{ $cour->professeur->nom }}" class="w-10 h-10 rounded-full object-cover mr-3">
                            @else
                                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-gray-500 text-sm">👤</span>
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $cour->professeur->prenom }} {{ $cour->professeur->nom }}</p>
                                <p class="text-xs text-gray-500">Professeur</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($cour->prix_essai)
                    <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-800">
                            <strong>Cours d'essai :</strong> {{ $cour->prix_essai }}€
                        </p>
                    </div>
                    @endif

                    <div class="mt-6">
                        <livewire('inscription-form', ['cours' => $cour])
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="text-xl font-semibold mb-2">Aucun cours disponible</h3>
            <p class="text-gray-600">Nos cours réguliers seront bientôt disponibles.</p>
            <a href="/contact" class="btn btn-primary mt-4">
                Être informé
            </a>
        </div>
    @endif
</div>
