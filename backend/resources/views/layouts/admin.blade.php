<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Administration</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if(app()->environment('local'))
        <!-- En développement local, utiliser les assets compilés avec recompilation automatique -->
        <link href="{{ asset('build/assets/app-CdhHcjxj.css?v=' . time()) }}" rel="stylesheet">
        <script src="{{ asset('build/assets/app.js-lIxVISkq.js?v=' . time()) }}" defer></script>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @livewireStyles

    <!-- Configuration pour le développement -->
    <script>
        // Désactiver les source maps pour éviter les erreurs 404
        if (window.Vite) {
            window.Vite.sourcemap = false;
        }

        // Auto-refresh pour le développement (uniquement en dev)
        if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
            let lastModified = null;

            setInterval(function() {
                // Vérifier si les vues ont changé en regardant la date de modification
                fetch(window.location.href, {
                    method: 'HEAD',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                })
                .then(response => {
                    const serverDate = response.headers.get('last-modified');
                    if (lastModified && serverDate !== lastModified) {
                        console.log('🔄 Content changed, reloading page...');
                        window.location.reload();
                    }
                    lastModified = serverDate;
                })
                .catch(() => {
                    // Ignore les erreurs de réseau
                });
            }, 1000); // Vérifie chaque seconde

            // Fallback: recharger toutes les 30 secondes en développement
            setInterval(function() {
                console.log('🔄 Auto-refresh check...');
                window.location.reload();
            }, 30000); // Recharge toutes les 30 secondes
        }

        // Configuration pour accepter les connexions Vite (éviter les erreurs CORS)
        if (typeof window !== 'undefined') {
            // Permettre les connexions cross-origin pour le développement
            if (window.location.protocol === 'http:' && window.location.hostname === 'localhost') {
                console.log('🔥 Hot reload enabled for development');
            }
        }
    </script>

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 shadow-lg">
            <div class="flex items-center justify-center h-16 bg-gray-900">
                <h1 class="text-white text-xl font-bold">Admin Panel</h1>
            </div>

            <nav class="mt-8">
                <div class="px-4">
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">Navigation</p>

                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.slides') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.slides*') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-images mr-3"></i>
                        Slides
                    </a>

                    <a href="{{ route('admin.media') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.media*') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-photo-video mr-3"></i>
                        Médias
                    </a>
                </div>

                <div class="px-4 mt-8">
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">Contenu du Site</p>

                    <a href="{{ route('admin.danses') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.danses') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-music mr-3"></i>
                        Danses
                    </a>

                    <a href="{{ route('admin.professeurs') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.professeurs') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-user-graduate mr-3"></i>
                        Professeurs
                    </a>

                    <a href="{{ route('admin.cours') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.cours') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-book mr-3"></i>
                        Cours
                    </a>

                     <a href="{{ route('admin.stages') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.stages') ? 'bg-gray-700 text-white' : '' }}">
                         <i class="fas fa-calendar-alt mr-3"></i>
                         Stages
                     </a>

                     <a href="{{ route('admin.tarifs') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.tarifs') ? 'bg-gray-700 text-white' : '' }}">
                         <i class="fas fa-euro-sign mr-3"></i>
                        Tarifs
                    </a>

                    <a href="{{ route('admin.faq') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.faq') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-question-circle mr-3"></i>
                        FAQ
                    </a>

                    <a href="{{ route('admin.contacts') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.contacts') ? 'bg-gray-700 text-white' : '' }}">
                        <i class="fas fa-envelope mr-3"></i>
                        Messages
                        @php
                            $unreadCount = \App\Models\Contact::unread()->count();
                        @endphp
                        @if($unreadCount > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $unreadCount }}</span>
                        @endif
                    </a>


                </div>

                <div class="px-4 mt-8">
                    <p class="text-gray-400 text-xs uppercase tracking-wider mb-2">Contenu</p>

                    <a href="{{ route('accueil') }}" target="_blank" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200">
                        <i class="fas fa-external-link-alt mr-3"></i>
                        Voir le site
                    </a>

                    <a href="{{ route('logout') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-red-700 hover:text-white rounded-lg transition-colors duration-200 mt-4">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Déconnexion
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-800">
                                @yield('page-title', 'Administration')
                            </h2>
                            <p class="text-sm text-gray-600 mt-1">
                                @yield('page-subtitle', 'Gestion du site de danse')
                            </p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500">Administrateur</p>
                            </div>
                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-gray-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>