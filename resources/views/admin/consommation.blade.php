@extends("admin.adminbase")
@section("title","Consommation Employés - cantiX")
@section("content")
<div class="w-full max-w-7xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Consommation des Employés</h1>
        <p class="text-gray-600 text-sm md:text-base">Consultez les consommations de vos employés pour un mois donné</p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-md p-5 md:p-6 mb-8">
        <form action="{{ route('consommation-recherche') }}" method="get" class="space-y-4 md:space-y-0">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-4">
                <!-- Month Select -->
                <div>
                    <label for="mois" class="block text-sm font-semibold text-gray-700 mb-2">Mois</label>
                    <select name="mois" id="mois" required class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base">
                        <option value="" disabled selected>Sélectionner le mois</option>
                        @foreach($months as $month)
                            <option @selected($month['nameMonth']==now()->locale('fr')->translatedFormat('F')) value="{{ $month['numberMonth'] }}">
                                {{ $month['nameMonth'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Select -->
                <div>
                    <label for="annee" class="block text-sm font-semibold text-gray-700 mb-2">Année</label>
                    <select name="annee" id="annee" required class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base">
                        <option value="" disabled selected>Sélectionner l'année</option>
                        @foreach($years as $year)
                            <option @selected($year->year==now()->locale('fr')->translatedFormat('Y')) value="{{ $year->year }}">
                                {{ $year->year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full md:w-auto bg-[#F39C12] text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#cf8205] transition-colors text-sm md:text-base flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Rechercher</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Welcome Message -->
    @if(request()->query('mois') === null && request()->query('annee') === null)
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-5 md:p-6 mb-8">
        <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-2">Bienvenue</h2>
        <p class="text-gray-700 text-sm md:text-base">
            Ici, vous pouvez consulter les consommations de vos employés pour un mois donné. 
            Sélectionnez un mois et une année, puis cliquez sur "Rechercher" pour afficher les données.
        </p>
    </div>
    @endif

    <!-- Table Section -->
    @if(count($consommations) > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="bg-[#27AE60] text-white">
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">#</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Nom</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Prénom</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Service</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold">Plats</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-right font-bold">Montant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php 
                        $i = 0;
                        $totalPlats = 0;
                        $totalMontant = 0;
                    @endphp
                    @foreach($consommations as $consommation)
                    @php
                        $i += 1;
                        $montant = $consommation["plats"] * 600;
                        $totalPlats += $consommation["plats"];
                        $totalMontant += $montant;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-semibold">{{ $i }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-medium">{{ $consommation["commandeUser"]->name }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 sm:table-cell">{{ $consommation["commandeUser"]->surname }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 md:table-cell">
                            <span class="px-2 md:px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                {{ $consommation["commandeUser"]->service->nom_service }}
                            </span>
                        </td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center text-gray-800 font-semibold">{{ $consommation["plats"] }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-right text-gray-800 font-bold text-[#F39C12]">
                            {{ number_format($montant, 0, "", "") }} FCFA
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="py-5">
                    <td colspan="4" class="px-3 md:px-4 py-3 text-center text-gray-800 font-semibold">Exportation de la consommation des employés pour ce mois</td>
                    <td colspan="2" class="px-2 md:px-4 py-3 text-center text-gray-800 font-bold">
                        <button class="w-full border border-[#27AE60] sm:px-3 md:px-3 py-3 text-white bg-[#27AE60] rounded-2xl sm:text-[14px] cursor-pointer hover:bg-[#F39C12] hover:border-[#F39C12] hover:border-[#F39C12] transition-all duration-300 transform hover:scale-105 shadow-lg"><a href={{route('download',["month"=>$mois,"year"=>$annee])}}><i class="fa-classic fa-solid fa-file-export"></i> Exporter</a></button>
                    </td>
                </tfoot>
            </table>
        </div>
    </div>
    @elseif(request()->query('mois') !== null)
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-md p-8 md:p-12 text-center">
        <i class="fa-solid fa-inbox text-4xl md:text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">Aucune consommation enregistrée</h3>
        <p class="text-gray-600 text-sm md:text-base">
            Aucun employé n'a passé une commande à la cantine pour cette période.
        </p>
    </div>
    @endif
</div>

@endsection