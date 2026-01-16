<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Administration</title>

    <!-- Custom fonts for this template-->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Livewire Styles -->
    @livewireStyles

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SB Admin 2 CSS - Isolé aux pages admin -->
    <style>
        /* Classes Bootstrap de base disponibles globalement */
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
        }

        /* Styles pour les titres de page admin */
        .page-title {
            font-size: 1.5rem;
            line-height: 2rem;
            font-weight: 700;
            color: rgb(17 24 39);
        }

        .page-subtitle {
            margin-top: 0.5rem;
            color: rgb(75 85 99);
        }

        @media (min-width: 576px) {
            .container {
                max-width: 540px;
            }
        }

        @media (min-width: 768px) {
            .container {
                max-width: 720px;
            }
        }

        @media (min-width: 992px) {
            .container {
                max-width: 960px;
            }
        }

        @media (min-width: 1200px) {
            .container {
                max-width: 1140px;
            }
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col, .col-1, .col-2, .col-3, .col-4, .col-5, .col-6, .col-7, .col-8, .col-9, .col-10, .col-11, .col-12,
        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12,
        .col-md-1, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-md-10, .col-md-11, .col-md-12,
        .col-lg-1, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-10, .col-lg-11, .col-lg-12,
        .col-xl-1, .col-xl-2, .col-xl-3, .col-xl-4, .col-xl-5, .col-xl-6, .col-xl-7, .col-xl-8, .col-xl-9, .col-xl-10, .col-xl-11, .col-xl-12 {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
        }

        /* Classes spécifiques pour les breakpoints */
        @media (min-width: 576px) {
            .col-sm-1 { width: 8.333333%; }
            .col-sm-2 { width: 16.666667%; }
            .col-sm-3 { width: 25%; }
            .col-sm-4 { width: 33.333333%; }
            .col-sm-5 { width: 41.666667%; }
            .col-sm-6 { width: 50%; }
            .col-sm-7 { width: 58.333333%; }
            .col-sm-8 { width: 66.666667%; }
            .col-sm-9 { width: 75%; }
            .col-sm-10 { width: 83.333333%; }
            .col-sm-11 { width: 91.666667%; }
            .col-sm-12 { width: 100%; }
        }

        @media (min-width: 768px) {
            .col-md-1 { width: 8.333333%; }
            .col-md-2 { width: 16.666667%; }
            .col-md-3 { width: 25%; }
            .col-md-4 { width: 33.333333%; }
            .col-md-5 { width: 41.666667%; }
            .col-md-6 { width: 50%; }
            .col-md-7 { width: 58.333333%; }
            .col-md-8 { width: 66.666667%; }
            .col-md-9 { width: 75%; }
            .col-md-10 { width: 83.333333%; }
            .col-md-11 { width: 91.666667%; }
            .col-md-12 { width: 100%; }
        }

        @media (min-width: 992px) {
            .col-lg-1 { width: 8.333333%; }
            .col-lg-2 { width: 16.666667%; }
            .col-lg-3 { width: 25%; }
            .col-lg-4 { width: 33.333333%; }
            .col-lg-5 { width: 41.666667%; }
            .col-lg-6 { width: 50%; }
            .col-lg-7 { width: 58.333333%; }
            .col-lg-8 { width: 66.666667%; }
            .col-lg-9 { width: 75%; }
            .col-lg-10 { width: 83.333333%; }
            .col-lg-11 { width: 91.666667%; }
            .col-lg-12 { width: 100%; }
        }

        @media (min-width: 1200px) {
            .col-xl-1 { width: 8.333333%; }
            .col-xl-2 { width: 16.666667%; }
            .col-xl-3 { width: 25%; }
            .col-xl-4 { width: 33.333333%; }
            .col-xl-5 { width: 41.666667%; }
            .col-xl-6 { width: 50%; }
            .col-xl-7 { width: 58.333333%; }
            .col-xl-8 { width: 66.666667%; }
            .col-xl-9 { width: 75%; }
            .col-xl-10 { width: 83.333333%; }
            .col-xl-11 { width: 91.666667%; }
            .col-xl-12 { width: 100%; }
        }

        /* Classes utilitaires Bootstrap courantes */
        .mb-4 { margin-bottom: 1.5rem !important; }
        .text-center { text-align: center !important; }
        .text-uppercase { text-transform: uppercase !important; }
        .text-muted { color: #6c757d !important; }
        .d-flex { display: flex !important; }
        .justify-content-center { justify-content: center !important; }
        .align-items-center { align-items: center !important; }
        .flex-column { flex-direction: column !important; }
        .mb-0 { margin-bottom: 0 !important; }
        .h3 { font-size: 1.75rem; font-weight: 500; }
        .portfolio-item { margin-bottom: 30px; }
        .portfolio-link { display: block; position: relative; overflow: hidden; }
        .portfolio-hover { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(78, 115, 223, 0.9); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; }
        .portfolio-link:hover .portfolio-hover { opacity: 1; }
        .portfolio-hover-content { text-align: center; color: white; }
        .fas { font-family: "Font Awesome 6 Free"; font-weight: 900; }
        .fa-3x { font-size: 3em; }
        .img-fluid { max-width: 100%; height: auto; }
        .portfolio-caption { padding: 25px; background: white; }
        .portfolio-caption-heading { font-size: 1.5rem; font-weight: 700; margin-bottom: 10px; }
        .portfolio-caption-subheading { font-size: 0.9rem; color: #6c757d; }

        /* Variables CSS isolées aux pages admin */
        .admin-layout {
            --bs-primary: #4e73df;
            --bs-secondary: #858796;
            --bs-success: #1cc88a;
            --bs-info: #36b9cc;
            --bs-warning: #f6c23e;
            --bs-danger: #e74a3b;
            --bs-light: #f8f9fc;
            --bs-dark: #5a5c69;
        }

        .admin-layout body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }

        .admin-layout .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1050;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .admin-layout .sidebar .nav-item .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
        }

        .admin-layout .sidebar .nav-item .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .admin-layout .sidebar .nav-item.active .nav-link {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.2);
        }

        .admin-layout .topbar {
            height: 4.375rem !important;
            background-color: #fff !important;
            border-bottom: 1px solid #e3e6f0 !important;
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            left: 250px !important;
            z-index: 1060 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
        }

        .admin-layout #content-wrapper {
            margin-left: 250px !important;
            padding-top: 4.375rem !important;
            padding-bottom: 0 !important;
            min-height: calc(100vh - 4.375rem) !important;
            background-color: #fff !important;
        }

        .admin-layout #content-wrapper .container-fluid {
            padding: 1.25rem !important;
            max-width: none !important;
            margin-left: 0 !important;
            width: 100% !important;
        }

        /* Styles généraux disponibles pour tout le site */
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .admin-layout .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .admin-layout .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
        }

        /* Boutons disponibles globalement */
        .btn-primary {
            background-color: #4e73df !important;
            border-color: #4e73df !important;
        }

        .btn-primary:hover {
            background-color: #2e59d9 !important;
            border-color: #2653a0 !important;
        }

        .admin-layout .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .admin-layout .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653a0;
        }

        .admin-layout .table th {
            border-top: none;
            font-weight: 600;
            color: #858796;
        }

        .admin-layout .breadcrumb {
            background-color: #eaecf4;
            border-radius: 0.35rem;
        }

        .admin-layout .dropdown-menu {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .admin-layout .badge {
            font-size: 0.75rem;
        }

        /* Custom scrollbar */
        .admin-layout ::-webkit-scrollbar {
            width: 8px;
        }

        .admin-layout ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .admin-layout ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .admin-layout ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Form controls */
        .admin-layout .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        /* Alert styles */
        .admin-layout .alert {
            border-radius: 0.35rem;
            border: none;
        }

        .admin-layout .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .admin-layout .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .admin-layout .alert-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .admin-layout .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        /* Loading states */
        .admin-layout .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Indicateur visuel pour les formulaires modifiés */
        .admin-layout .form-changed {
            border-left: 4px solid #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.05) !important;
        }

        .admin-layout .form-changed .card-header {
            background-color: rgba(255, 193, 7, 0.1) !important;
            border-bottom-color: rgba(255, 193, 7, 0.3) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-layout .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .admin-layout .topbar {
                left: 0;
            }

            .admin-layout .sidebar {
                z-index: 1060;
            }

            .admin-layout #content-wrapper {
                margin-left: 0;
                margin-top: 4.375rem;
            }

            .admin-layout #content-wrapper .container-fluid {
                padding: 1rem;
            }

            .admin-layout .sidebar .nav-item .nav-link {
                padding: 1rem;
            }
        }

        /* Styles pour les titres de page admin */
        .page-title {
            font-size: 1.5rem;
            line-height: 2rem;
            font-weight: 700;
            color: rgb(17 24 39);
        }

        .page-subtitle {
            margin-top: 0.5rem;
            color: rgb(75 85 99);
        }
    </style>
