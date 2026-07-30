<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title")</title>
    @vite(["resources/css/app.css","resources/js/app.js"])
    <style>
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 80px;
            height: calc(100vh - 80px);
            z-index: 1000;
            overflow-y: auto;
            width: 288px;
            display: flex;
            flex-direction: column;
            background-color: white;
            border-right: 1px solid #e5e7eb;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .sidebar-active {
            color: #27AE60;
            font-weight: bold;
            background-color: #f0f8f5;
            border-left: 4px solid #27AE60;
            padding-left: calc(1.25rem - 4px);
        }

        .submenu-active {
            color: #27AE60;
            font-weight: 600;
        }

        .submenu-arrow {
            transition: transform 0.3s ease;
        }

        .submenu-arrow.rotate {
            transform: rotate(180deg);
        }

        #main-content {
            margin-left: 288px;
            margin-top: 80px;
        }

        /* Scrollbar Styles */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .header-fixed {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 999;
            width: 100%;
            height: 80px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 80px;
                height: calc(100vh - 80px);
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                width: 280px;
                display: flex;
                flex-direction: column;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            #main-content {
                margin-left: 0 !important;
                margin-top: 80px;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
@php
$route=request()->route()->getName();
@endphp
<div class="flex flex-col min-h-screen">
    <!-- Overlay for mobile menu -->
    <div id="sidebar-overlay" class="md:hidden hidden fixed inset-0 bg-black opacity-50 z-30"></div>
    
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar">
        <!-- Logo Section -->
        <div class="px-6 py-6 border-b border-gray-200 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-1">
                <span class="text-[#27AE60] text-2xl md:text-3xl font-semibold">canti</span>
                <span class="text-[#F39C12] text-2xl md:text-3xl font-bold">X</span>
            </a>
            <button id="sidebar-close" class="md:hidden text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-2">
            <!-- Dashboard Link -->
            <div>
                <a href="{{ route('dashboard') }}" @class([
                    "flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100",
                    "sidebar-active" => $route === "dashboard"
                ])>
                    <i class="fa-solid fa-home text-lg"></i>
                    <span>Dashboard</span>
                </a>
            </div>
@if(in_array(auth()->user()->role,["RH","ADMIN"]))              
            <!-- Consommation Employés -->
            <div>
                <a href="{{ route('consommation') }}" @class([
                    "flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100",
                    "sidebar-active" => $route === "consommation"
                ])>
                    <i class="fa-solid fa-chart-simple text-lg"></i>
                    <span>Consommation</span>
                </a>
            </div>
            
            <!-- Paiement Prestataire -->
            <div>
                <a href="{{ route('payement') }}" @class([
                    "flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100",
                    "sidebar-active" => $route === "payement"
                ])>
                    <i class="fa-solid fa-dollar-sign text-lg"></i>
                    <span>Paiement</span>
                </a>
            </div>
@endif            
@if(in_array(auth()->user()->role,["PRESTATAIRE","ADMIN"]))           
            <!-- Menu Submenu -->
            <div>
                <button class="menu-toggle w-full flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100" data-target="#menu-submenu">
                    <i class="fa-solid fa-utensils text-lg"></i>
                    <span class="flex-1 text-left">Menu</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow text-sm"></i>
                </button>
                <div id="menu-submenu" class="hidden ml-4 space-y-2 py-2 border-l-2 border-gray-300">
                    <a href="{{ route('create-menu') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "create-menu"
                    ])>
                        <i class="fa-solid fa-plus text-xs"></i> <span>Créer</span>
                    </a>
                    <a href="{{ route('all-menu') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "all-menu"
                    ])>
                        <i class="fa-solid fa-list text-xs"></i> <span>Tous</span>
                    </a>
                </div>
            </div>
            
            <!-- Repas du Jour Submenu -->
            <div>
                <button class="menu-toggle w-full flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100" data-target="#meal-submenu">
                    <i class="fa-solid fa-bowl-food text-lg"></i>
                    <span class="flex-1 text-left">Repas du Jour</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow text-sm"></i>
                </button>
                <div id="meal-submenu" class="hidden ml-4 space-y-2 py-2 border-l-2 border-gray-300">
                    <a href="{{ route('create-meal') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "create-meal"
                    ])>
                        <i class="fa-solid fa-plus text-xs"></i> <span>Créer</span>
                    </a>
                    <a href="{{ route('all-meal') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "all-meal"
                    ])>
                        <i class="fa-solid fa-list text-xs"></i> <span>Tous</span>
                    </a>
                </div>
            </div>
 @endif  
 @if(in_array(auth()->user()->role,["RH","ADMIN"]))           
            <!-- Utilisateurs Submenu -->
            <div>
                <button class="menu-toggle w-full flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100" data-target="#employee-submenu">
                    <i class="fa-solid fa-users text-lg"></i>
                    <span class="flex-1 text-left">Utilisateurs</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow text-sm"></i>
                </button>
                <div id="employee-submenu" class="hidden ml-4 space-y-2 py-2 border-l-2 border-gray-300">
                    <a href="{{ route('create-employee') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "create-employee"
                    ])>
                        <i class="fa-solid fa-plus text-xs"></i> <span>Créer</span>
                    </a>
                    <a href="{{ route('all-employee') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "all-employee"
                    ])>
                        <i class="fa-solid fa-list text-xs"></i> <span>Tous</span>
                    </a>
                </div>
            </div>            
            <!-- Services Submenu -->
            <div>
                <button class="menu-toggle w-full flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all hover:bg-gray-100" data-target="#service-submenu">
                    <i class="fa-solid fa-gopuram text-lg"></i>
                    <span class="flex-1 text-left">Services</span>
                    <i class="fa-solid fa-chevron-down submenu-arrow text-sm"></i>
                </button>
                <div id="service-submenu" class="hidden ml-4 space-y-2 py-2 border-l-2 border-gray-300">
                    <a href="{{ route('create-service') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "create-service"
                    ])>
                        <i class="fa-solid fa-plus text-xs"></i> <span>Créer</span>
                    </a>
                    <a href="{{ route('all-service') }}" @class([
                        "block px-4 py-2 text-gray-600 text-sm hover:text-[#27AE60] transition-colors",
                        "submenu-active" => $route === "all-service"
                    ])>
                        <i class="fa-solid fa-list text-xs"></i> <span>Tous</span>
                    </a>
                </div>
            </div>
