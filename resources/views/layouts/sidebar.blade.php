<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salon de Beauté')</title>
    <script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .font-elegant {
            font-family: 'Playfair Display', serif;
        }
        
        /* Boutons principaux */
        .btn-primary {
            @apply inline-flex items-center px-4 py-3 border border-transparent text-sm font-semibold rounded-xl text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 shadow-sm hover:shadow-md;
        }
        
        .btn-secondary {
            @apply inline-flex items-center px-4 py-3 border border-gray-300 text-sm font-semibold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 shadow-sm hover:shadow-md;
        }
        
        /* Champs de formulaire */
        .form-input {
            @apply block w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200;
        }
        
        /* Cartes */
        .card {
            @apply bg-white rounded-xl shadow-sm border border-gray-200;
        }
        
        /* Glassmorphism */
        .glass-card {
            @apply bg-white bg-opacity-95 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-100;
        }
        
        /* Champs de formulaire améliorés */
        .form-input-enhanced {
            @apply w-full px-6 py-4 text-lg border-2 border-gray-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-purple-500 focus:border-purple-500 transition-all bg-white shadow-sm;
        }
        
        .form-input-enhanced:focus {
            @apply shadow-lg transform scale-[1.02];
        }
        
        /* Boutons améliorés */
        .btn-secondary-enhanced {
            @apply px-8 py-4 text-lg font-semibold text-gray-700 bg-gray-100 rounded-2xl hover:bg-gray-200 transition-all transform hover:scale-105 shadow-md;
        }
        
        .btn-primary-enhanced {
            @apply px-8 py-4 text-lg font-semibold text-white bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl hover:from-purple-700 hover:to-pink-700 transition-all transform hover:scale-105 shadow-lg;
        }
        
        /* Sidebar Styles - CORRIGÉ */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            z-index: 40;
            width: 280px;
            height: 100vh;
            background: white;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease-in-out;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .sidebar-nav {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
        }
        
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e5e7eb;
            background: white;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            color: #4b5563;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            text-decoration: none;
            font-weight: 500;
        }
        
        .sidebar-item:hover {
            background: linear-gradient(135deg, #f3e8ff 0%, #fce7f3 100%);
            color: #7c3aed;
            transform: translateX(5px);
            box-shadow: 0 4px 6px -1px rgba(139, 92, 246, 0.1);
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, #8b5cf6 0%, #ec489a 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(139, 92, 246, 0.2);
        }
        
        .sidebar-item.active svg {
            color: white;
        }
        
        .sidebar-item svg {
            width: 1.25rem;
            height: 1.25rem;
            min-width: 1.25rem;
            color: #6b7280;
            margin-right: 0.75rem;
        }
        
        .sidebar-item span {
            margin-left: 0.75rem;
            font-weight: 500;
        }
        
        /* Glassmorphism Effect for main content */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        /* Animated Gradient Border */
        .gradient-border {
            position: relative;
            background: white;
            border-radius: 24px;
        }
        
        .gradient-border::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #ff0080, #ff8c00, #40e0d0, #ff0080);
            border-radius: 26px;
            z-index: -1;
            animation: borderAnimation 3s linear infinite;
            background-size: 300% 300%;
        }
        
        @keyframes borderAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Stats Cards */
        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: scale(1.02);
        }
        
        /* Animated Counter */
        .counter {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Mobile menu button */
        .mobile-menu-btn {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 50;
            padding: 0.75rem;
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: none;
            border: none;
            cursor: pointer;
        }
        
        @media (max-width: 640px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
        }
        
        /* Main content */
        .main-content {
            margin-left: 280px;
            transition: margin-left 0.3s ease-in-out;
            z-index: 10;
            position: relative;
            min-height: 100vh;
            padding: 0;
        }
        
        /* Modals centrés dans la zone de contenu */
        .modal-centered-content {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
            padding: 1rem;
            margin-left: 280px;
        }
        
        .modal-centered-content.hidden {
            display: none;
        }
        
        @media (max-width: 640px) {
            .main-content {
                margin-left: 0;
            }
            
            .modal-centered-content {
                margin-left: 0;
            }
        }
        
        /* Scrollbar */
        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #c4b5fd;
            border-radius: 5px;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: #8b5cf6;
        }
    </style>
</head>
<body class="" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; overflow-x: hidden;">
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars text-purple-600 text-xl"></i>
    </button>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- Header avec logo -->
        <div class="sidebar-header">
            <div class="flex items-center">
                <img src="{{ asset('images/logo-salon.png') }}" alt="Logo Salon" class="h-10 w-auto mr-3">
                <div>
                    <span class="text-xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent block">Salon Pro</span>
                    <span class="text-xs text-gray-500">Système de gestion</span>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <div class="sidebar-nav">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                        </svg>
                        <span>Tableau de bord</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('rendez-vous.index') }}" class="sidebar-item {{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zM10 5a1 1 0 011 1v1H9V6a1 1 0 011-1z"/>
                        </svg>
                        <span>Rendez-vous</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('clients.index') }}" class="sidebar-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                        <span>Clients</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('services.index') }}" class="sidebar-item">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
                        </svg>
                        <span>Services</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('employees.index') }}" class="sidebar-item">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3z"/>
                        </svg>
                        <span>Équipes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('revenu.index') }}" class="sidebar-item {{ request()->routeIs('revenu.*') ? 'active' : '' }}">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </svg>
                        <span>Revenus</span>
                    </a>
                </li>
                            </ul>
        </div>
        
        <!-- Footer avec informations utilisateur -->
        <div class="sidebar-footer">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name ?? 'Utilisateur' }}</p>
                    <p class="text-xs text-gray-500 truncate">Propriétaire</p>
                </div>
                <i class="fas fa-sign-out-alt text-gray-400 cursor-pointer hover:text-purple-600 transition text-sm"></i>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script>
       // Bascule (ou Commande) du Menu Utilisateur
        document.getElementById('userMenuButton')?.addEventListener('click', function() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        });

      // Fermeture des menus déroulants lors d'un clic à l'extérieur
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('userMenu');
            const userMenuButton = document.getElementById('userMenuButton');
            
            if (userMenuButton && !userMenuButton.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
