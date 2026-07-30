@extends("admin.adminbase")
@section("title",$meal->exists ? "Modifier un repas - cantiX":"Créer un repas - cantiX")
@section("content")

<div class="w-full min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('all-meal') }}" class="text-[#27AE60] hover:text-[#1e8449] transition-colors">
                    <i class="fa-solid fa-arrow-left text-2xl"></i>
                </a>
                <h1 class="text-4xl md:text-5xl font-black text-gray-800">
                    {{$meal->exists ? "Modifier le repas" : "Ajouter un repas du jour"}}
                </h1>
            </div>
            <p class="text-gray-600 text-lg ml-14">{{$meal->exists ? "Mettez à jour les détails du repas" : "Configurez le menu de la journée"}}</p>
        </div>

        <!-- Alert Messages -->
        @if(session("success"))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-check-circle text-2xl text-green-500"></i>
                <div>
                    <p class="text-green-900 font-bold text-lg">Succès!</p>
                    <p class="text-green-700">{{session("success")}}</p>
                </div>
            </div>
        </div>
        @endif

        @if(session("erreur"))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-exclamation-circle text-2xl text-red-500"></i>
                <div>
                    <p class="text-red-900 font-bold text-lg">Erreur</p>
                    <p class="text-red-700">{{session("erreur")}}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Form Container -->
        <form method="post" action="{{ route($meal->exists? "edit-meal":"create-meal", ["meal"=>$meal->id]) }}" class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
            @csrf
            
            <div class="space-y-8">
                <!-- Selection du Menu -->
                <div>
                    @if(!$meal->exists)
                    <label for="menu" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-bowl-food mr-2 text-[#27AE60]"></i>Sélectionner le menu
                    </label>
                    <select 
                        name="id_menu" 
                        id="menu" 
                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-[#27AE60] focus:ring-2 focus:ring-green-200 outline-none transition-all text-lg" 
                        required
                    >
                        <option value="" selected disabled>-- Choisir un menu --</option>
                        @foreach($menus as $menuItem)
                        <option 
                            @selected($meal->id_menu == $menuItem->id)
                            value="{{$menuItem->id}}"
                        >
                            {{mb_strtoupper($menuItem->name_menu)}}
                        </option>
                        @endforeach
                    </select>
                    @else
                     <label for="menu" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-bowl-food mr-2 text-[#27AE60]"></i>Nom du menu
                    </label>
                     <select 
                        name="id_menu" 
                        id="menu" 
                        class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-[#27AE60] focus:ring-2 focus:ring-green-200 outline-none transition-all text-lg" 
                        required
                    >
                        <option selected value={{$meal->id_menu}}>{{$meal->menu->name_menu}}</option>
                    </select>
                    @endif
                    @error("id_menu")
                    <p class="mt-2 text-red-500 font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-exclamation-circle"></i>{{$message}}
                    </p>
                    @enderror
                </div>

                <!-- Nombre de plats -->
                <div>
                    <label for="nombre_plats" class="block text-lg font-bold text-gray-800 mb-3">
                        <i class="fa-solid fa-plate-wheat mr-2 text-[#27AE60]"></i>Nombre de plats maximum
                    </label>
                    <div class="relative">
                        <input 
                            type="number" 
                            name="nbre_plats_jour" 
                            id="nombre_plats" 
                            placeholder="Ex: 50" 
                            class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-[#27AE60] focus:ring-2 focus:ring-green-200 outline-none transition-all text-lg" 
                            min="1" 
                            required 
                            value="{{old('nbre_plats_jour',$meal->nbre_plats_jour)}}"
                        >
                    </div>
                    @error("nbre_plats_jour")
                    <p class="mt-2 text-red-500 font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-exclamation-circle"></i>{{$message}}
                    </p>
                    @enderror
                    
                    <!-- Info Box -->
                    <div class="mt-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4">
                        <p class="text-blue-900 font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-info-circle"></i>
                            Information
                        </p>
                        <p class="text-blue-700 mt-2 text-sm">
                            Le nombre de plats maximum peut être ajusté en temps réel en fonction de l'évolution de la demande. Cette valeur est flexible et peut être modifiée à tout moment.
                        </p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t-2 border-gray-200">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-[#27AE60] to-[#1e8449] text-white px-8 py-4 font-bold text-lg md:text-xl rounded-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-3"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{$meal->exists ? "Mettre à jour le repas" : "Ajouter le repas"}}
                    </button>
                </div>
            </div>
        </form>

        <!-- Additional Info Card -->
        <div class="mt-8 bg-green-50 border-l-4 border-green-500 rounded-2xl p-6 shadow-md">
            <h3 class="text-lg font-bold text-green-900 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-lightbulb text-green-600"></i>
                Conseils d'utilisation
            </h3>
            <ul class="space-y-2 text-green-700">
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-green-600 mt-1"></i>
                    <span>Définissez le nombre de plats en fonction de votre estimation de la demande</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-green-600 mt-1"></i>
                    <span>Vous pouvez augmenter ou diminuer la quantité pendant la journée</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-green-600 mt-1"></i>
                    <span>Un seul repas peut être actif par jour</span>
                </li>
            </ul>
        </div>
    </div>
</div>

@endsection