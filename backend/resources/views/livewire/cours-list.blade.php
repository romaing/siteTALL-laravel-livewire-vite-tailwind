<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div class="max-w-7xl mx-auto">
    @if($cours->count() > 0)
        <!-- Header section -->
        <div class="text-center mb-20">
            <h2 class="text-5xl font-thin text-gray-900 mb-6">Nos Cours</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Découvrez notre offre complète de cours de danse, adaptés à tous les niveaux et tous les styles.</p>
        </div>

        <!-- Courses grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($cours as $cour)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow reveal">
                <!-- Header image with filter -->
                <div class="w-full h-48 relative overflow-hidden" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.7)), url('/images/danses/{{ $cour->type_danse }}.jpg'); background-size: cover; background-position: center;">
                    <div class="absolute inset-0 flex items-end">
                        <div class="p-4 text-white">
                            <div class="text-sm uppercase tracking-widest font-medium">{{ ucfirst($cour->type_danse) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <!-- Title and level -->
                    <h3 class="text-xl font-semibold mb-2">{{ $cour->titre }}</h3>
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Niveau {{ ucfirst($cour->niveau) }}
                        </span>
                    </div>

                    <!-- Schedule details -->
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-gray-600">
                            <i class="bi bi-calendar-event text-sm mr-2"></i>
                            <span class="text-sm">{{ ucfirst($cour->jour_semaine) }}</span>
                        </div>
                        <div class="flex items-center text-gray-600">
                            <i class="bi bi-clock text-sm mr-2"></i>
                            <span class="text-sm">{{ $cour->heure_debut }} - {{ $cour->heure_fin }}</span>
                        </div>
                        @if($cour->lieu)
                        <div class="flex items-center text-gray-600">
                            <i class="bi bi-geo-alt text-sm mr-2"></i>
                            <span class="text-sm">{{ $cour->lieu }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Pricing -->
                    <div class="mb-4">
                        <div class="flex items-baseline">
                            <span class="text-2xl font-bold text-gray-900 mr-2">{{ $cour->prix_mensuel }}€</span>
                            <span class="text-sm text-gray-600">par mois</span>
                        </div>
                        @if($cour->prix_essai)
                        <div class="mt-1">
                            <span class="text-sm text-green-600">Essai: {{ $cour->prix_essai }}€</span>
                        </div>
                        @endif
                    </div>

                    <!-- Professors -->
                    @if($cour->professeurs->count() > 0)
                    <div class="mb-4">
                        <div class="text-sm text-gray-600 mb-3">
                            {{ $cour->professeurs->count() > 1 ? 'Professeurs' : 'Professeur' }}
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @foreach($cour->professeurs as $professeur)
                            <div class="text-center">
                                @if($professeur->photo_url)
                                    <img src="{{ $professeur->photo_url }}" alt="{{ $professeur->prenom }} {{ $professeur->nom }}" class="w-12 h-12 rounded-full object-cover mx-auto mb-2">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-2">
                                        <span class="text-gray-600 text-sm font-medium">{{ substr($professeur->prenom, 0, 1) }}{{ substr($professeur->nom, 0, 1) }}</span>
                                    </div>
                                @endif
                                <span class="text-sm text-gray-900 block">{{ $professeur->prenom }} {{ $professeur->nom }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- CTA -->
                    <div class="mt-6">
                        <livewire:inscription-form :cours="$cour" />
                    </div>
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
