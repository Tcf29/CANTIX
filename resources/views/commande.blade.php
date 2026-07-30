@extends("layouts.base")
@section("title","Commandes|cantiX")
@section("content")

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- En-tête -->
        <div class="mb-12">
            <div class="flex items-center gap-4 mb-4">
                <div class="p-3 bg-[#F39C12] bg-opacity-20 rounded-lg">
                    <i class="fa-solid fa-ticket text-[#F39C12] text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Gestion de vos Commandes</h1>
                    <p class="text-gray-600 mt-2">Consultez et gérez tous vos tickets de commande en un seul endroit.</p>
                </div>
            </div>
        </div>

        <!-- Ticket Actuel -->
        @if(!empty($ticket))
            <div class="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl shadow-lg overflow-hidden border-l-8 border-green-500 hover:shadow-xl transition-shadow">
                <div class="p-8 md:p-10">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fa-solid fa-circle-check text-green-500 text-2xl"></i>
                        <h2 class="text-2xl font-bold text-green-600">Ticket du jour</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <!-- Code de référence -->
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-gray-600 text-sm font-medium mb-1">Code de référence</p>
                            <p class="text-2xl font-bold text-[#27AE60]">{{$ticket->repasJour->code_reference}}</p>
                        </div>

                        <!-- Ordre de passage -->
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-gray-600 text-sm font-medium mb-1">Ordre de passage</p>
                            <p class="text-2xl font-bold text-[#F39C12]">{{$ticket->ordre_commande_jour}}</p>
                        </div>

                        <!-- Statut -->
                        <div class="bg-white rounded-lg p-4 shadow-sm">
                            <p class="text-gray-600 text-sm font-medium mb-1">Statut</p>
                            <span class="inline-block px-4 py-1 bg-green-100 text-green-700 font-bold rounded-full text-sm">
                                {{$ticket->status_commande=="VALIDER"? "✓ Validé":"✗ Annulé"}}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Informations Employé -->
                        <div class="space-y-4">
                            <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-user text-[#27AE60]"></i>
                                Employé
                            </h3>
                            <div class="bg-white rounded-lg p-4 space-y-2">
                                <p><span class="text-gray-600">Nom:</span> <span class="font-bold text-gray-800">{{$user->name}}</span></p>
                                <p><span class="text-gray-600">Prénom:</span> <span class="font-bold text-gray-800">{{$user->surname}}</span></p>
                                <p><span class="text-gray-600">Date:</span> <span class="font-bold text-gray-800">{{$ticket->created_at->locale('fr')->translatedFormat('d F Y')}}</span></p>
                            </div>
                        </div>

                        <!-- Informations Menu -->
                        <div class="space-y-4">
                            <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                                <i class="fa-solid fa-utensils text-[#F39C12]"></i>
                                Menu
                            </h3>
                            <div class="bg-white rounded-lg p-4 flex flex-col items-center justify-center gap-3">
                                <img src="{{$ticket->repasJour->menu->imageUrl()}}" alt="{{$ticket->repasJour->menu->name_menu}}" class="h-24 w-32 object-cover rounded-lg shadow-sm"/>
                                <p class="font-bold text-gray-800 text-center">{{$ticket->repasJour->menu->name_menu}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-8 bg-amber-50 rounded-2xl shadow-lg overflow-hidden border-l-8 border-amber-500 p-8 text-center">
                <i class="fa-solid fa-inbox text-5xl text-amber-500 mb-4"></i>
                <p class="text-lg text-gray-700 font-medium">Vous n'avez pas passé de commande pour la journée d'aujourd'hui.</p>
            </div>
        @endif

        <!-- Formulaire de Recherche -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-[#27AE60]"></i>
                Rechercher vos commandes
            </h2>

            <form action={{route('recherche-employee')}} method="get" class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Jour -->
                    <div>
                        <label for="jour" class="block text-sm font-semibold text-gray-700 mb-2">Jour</label>
                        <input 
                            type="number" 
                            id="jour"
                            name="jour" 
                            min="1" 
                            max="31" 
                            placeholder="01 - 31 (optionnel)"
                            class="w-50 px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                            value={{empty($date)? "":$date}}
                        />
                    </div>

                    <!-- Mois -->
                    <div>
                        <label for="mois" class="block text-sm font-semibold text-gray-700 mb-2">Mois</label>
                        <select 
                            name="mois" 
                            id="mois" 
                            required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition bg-white"
                        >
                            <option value="" selected disabled>Sélectionner</option>
                            @foreach($months as $month)
                                <option @selected($month['nameMonth']==now()->locale('fr')->translatedFormat('F')) value={{$month['numberMonth']}}>
                                    {{$month['nameMonth']}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Année -->
                    <div>
                        <label for="annee" class="block text-sm font-semibold text-gray-700 mb-2">Année</label>
                        <select 
                            name="annee" 
                            id="annee" 
                            required 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition bg-white"
                        >
                            <option value="" selected disabled>Sélectionner</option>
                            @foreach($years as $year)
                                <option @selected($year->year==now()->locale('fr')->translatedFormat('Y')) value="{{$year->year}}">
                                    {{$year->year}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton -->
                    <div class="flex flex-col justify-end">
                        <button 
                            type="submit" 
                            class="bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold py-3 px-6 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer"
                        >
                            <i class="fa-solid fa-search"></i>
                            <span class="hidden sm:inline">Rechercher</span>
                            <span class="sm:hidden">Chercher</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tableau des Commandes -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- En-tête du tableau -->
            <div class="bg-gradient-to-r from-[#27AE60] to-[#229954] px-8 py-6">
                <h2 class="text-white text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-list"></i>
                    Historique de vos commandes
                </h2>
            </div>

            <!-- Vue Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">#</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Menu</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Ordre</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Statut</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php $i=0; @endphp
                        @forelse($commandes as $commande)
                            @php $i+=1; @endphp
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{$i}}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{$commande->repasJour->menu->name_menu}}</td>
                                <td class="px-6 py-4 text-sm text-center text-gray-700 font-bold">{{$commande->ordre_commande_jour}}</td>
                                <td class="px-6 py-4 text-sm text-center text-gray-700">{{$commande->created_at->locale('fr')->translatedFormat('d F Y')}}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-2 text-xs font-bold rounded-full {{ $commande->status_commande=="VALIDER" ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{$commande->status_commande=="VALIDER"? "✓ Validé":"✗ Annulé"}}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button 
                                        type="button" 
                                        class="bg-[#F39C12] text-white px-4 py-2 text-xs font-bold rounded-lg hover:bg-[#E67E22] transition-all inline-flex items-center gap-1 cursor-pointer"
                                        data-click="#modal{{$commande->id}}"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                        <span class="hidden sm:inline">Détail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-600">
                                    <i class="fa-solid fa-inbox text-3xl text-gray-400 mb-2"></i>
                                    <p class="font-medium mt-2">{{empty($date)? "Vous n'avez encore commandé aucun plat pour ce mois":"Aucune commande ne correspond à ce jour"}}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Vue Mobile -->
            <div class="md:hidden space-y-4 p-6">
                @php $i=0; @endphp
                @forelse($commandes as $commande)
                    @php $i+=1; @endphp
                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-semibold">#{{$i}}</p>
                                <p class="text-lg font-bold text-gray-800 mt-1">{{$commande->repasJour->menu->name_menu}}</p>
                            </div>
                            <span class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $commande->status_commande=="VALIDER" ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{$commande->status_commande=="VALIDER"? "✓ Validé":"✗ Annulé"}}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                            <div class="bg-gray-50 p-2 rounded">
                                <p class="text-gray-600 text-xs">Ordre</p>
                                <p class="font-bold">{{$commande->ordre_commande_jour}}</p>
                            </div>
                            <div class="bg-gray-50 p-2 rounded">
                                <p class="text-gray-600 text-xs">Date</p>
                                <p class="font-bold">{{$commande->created_at->locale('fr')->translatedFormat('d F Y')}}</p>
                            </div>
                        </div>
                        <button 
                            class="w-full bg-[#F39C12] text-white py-2 font-bold rounded-lg hover:bg-[#E67E22] transition-all inline-flex items-center justify-center gap-2 cursor-pointer"
                            data-click="#modal{{$commande->id}}"
                        >
                            <i class="fa-solid fa-eye"></i>
                            Voir Détail
                        </button>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fa-solid fa-inbox text-4xl text-gray-400 mb-3"></i>
                        <p class="text-gray-600 font-medium">{{empty($date)? "Vous n'avez encore commandé aucun plat pour ce mois":"Aucune commande ne correspond à ce jour"}}</p>
                    </div>
                @endforelse
            </div>

            <!-- Statistiques -->
            <div class="bg-gradient-to-r from-blue-50 to-green-50 border-t-2 border-gray-200">
                <div class="hidden md:grid grid-cols-3 divide-x-2 divide-gray-300">
                    <div class="px-8 py-6 text-center">
                        <p class="text-gray-600 text-sm font-semibold mb-2">
                            {{empty($date)? "Plats pour ce mois":"Plat pour ce jour"}} ({{$moisActif}})
                        </p>
                        <p class="text-4xl font-bold text-[#27AE60]">{{empty($plats)? 0:$plats}}</p>
                    </div>
                    <div class="px-8 py-6 text-center">
                        <p class="text-gray-600 text-sm font-semibold mb-2">
                            {{empty($date)? "Prix par plat :":"Prix du plat"}}
                        </p>
                        <p class="text-4xl font-bold text-[#F39C12]">{{empty($plats)? "0 FCFA":"600 FCFA"}}</p>
                    </div>
                    <div class="px-8 py-6 text-center">
                        <p class="text-gray-600 text-sm font-semibold mb-2">
                            {{empty($date)? "Total :":"Total du plat"}}
                        </p>
                        <p class="text-4xl font-bold text-[#27AE60]">{{empty($plats)? "0" :number_format($plats*600,0,"","")}} FCFA</p>
                    </div>
                </div>
                <div class="md:hidden space-y-4 p-6">
                    <div class="flex justify-between items-center bg-white p-4 rounded-lg">
                        <span class="text-gray-600 font-semibold">{{empty($date)? "Plats pour ce mois":"Plat pour ce jour"}}</span>
                        <span class="text-2xl font-bold text-[#27AE60]">{{empty($plats)? 0:$plats}}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white p-4 rounded-lg">
                        <span class="text-gray-600 font-semibold">{{empty($date)? "Prix par plat :":"Prix du plat"}}</span>
                        <span class="text-2xl font-bold text-[#F39C12]">{{empty($plats)? "0 FCFA":"600 FCFA"}}</span>
                    </div>
                    <div class="flex justify-between items-center bg-white p-4 rounded-lg">
                        <span class="text-gray-600 font-semibold">{{empty($date)? "Total :":"Total du plat"}}</span>
                        <span class="text-2xl font-bold text-[#27AE60]">{{empty($plats)? "0 FCFA" :number_format($plats*600,0,"","")}} FCFA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals pour chaque commande -->
@foreach($commandes as $commande)
<div class="fixed inset-0 top-22 bg-black bg-opacity-50 z-40 justify-center items-center py-4 hidden overflow-scroll" id="modal{{$commande->id}}">
    <div class="bg-white rounded-2xl shadow-2xl py-8 px-6 md:px-10 max-w-md w-full mx-4 my-auto" id="modal-content">
        <div class="flex items-center justify-center w-16 h-16 rounded-full bg-[#F39C12] bg-opacity-20 mx-auto mb-6">
            <i class="fa-solid fa-ticket text-[#F39C12] text-3xl"></i>
        </div>

        <h2 class="text-center text-2xl font-bold text-[#27AE60] mb-6">Détail de la commande</h2>

        <div class="space-y-4 mb-6 pb-6 border-b-2 border-gray-200">
            <div class="flex justify-between">
                <span class="text-gray-600 font-medium">Code:</span>
                <span class="font-bold text-gray-800">{{$commande->repasJour->code_reference}}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600 font-medium">Ordre:</span>
                <span class="font-bold text-[#F39C12]">{{$commande->ordre_commande_jour}}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600 font-medium">Statut:</span>
                <span class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $commande->status_commande=="VALIDER" ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{$commande->status_commande=="VALIDER"? "✓ Validé":"✗ Annulé"}}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600 font-medium">Date:</span>
                <span class="font-bold text-gray-800">{{$commande->created_at->locale('fr')->translatedFormat('d F Y')}}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600 font-medium">Employé:</span>
                <span class="font-bold text-gray-800">{{$user->name}} {{$user->surname}}</span>
            </div>
            <div class="flex justify-center mt-4">
                <img src="{{$commande->repasJour->menu->imageUrl()}}" alt="{{$commande->repasJour->menu->name_menu}}" class="h-32 w-40 object-cover rounded-lg shadow-md"/>
            </div>
            <div class="text-center">
                <p class="text-sm text-gray-600">Menu</p>
                <p class="font-bold text-lg text-[#27AE60]">{{$commande->repasJour->menu->name_menu}}</p>
            </div>
        </div>

        <button id="btn-close" data-close="#modal{{$commande->id}}" class="w-full px-4 py-3 rounded-lg bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold hover:shadow-lg transition-all cursor-pointer">
            Fermer
        </button>
    </div>
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ouvrir les modals
        const buttons = document.querySelectorAll('[data-click]');
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const selector = btn.getAttribute('data-click');
                const modal = document.querySelector(selector);
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            });
        });

        // Fermer les modals
        const closeButtons = document.querySelectorAll('[data-close]');
        closeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const selector = btn.getAttribute('data-close');
                const modal = document.querySelector(selector);
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        });

        // Fermer au clic en dehors
        const modals = document.querySelectorAll('.fixed.z-50');
        modals.forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        });
    });
</script>

@endsection
