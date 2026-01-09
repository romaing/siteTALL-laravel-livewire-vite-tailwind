<div class="admin-contacts-wrapper">
    <!-- Header with Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total messages</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-envelope text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Non lus</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['unread'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Lus</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['read'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aujourd'hui</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Message::whereDate('created_at', today())->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 sm:mb-0">Messages de contact</h3>

                <!-- Filters -->
                <div class="flex space-x-2">
                    <button wire:click="$set('filter', 'all')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'all' ? 'bg-blue-100 text-blue-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Tous ({{ $stats['total'] }})
                    </button>
                    <button wire:click="$set('filter', 'unread')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'unread' ? 'bg-red-100 text-red-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Non lus ({{ $stats['unread'] }})
                    </button>
                    <button wire:click="$set('filter', 'read')"
                            class="px-3 py-2 text-sm font-medium rounded-md {{ $filter === 'read' ? 'bg-green-100 text-green-700' : 'text-gray-500 hover:text-gray-700' }}">
                        Lus ({{ $stats['read'] }})
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($contacts->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($contacts as $contact)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-2 mb-2">
                                    <div class="flex-shrink-0">
                                        @if($contact->statut === 'non_lu')
                                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                        @else
                                            <div class="w-3 h-3 bg-gray-300 rounded-full"></div>
                                        @endif
                                    </div>
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        {{ $contact->nom }}
                                    </h4>
                                    @if($contact->statut === 'non_lu')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Nouveau
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-600 truncate mb-1">
                                    {{ $contact->sujet ?? 'Message de contact' }}
                                </p>

                                <p class="text-sm text-gray-500 mb-2 line-clamp-2">
                                    {{ Str::limit($contact->message, 100) }}
                                </p>

                                <div class="flex items-center text-xs text-gray-500">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $contact->email }}
                                    @if($contact->telephone)
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-phone mr-1"></i>
                                        {{ $contact->telephone }}
                                    @endif
                                    <span class="mx-2">•</span>
                                    {{ $contact->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-4">
                {{ $contacts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold mb-2">Aucun message</h3>
                <p class="text-gray-600">
                    @if($filter === 'unread')
                        Aucun message non lu.
                    @elseif($filter === 'read')
                        Aucun message lu.
                    @else
                        Aucun message de contact pour le moment.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
