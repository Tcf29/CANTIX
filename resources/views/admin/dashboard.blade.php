@extends("admin.adminbase")
@section("title","Dashboard - cantiX")
@section("content")

<div class="w-full max-w-7xl mx-auto py-4 md:py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Tableau de Bord</h1>
        <p class="text-gray-600 text-sm md:text-base">Bienvenue sur votre espace de gestion cantiX</p>
    </div>

    <!-- Reference Code Card - Large Featured Card -->
    <div class="mb-8 bg-gradient-to-r from-[#27AE60] to-[#1e8449] rounded-xl shadow-lg p-6 md:p-8 text-white">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex-1">
                <p class="text-green-100 text-xs md:text-sm font-semibold mb-2 uppercase tracking-wide">Code de Référence du Jour</p>
                <h2 class="text-3xl md:text-5xl font-bold break-words">
                    {{ !empty($code) ? $code : "---" }}
                </h2>
            </div>
            <div class="bg-white bg-opacity-20 p-3 md:p-4 rounded-lg flex-shrink-0">
                <i class="fa-solid fa-key text-2xl md:text-3xl"></i>
            </div>
        </div>
        <p class="text-green-100 text-xs md:text-sm">
            <i class="fa-solid fa-circle-info mr-2"></i>
            Ce code identifie les employés ayant commandé le repas du jour pour faciliter votre service.
        </p>
        @if(empty($code))
        <div class="mt-4 pt-4 border-t border-green-300">
            <p class="text-green-100 text-xs md:text-sm font-semibold mb-3">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                Aucun repas du jour défini. Veuillez en créer un pour générer un code.
            </p>
@if(in_array(auth()->user()->role,["PRESTATAIRE","ADMIN"]))              
            <a href="{{ route('create-meal') }}" class="inline-block bg-white text-[#27AE60] font-semibold py-2 px-4 rounded-lg hover:bg-green-50 transition-colors text-sm md:text-base">
                Créer un Repas <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
