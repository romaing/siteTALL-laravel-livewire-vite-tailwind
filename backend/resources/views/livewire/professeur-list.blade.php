<div>
    @if($professeurs->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($professeurs as $professeur)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow reveal">
                    @if($professeur->media)
                        <img src="{{ asset('storage/' . $professeur->media->path) }}" alt="{{ $professeur->prenom }} {{ $professeur->nom }}" class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400 text-4xl">👤</span>
                        </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">{{ $professeur->prenom }} {{ $professeur->nom }}</h3>
                        @if($professeur->specialites && count($professeur->specialites) > 0)
                            <div class="mb-4">
                                <span class="text-sm text-gray-600">Spécialités :</span>
                                <div class="flex flex-wrap gap-1 mt-1">
                                    @foreach($professeur->specialites as $specialite)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                                            {{ ucfirst($specialite) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if($professeur->biographie)
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ Str::limit($professeur->biographie, 120) }}
                            </p>
                        @endif
                        @if($professeur->email)
                            <div class="mt-4">
                                <a href="mailto:{{ $professeur->email }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                    📧 {{ $professeur->email }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">👥</div>
            <h3 class="text-xl font-semibold mb-2">Aucun professeur disponible</h3>
            <p class="text-gray-600">Nos professeurs seront bientôt présentés ici.</p>
            <a href="/contact" class="btn btn-primary mt-4">
                Nous contacter
            </a>
        </div>
    @endif
</div>
