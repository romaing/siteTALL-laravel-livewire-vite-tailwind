<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Danse Normandie - Administration')</title>
    
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* Custom admin styles */
        .bg-primary {
            background-color: #667eea;
        }
        .text-primary {
            color: #667eea;
        }
        .hover\:bg-primary:hover {
            background-color: #5a67d8;
        }
        .hover\:text-primary:hover {
            color: #5a67d8;
        }
        .focus\:ring-primary:focus {
            --tw-ring-color: #667eea;
        }
        .focus\:border-primary:focus {
            border-color: #667eea;
        }
    </style>
    
    <!-- Alpine.js pour les interactions -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50">
    
    <!-- Header Admin -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo et nom -->
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">
                        🎭 Danse Normandie
                        <span class="text-sm font-normal text-gray-500 ml-2">Admin</span>
                    </h1>
                </div>
                
                <!-- Menu utilisateur -->
                <div class="flex items-center space-x-4">
                    <a href="/" class="text-gray-600 hover:text-gray-900 text-sm">
                        🌐 Voir le site
                    </a>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                            <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-medium">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    ⚙️ Mon profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        🚪 Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content avec Sidebar -->
    <div class="flex h-screen pt-16">
        <!-- Sidebar -->
        <nav class="w-64 bg-white shadow-md" x-data="{ mobileMenuOpen: false }">
            <!-- Mobile menu button -->
            <div class="md:hidden p-4 border-b border-gray-200">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Navigation menu -->
            <div class="hidden md:block" :class="{ 'block': mobileMenuOpen }">
                <div class="p-4">
                    <h2 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">
                        Navigation
                    </h2>
                    
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" 
                               class="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100 {{ request()->is('admin/dashboard') ? 'bg-primary text-white hover:bg-primary' : '' }}">
                                <span>📊</span>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('admin.stages') }}" 
                               class="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100 {{ request()->is('admin/stages') ? 'bg-primary text-white hover:bg-primary' : '' }}">
                                <span>🎪</span>
                                <span>Stages</span>
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('admin.cours') }}" 
                               class="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100 {{ request()->is('admin/cours') ? 'bg-primary text-white hover:bg-primary' : '' }}">
                                <span>📚</span>
                                <span>Cours</span>
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('admin.professeurs') }}" 
                               class="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100 {{ request()->is('admin/professeurs') ? 'bg-primary text-white hover:bg-primary' : '' }}">
                                <span>👨‍🏫</span>
                                <span>Professeurs</span>
                            </a>
                        </li>
                        
                        <li>
                            <a href="{{ route('admin.danses') }}" 
                               class="flex items-center space-x-3 text-gray-700 p-2 rounded-lg hover:bg-gray-100 {{ request()->is('admin/danses') ? 'bg-primary text-white hover:bg-primary' : '' }}">
                                <span>💃</span>
                                <span>Danses</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-gray-50">
            <!-- Page Header -->
            @hasSection('page-header')
                <div class="bg-white shadow-sm border-b border-gray-200">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                        @yield('page-header')
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Flash Messages -->
    @if(session()->has('success') || session()->has('error'))
        <div class="fixed top-20 right-4 z-50" x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            @if(session()->has('success'))
                <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="ml-4 text-green-200 hover:text-white">×</button>
                </div>
            @endif
            
            @if(session()->has('error'))
                <div class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3">
                    <span>❌</span>
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="ml-4 text-red-200 hover:text-white">×</button>
                </div>
            @endif
        </div>
    @endif

<!-- Livewire Scripts -->
@livewireScripts

<!-- Main JS -->
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('app', () => ({
        init() {
            console.log('Admin dashboard initialized');
        }
    }))
})
</script>

</body>
</html>