<div>
    <!-- Header -->
    <div class="mb-4">
        <h1 class="h3 mb-1 text-gray-800">Professeurs</h1>
        <p class="mb-0 text-muted">Administrer les professeurs de danse</p>
    </div>

    <!-- Messages -->
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Content -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Liste des professeurs</h6>
        </div>

        @if($professeurs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <!-- MODIFIÉ: Structure avec Photo et Nom séparés -->
                            <th>Photo</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Spécialités</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($professeurs as $professeur)
                        <tr>
                            <!-- NOUVELLE VERSION: Photo ronde + Nom séparé -->
                            <td>
                                @if($professeur->media)
                                    <img src="{{ $professeur->media->url }}" alt="Photo de {{ $professeur->prenom }} {{ $professeur->nom }}" class="rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fas fa-user text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $professeur->prenom }} {{ $professeur->nom }}</div>
                            </td>
                            <td>{{ $professeur->email }}</td>
                            <td>{{ $professeur->telephone ?: '-' }}</td>
                            <td>
                                @if($professeur->specialites)
                                    {{ implode(', ', array_map('ucfirst', $professeur->specialites)) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $professeur->actif ? 'bg-success' : 'bg-danger' }}">
                                    {{ $professeur->actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.professeurs.edit', $professeur) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier ce professeur">
                                    <i class="fas fa-edit"></i> Éditer
                                </a>
                                <button wire:click="delete({{ $professeur->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?')" class="btn btn-sm btn-outline-danger" title="Supprimer ce professeur">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                {{ $professeurs->links() }}
            </div>
        @else
        <div class="text-center py-5">
            <p class="text-muted">Aucun professeur trouvé</p>
            <p class="text-muted small mt-2">Utilisez le bouton ci-contre pour ajouter votre premier professeur</p>
        </div>
        @endif
    </div>

        <div class="flex-shrink-0">
            <a href="{{ route('admin.professeurs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajouter un professeur
            </a>
        </div>
    </div>

        @if($professeurs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                        <tr>
                            <th>Photo</th>
                            <th>Professeur</th>
                            <th>Téléphone</th>
                            <th>Spécialités</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                </thead>
                <tbody>
                    @foreach($professeurs as $professeur)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $professeur->prenom }} {{ $professeur->nom }}</div>
                        </td>
                        <td>
                            @if($professeur->media)
                                <img src="{{ $professeur->media->url }}" alt="Photo de {{ $professeur->prenom }} {{ $professeur->nom }}" class="rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $professeur->email }}</td>
                        <td>{{ $professeur->telephone ?: '-' }}</td>
                        <td>
                            @if($professeur->specialites)
                                {{ implode(', ', array_map('ucfirst', $professeur->specialites)) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $professeur->actif ? 'bg-success' : 'bg-danger' }}">
                                {{ $professeur->actif ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.professeurs.edit', $professeur) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier ce professeur">
                                <i class="fas fa-edit"></i> Éditer
                            </a>
                            <button wire:click="delete({{ $professeur->id }})" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?')" class="btn btn-sm btn-outline-danger" title="Supprimer ce professeur">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $professeurs->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <p class="text-muted">Aucun professeur trouvé</p>
            <p class="text-muted small mt-2">Utilisez le formulaire ci-dessus pour ajouter votre premier professeur</p>
        </div>
         @endif
     </div>
 </div>