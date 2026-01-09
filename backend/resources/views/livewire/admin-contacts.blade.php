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

    <div class="text-center py-12">
        <div class="text-6xl mb-4">📬</div>
        <h3 class="text-xl font-semibold mb-2">Filtres ajoutés</h3>
        <p class="text-gray-600 mb-4">Prochaine étape : Liste des messages</p>
    </div>
</div>