</head>
<body id="page-top" class="admin-layout">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-dance"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Danse Admin</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Gestion du contenu
            </div>

            <!-- Nav Item - Cours -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.cours') }}">
                    <i class="fas fa-fw fa-graduation-cap"></i>
                    <span>Cours</span>
                </a>
            </li>

            <!-- Nav Item - Professeurs -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.professeurs') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Professeurs</span>
                </a>
            </li>

            <!-- Nav Item - Stages -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.stages') }}">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Stages</span>
                </a>
            </li>

            <!-- Nav Item - Danse -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.danses') }}">
                    <i class="fas fa-fw fa-music"></i>
                    <span>Danses</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Médias & Contenu
            </div>

            <!-- Nav Item - Slides -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.slides') }}">
                    <i class="fas fa-fw fa-images"></i>
                    <span>Slides</span>
                </a>
            </li>

            <!-- Nav Item - Médias -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.media') }}">
                    <i class="fas fa-fw fa-photo-video"></i>
                    <span>Médiathèque</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Configuration
            </div>

            <!-- Nav Item - Tarifs -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.tarifs') }}">
                    <i class="fas fa-fw fa-euro-sign"></i>
                    <span>Tarifs</span>
                </a>
            </li>

            <!-- Nav Item - FAQ -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.faq') }}">
                    <i class="fas fa-fw fa-question-circle"></i>
                    <span>FAQ</span>
                </a>
            </li>

            <!-- Nav Item - Contacts -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.contacts') }}">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Contacts</span>
                </a>
            </li>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light topbar shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ Auth::user()->name ?? 'Admin' }}
                                </span>
                                <i class="fas fa-user-circle fa-lg"></i>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @if(session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; {{ date('Y') }} Danse Normandie - Administration</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Livewire Scripts -->
    @livewireScripts

    <!-- Custom scripts for all pages-->
    <script>
        // Toggle the side navigation
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarToggleTop = document.getElementById('sidebarToggleTop');
            const sidebar = document.querySelector('.sidebar');

            function toggleSidebar() {
                sidebar.classList.toggle('toggled');
                document.querySelector('.content-wrapper').classList.toggle('toggled');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            if (sidebarToggleTop) {
                sidebarToggleTop.addEventListener('click', toggleSidebar);
            }

            // Close alerts automatically
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Système de détection des modifications non sauvegardées
            let formChanged = false;
            let originalFormData = {};

            // Fonction pour détecter les changements dans les formulaires
            function setupFormChangeDetection() {
                const forms = document.querySelectorAll('form');
                forms.forEach(function(form) {
                    // Stocker les valeurs originales
                    const formData = new FormData(form);
                    originalFormData[form.id || 'main-form'] = {};
                    for (let [key, value] of formData.entries()) {
                        originalFormData[form.id || 'main-form'][key] = value;
                    }

                    // Écouter les changements
                    const inputs = form.querySelectorAll('input, textarea, select');
                    inputs.forEach(function(input) {
                        input.addEventListener('input', function() {
                            formChanged = true;
                            // Marquer le formulaire comme modifié visuellement
                            form.classList.add('form-changed');
                        });

                        input.addEventListener('change', function() {
                            formChanged = true;
                            form.classList.add('form-changed');
                        });
                    });

                    // Réinitialiser le flag quand le formulaire est soumis
                    form.addEventListener('submit', function() {
                        formChanged = false;
                        form.classList.remove('form-changed');
                    });
                });
            }

            // Avertissement avant de quitter la page
            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = 'Vous avez des modifications non sauvegardées. Voulez-vous vraiment quitter cette page ?';
                    return e.returnValue;
                }
            });

            // Gestion des liens et boutons pour éviter la perte de données
            document.addEventListener('click', function(e) {
                // Vérifier si c'est un lien qui va quitter la page
                if (formChanged && e.target.closest('a') && !e.target.closest('a').hasAttribute('data-ignore-changes')) {
                    const link = e.target.closest('a');
                    const href = link.getAttribute('href');

                    // Ne pas bloquer les liens internes ou les ancres
                    if (href && (href.startsWith('#') || href.startsWith('javascript:') || href.includes(window.location.hostname))) {
                        return;
                    }

                    // Afficher une confirmation
                    if (!confirm('Vous avez des modifications non sauvegardées. Voulez-vous vraiment quitter cette page ?')) {
                        e.preventDefault();
                        return false;
                    }
                }

                // Gestion spéciale pour les boutons de retour
                if (formChanged && e.target.closest('button[type="button"]') && e.target.closest('button[type="button"]').classList.contains('btn-secondary')) {
                    if (!confirm('Vous avez des modifications non sauvegardées. Voulez-vous vraiment annuler ?')) {
                        e.preventDefault();
                        return false;
                    }
                }
            });

            // Initialiser la détection au chargement de la page
            setupFormChangeDetection();

            // Support pour les formulaires chargés dynamiquement (Livewire, etc.)
            document.addEventListener('livewire:loaded', function() {
                setupFormChangeDetection();
            });

            // Fonction pour marquer manuellement un formulaire comme non modifié
            window.markFormAsSaved = function(formId = null) {
                formChanged = false;
                if (formId) {
                    const form = document.getElementById(formId);
                    if (form) {
                        form.classList.remove('form-changed');
                    }
                } else {
                    document.querySelectorAll('form').forEach(function(form) {
                        form.classList.remove('form-changed');
                    });
                }
            };
                if (isApplyingDraft) {
                    return; // Sauvegarde ignorée pendant l'application de brouillon
                }

                const forms = document.querySelectorAll('form');
                forms.forEach(function(form) {
                    const formData = new FormData(form);
                    const draftKey = 'form_draft_' + window.location.pathname;

                    // Convertir FormData en objet pour le stockage
                    const draftData = {};
                    for (let [key, value] of formData.entries()) {
                        draftData[key] = value;
                    }

                    // Sauvegarder dans localStorage
                    localStorage.setItem(draftKey, JSON.stringify(draftData));
                    lastAutoSave = Date.now();
                    formChanged = false; // Réinitialiser le flag après sauvegarde automatique
                });
            }

