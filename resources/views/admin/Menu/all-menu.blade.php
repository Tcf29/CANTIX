@extends("admin.adminbase")
@section("title","Tous les menus - cantiX")
@section("content")

<div class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section avec Gradient -->
        <div class="mb-12 bg-gradient-to-r from-[#F39C12] to-[#E67E22] rounded-2xl shadow-lg p-8 text-white">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <i class="fa-solid fa-utensils text-4xl"></i>
                        <h1 class="text-4xl md:text-5xl font-black">Gestion des Menus</h1>
                    </div>
                    <p class="text-orange-50 text-lg">Créez et gérez les menus de votre cantine</p>
                </div>
                <a href="{{ route('create-menu') }}" class="w-full md:w-auto bg-white text-[#F39C12] px-6 md:px-8 py-3 rounded-xl font-bold hover:bg-orange-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center gap-2 text-sm md:text-base">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Ajouter un menu</span>
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        @if(count($allMenu) > 0)
        <div class="mb-12 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-orange-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Total de menus</p>
                        <p class="text-4xl font-bold text-gray-800">{{ count($allMenu) }}</p>
                    </div>
                    <div class="bg-orange-100 p-4 rounded-xl">
                        <i class="fa-solid fa-list text-3xl text-[#F39C12]"></i>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Grille des Menus -->
        @if(count($allMenu) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($allMenu as $menu)
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <!-- Image Container -->
                <div class="relative h-56 md:h-64 bg-gradient-to-br from-gray-300 to-gray-400 overflow-hidden">
                    <img 
                        src="{{$menu->imageUrl()}}" 
                        alt="{{$menu->name_menu}}" 
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                    >
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-50 transition-all duration-300"></div>
                    
                    <!-- Overlay Badge -->
                    <div class="absolute top-4 right-4 bg-[#F39C12] text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">
                        <i class="fa-solid fa-check mr-1"></i>
                        Actif
                    </div>
                </div>

                <!-- Menu Info -->
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-[#F39C12] transition-colors">
                        {{ $menu->name_menu }}
                    </h3>
                    
                    <!-- Prestataire Info -->
                    <div class="mb-6 p-3 bg-orange-50 rounded-lg">
                        <p class="text-xs text-gray-600 font-semibold mb-1">
                            <i class="fa-solid fa-chef-hat mr-2 text-[#F39C12]"></i>Prestataire
                        </p>
                        <p class="text-gray-800 font-semibold">{{ $menu->prestataire->name ?? 'Non défini' }} {{ $menu->prestataire->surname ?? '' }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <a 
                            href="{{ route('edit-menu', ['menu' => $menu->id]) }}" 
                            class="flex-1 bg-gradient-to-r from-[#F39C12] to-[#E67E22] text-white px-4 py-3 rounded-lg font-bold hover:shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2 text-sm"
                        >
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Modifier</span>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg p-16 text-center">
            <div class="mb-6">
                <i class="fa-solid fa-inbox text-8xl text-gray-300 block mb-4"></i>
            </div>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Aucun menu enregistré</h3>
            <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                Aucun menu n'a encore été créé. Commencez par ajouter votre premier menu pour enrichir votre catalogue.
            </p>
            <a 
                href="{{ route('create-menu') }}" 
                class="inline-flex items-center gap-3 bg-gradient-to-r from-[#F39C12] to-[#E67E22] text-white px-8 py-4 rounded-xl font-bold hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-lg"
            >
                <i class="fa-solid fa-circle-plus"></i>
                <span>Créer le premier menu</span>
            </a>
        </div>
        @endif
    </div>
</div>

@endsection