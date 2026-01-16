<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
<div>
    @if ($stages->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($stages as $stage)
                <div class="card hover:shadow-lg transition-shadow">
                    @if ($stage->photo_url)
                        <img src="{{ $stage->photo_url }}" alt="{{ $stage->titre }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="card-body">
                        <h3 class="text-xl font-semibold mb-2">{{ $stage->titre }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($stage->description, 100) }}</p>
                        
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center">
                                <i class="bi bi-calendar-event font-semibold"></i>
                                <span class="ml-2">{{ $stage->date_debut->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="bi bi-geo-alt font-semibold"></i>
                                <span class="ml-2">{{ $stage->lieu }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="bi bi-cash font-semibold"></i>
                                <span class="ml-2">{{ $stage->prix }}€</span>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ route('stages.show', $stage) }}" class="btn-primary w-full text-center block">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <p class="text-gray-600">Aucun stage prévu pour le moment.</p>
            <a href="{{ route('contact') }}" class="btn-outline mt-4">
                Contactez-nous pour plus d'informations
            </a>
        </div>
    @endif
</div>