@endif
        </nav>
    </aside>
    
    <!-- Main Content -->
    <div id="main-content" class="flex-1 flex flex-col">
        <!-- Header -->
        <header class="header-fixed bg-white border-b border-gray-200 shadow-sm">
            <div class="flex justify-between items-center h-20 px-4 md:px-8">
                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle" class="md:hidden p-2 bg-[#27AE60] text-white rounded-lg hover:bg-[#1e8449] transition-colors">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>

                <!-- Spacer for desktop -->
                <div class="hidden md:block flex-1"></div>
                
                <!-- User Actions -->
                <div class="flex items-center gap-1 md:gap-4 ml-auto">
                    <!-- Logout Button -->
                    <a href="{{route('compte-logoutUser',['user'=>auth()->user()->id])}}" class="flex items-center gap-2 px-2 md:px-4 py-2 rounded-lg text-gray-700 hover:bg-[#F39C12] hover:text-white transition-all font-semibold text-xs md:text-base whitespace-nowrap">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="inline">Déconnexion</span>
                    </a>
                    
                    <a href="{{ route('profile',['admin'=>auth()->user()->id]) }}" class="flex items-center gap-2 px-2 md:px-4 py-2 rounded-lg text-gray-700 hover:bg-[#27AE60] hover:text-white transition-all font-semibold text-xs md:text-base whitespace-nowrap">
                        <i class="fa-solid fa-user"></i>
                        <span class="inline">Compte</span>
                    </a>
                </div>
            </div>
        </header>
        
        <!-- Content Area -->
        <main id="content" class="flex-1 overflow-auto p-4 md:p-8 bg-gray-50">
            @yield("content")
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const sidebarClose = document.getElementById('sidebar-close');
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                sidebar.classList.add('show');
                sidebarOverlay.classList.remove('hidden');
            });
        }
        
        if (sidebarClose) {
            sidebarClose.addEventListener('click', function() {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.add('hidden');
            });
        }
        
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.add('hidden');
            });
        }
        
        // Submenu toggles
        const menuToggles = document.querySelectorAll('.menu-toggle');
        menuToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const submenu = document.querySelector(targetId);
                const arrow = this.querySelector('.submenu-arrow');
                
                if (submenu.classList.contains('hidden')) {
                    submenu.classList.remove('hidden');
                    if (arrow) arrow.classList.add('rotate');
                } else {
                    submenu.classList.add('hidden');
                    if (arrow) arrow.classList.remove('rotate');
                }
            });
        });
        
        // Auto-open submenus based on current route
        const currentRoute = '{{ $route }}';
        
        const routeMap = {
            'menu-submenu': ['all-menu', 'create-menu'],
            'meal-submenu': ['all-meal', 'create-meal'],
            'employee-submenu': ['all-employee', 'create-employee'],
            'service-submenu': ['all-service', 'create-service']
        };
        
        for (const [submenuId, routes] of Object.entries(routeMap)) {
            if (routes.includes(currentRoute)) {
                const submenu = document.getElementById(submenuId);
                const arrow = document.querySelector(`[data-target="#${submenuId}"] .submenu-arrow`);
                if (submenu) submenu.classList.remove('hidden');
                if (arrow) arrow.classList.add('rotate');
            }
        }
    });
</script>
</body>
</html>