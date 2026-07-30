@extends("admin.adminbase")
@section("title","Tous les repas du jour - cantiX")
@section("content")

<div class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section with Gradient -->
        <div class="mb-12 bg-gradient-to-r from-[#27AE60] to-[#1e8449] rounded-2xl shadow-lg p-8 text-white">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <i class="fa-solid fa-bowl-food text-4xl"></i>
                        <h1 class="text-4xl md:text-5xl font-black">Repas du Jour</h1>
                    </div>
                    <p class="text-green-50 text-lg">Gérez les menus quotidiens et la disponibilité</p>
                </div>
                <a href="{{ route('create-meal') }}" class="w-full md:w-auto bg-white text-[#27AE60] px-6 md:px-8 py-3 rounded-xl font-bold hover:bg-green-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center gap-2 text-sm md:text-base">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Ajouter un repas</span>
                </a>
            </div>
        </div>

        <!-- Stats Card -->
        @if(count($meals) > 0)
        <div class="mb-12">
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Total de repas enregistrés</p>
                        <p class="text-4xl font-bold text-gray-800">{{ count($meals) }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-xl">
                        <i class="fa-solid fa-rectangle-list text-3xl text-[#27AE60]"></i>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Table Section -->
        @if(count($meals) > 0)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Mobile Responsive Cards View -->
            <div class="hidden md:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm md:text-base">
                        <thead>
                            <tr class="bg-gradient-to-r from-[#27AE60] to-[#1e8449] text-white">
                                <th class="px-4 md:px-6 py-4 text-left font-bold">#</th>
                                <th class="px-4 md:px-6 py-4 text-left font-bold">Menu</th>
                                <th class="px-4 md:px-6 py-4 text-center font-bold">Plats</th>
                                <th class="px-4 md:px-6 py-4 text-center font-bold">Date</th>
                                <th class="px-4 md:px-6 py-4 text-center font-bold">Code Référence</th>
                                <th class="px-4 md:px-6 py-4 text-center font-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php 
                                $i = 0;
                            @endphp
                            @forelse($meals as $meal)
                            @php 
                                $i += 1;
                                $isToday = $meal->created_at->format('d-m-y') == date('d-m-y');
                            @endphp
                            <tr class="hover:bg-green-50 transition-colors">
                                <td class="px-4 md:px-6 py-4 text-gray-800 font-bold">{{ $i }}</td>
                                <td class="px-4 md:px-6 py-4">
                                    <div class="font-semibold text-gray-800">{{ $meal->menu->name_menu }}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="fa-solid fa-chef-hat mr-1"></i>
                                        {{ $meal->menu->prestataire->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-4 md:px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-bold">
                                        <i class="fa-solid fa-plate-wheat"></i>
                                        {{ $meal->nbre_plats_jour }}
                                    </span>
                                </td>
                                <td class="px-4 md:px-6 py-4 text-center text-gray-600 font-semibold">
                                    {{ $meal->created_at->locale('fr')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 md:px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-lg text-sm font-bold">
                                        {{ $meal->code_reference }}
                                    </span>
                                </td>
                                <td class="px-4 md:px-6 py-4 text-center">
                                    @if($isToday)
                                    <a href="{{ route('edit-meal', ['meal' => $meal->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-[#F39C12] to-[#E67E22] text-white rounded-lg font-bold hover:shadow-lg transition-all transform hover:scale-105">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Modifier</span>
                                    </a>
                                    @else
                                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-lg font-bold">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Terminé</span>
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y">
                @php 
                    $i = 0;
                @endphp
                @forelse($meals as $meal)
                @php 
                    $i += 1;
                    $isToday = $meal->created_at->format('d-m-y') == date('d-m-y');
                @endphp
                <div class="p-4 hover:bg-green-50 transition-colors">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 text-lg">{{ $meal->menu->name_menu }}</h3>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fa-solid fa-chef-hat mr-1"></i>
                                {{ $meal->menu->prestataire->name ?? 'N/A' }}
                            </p>
                        </div>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">
                            {{ $meal->code_reference }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                        <div class="bg-blue-50 p-2 rounded">
                            <p class="text-gray-600 text-xs">Plats</p>
                            <p class="font-bold text-blue-800">{{ $meal->nbre_plats_jour }}</p>
                        </div>
                        <div class="bg-gray-100 p-2 rounded">
                            <p class="text-gray-600 text-xs">Date</p>
                            <p class="font-bold text-gray-800">{{ $meal->created_at->locale('fr')->translatedFormat('d M') }}</p>
                        </div>
                    </div>

                    @if($isToday)
                    <a href="{{ route('edit-meal', ['meal' => $meal->id]) }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-gradient-to-r from-[#F39C12] to-[#E67E22] text-white rounded-lg font-bold hover:shadow-lg transition-all">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Modifier</span>
                    </a>
                    @else
                    <div class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-green-100 text-green-700 rounded-lg font-bold">
                        <i class="fa-solid fa-check-circle"></i>
                        <span>Terminé</span>
                    </div>
                    @endif
                </div>
                @empty
                @endforelse
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg p-16 text-center">
            <div class="mb-6">
                <i class="fa-solid fa-inbox text-8xl text-gray-300 block mb-4"></i>
            </div>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Aucun repas enregistré</h3>
            <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                Aucun repas du jour n'a été créé. Commencez par ajouter le premier repas de la journée.
            </p>
            <a 
                href="{{ route('create-meal') }}" 
                class="inline-flex items-center gap-3 bg-gradient-to-r from-[#27AE60] to-[#1e8449] text-white px-8 py-4 rounded-xl font-bold hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-lg"
            >
                <i class="fa-solid fa-circle-plus"></i>
                <span>Ajouter le premier repas</span>
            </a>
        </div>
        @endif
    </div>
</div>

@endsection