@endif
        </div>
        @endif
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
        <!-- Stat Card 1 - Repas du jour -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6 border-l-4 border-[#27AE60] hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs md:text-sm font-semibold mb-1">Repas du Jour</p>
                    <p class="text-2xl md:text-3xl font-bold text-gray-800">{{$stats['repas']}}</p>
                </div>
                <div class="bg-green-100 p-3 md:p-4 rounded-lg text-[#27AE60] text-lg md:text-xl">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 2 - Menus -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6 border-l-4 border-[#F39C12] hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs md:text-sm font-semibold mb-1">Menus Total</p>
                    <p class="text-2xl md:text-3xl font-bold text-gray-800">{{$stats['menus']}}</p>
                </div>
                <div class="bg-yellow-100 p-3 md:p-4 rounded-lg text-[#F39C12] text-lg md:text-xl">
                    <i class="fa-solid fa-utensils"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 - Employés -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs md:text-sm font-semibold mb-1">Utilisateurs</p>
                    <p class="text-2xl md:text-3xl font-bold text-gray-800">{{$stats['users']}}</p>
                </div>
                <div class="bg-blue-100 p-3 md:p-4 rounded-lg text-blue-600 text-lg md:text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 - Services -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs md:text-sm font-semibold mb-1">Services</p>
                    <p class="text-2xl md:text-3xl font-bold text-gray-800">{{$stats['services']}}</p>
                </div>
                <div class="bg-purple-100 p-3 md:p-4 rounded-lg text-purple-600 text-lg md:text-xl">
                    <i class="fa-solid fa-gopuram"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="bg-white rounded-lg shadow-md p-5 md:p-6 mb-8">
        <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-4 md:mb-6 flex items-center">
            <i class="fa-solid fa-bolt text-[#F39C12] mr-2"></i>
            Actions Rapides
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
            <!-- Quick Action 1 -->
             @if(in_array(auth()->user()->role,["PRESTATAIRE","ADMIN"]))  
            <a href="{{ route('create-meal') }}" class="flex items-center gap-3 p-3 md:p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg hover:shadow-md transition-all group cursor-pointer">
                <div class="bg-[#27AE60] p-2 md:p-3 rounded-lg text-white group-hover:scale-110 transition-transform flex-shrink-0">
                    <i class="fa-solid fa-plus text-sm md:text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-xs md:text-sm">Repas du Jour</p>
                    <p class="text-xs text-gray-600 truncate">Créer un nouveau</p>
                </div>
            </a>

            <!-- Quick Action 2 -->
            <a href="{{ route('create-menu') }}" class="flex items-center gap-3 p-3 md:p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg hover:shadow-md transition-all group cursor-pointer">
                <div class="bg-[#F39C12] p-2 md:p-3 rounded-lg text-white group-hover:scale-110 transition-transform flex-shrink-0">
                    <i class="fa-solid fa-plus text-sm md:text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-xs md:text-sm">Menu</p>
                    <p class="text-xs text-gray-600 truncate">Créer un nouveau</p>
                </div>
            </a>
         @endif

         @if(in_array(auth()->user()->role,["RH","ADMIN"]))  
            <!-- Quick Action 3 -->
            <a href="{{ route('create-employee') }}" class="flex items-center gap-3 p-3 md:p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg hover:shadow-md transition-all group cursor-pointer">
                <div class="bg-blue-600 p-2 md:p-3 rounded-lg text-white group-hover:scale-110 transition-transform flex-shrink-0">
                    <i class="fa-solid fa-plus text-sm md:text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-xs md:text-sm">Utilisateur</p>
                    <p class="text-xs text-gray-600 truncate">Créer un nouveau</p>
                </div>
            </a>

            <!-- Quick Action 4 -->
            <a href="{{ route('create-service') }}" class="flex items-center gap-3 p-3 md:p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg hover:shadow-md transition-all group cursor-pointer">
                <div class="bg-purple-600 p-2 md:p-3 rounded-lg text-white group-hover:scale-110 transition-transform flex-shrink-0">
                    <i class="fa-solid fa-plus text-sm md:text-base"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-800 text-xs md:text-sm">Service</p>
                    <p class="text-xs text-gray-600 truncate">Créer un nouveau</p>
                </div>
            </a>
         @endif
        </div>
    </div>

    <!-- Info Cards Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
        <!-- Info Card 1 - System Info -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-4 md:mb-5 flex items-center">
                <i class="fa-solid fa-info-circle text-[#27AE60] mr-2"></i>
                Informations Système
            </h3>
            <div class="space-y-2 md:space-y-3">
                <div class="flex justify-between items-center py-2 md:py-3 border-b border-gray-200">
                    <span class="text-gray-600 text-xs md:text-sm">Application</span>
                    <span class="font-semibold text-gray-800 text-xs md:text-sm">cantiX v1.0</span>
                </div>
                <div class="flex justify-between items-center py-2 md:py-3 border-b border-gray-200">
                    <span class="text-gray-600 text-xs md:text-sm">Date Actuelle</span>
                    <span class="font-semibold text-gray-800 text-xs md:text-sm">{{ now()->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between items-center py-2 md:py-3">
                    <span class="text-gray-600 text-xs md:text-sm">Heure</span>
                    <span class="font-semibold text-gray-800 text-xs md:text-sm">{{ now()->format('H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Info Card 2 - Quick Links -->
        <div class="bg-white rounded-lg shadow-md p-5 md:p-6">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-4 md:mb-5 flex items-center">
                <i class="fa-solid fa-link text-[#F39C12] mr-2"></i>
                Liens Utiles
            </h3>
            <div class="space-y-2 md:space-y-3">
    @if(in_array(auth()->user()->role,["PRESTATAIRE","ADMIN"]))  
                <a href="{{ route('all-meal') }}" class="block p-2 md:p-3 text-[#27AE60] hover:bg-green-50 rounded transition-colors text-xs md:text-sm font-medium">
                    <i class="fa-solid fa-arrow-right text-xs mr-2"></i>
                    Voir tous les repas du jour
                </a>
                <a href="{{ route('all-menu') }}" class="block p-2 md:p-3 text-[#F39C12] hover:bg-yellow-50 rounded transition-colors text-xs md:text-sm font-medium">
                    <i class="fa-solid fa-arrow-right text-xs mr-2"></i>
                    Voir tous les menus
                </a>
    @endif
    @if(in_array(auth()->user()->role,["RH","ADMIN"]))  
                <a href="{{ route('all-employee') }}" class="block p-2 md:p-3 text-blue-600 hover:bg-blue-50 rounded transition-colors text-xs md:text-sm font-medium">
                    <i class="fa-solid fa-arrow-right text-xs mr-2"></i>
                    Voir tous les utilisateurs
                </a>
                <a href="{{ route('all-service')}}" class="block p-2 md:p-3 text-purple-600 hover:bg-purple-50 rounded transition-colors text-xs md:text-sm font-medium">
                    <i class="fa-solid fa-arrow-right text-xs mr-2"></i>
                    Voir tous les services
                </a>
    @endif
            </div>
        </div>
    </div>
</div>

@endsection