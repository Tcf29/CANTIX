@extends("admin.adminbase")
@section("title","Paiement Prestataire - cantiX")
@section("content")

<div class="w-full max-w-7xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Gestion des Paiements</h1>
        <p class="text-gray-600 text-sm md:text-base">Consultez les paiements de votre prestataire pour un mois donné</p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-md p-5 md:p-6 mb-8">
        <form action="{{ route('payement') }}" method="get" class="space-y-4 md:space-y-0">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-4">
                <!-- Month Select -->
                <div>
                    <label for="mois" class="block text-sm font-semibold text-gray-700 mb-2">Mois</label>
                    <select name="mois" id="mois" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base">
                        <option value="" selected>Tous les mois</option>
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
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-5 md:p-6 mb-8">
        <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-2">Informations Paiements</h2>
        <p class="text-gray-700 text-sm md:text-base">
            Ici, vous pouvez consulter les paiements de votre prestataire pour un mois donné. 
            Les montants sont calculés sur la base de 600 FCFA par plat livré.
        </p>
    </div>

    <!-- Prestataire Info Card -->
    @if(isset($prestataire))
    <div class="bg-gradient-to-r from-[#F39C12] to-[#cf8205] rounded-lg shadow-md p-5 md:p-6 mb-8 text-white">
        <div class="flex items-center gap-4">
            <div class="flex-shrink-0 bg-white bg-opacity-20 p-3 md:p-4 rounded-lg">
                <i class="fa-solid fa-person text-2xl md:text-3xl"></i>
            </div>
            <div class="flex-1">
                <h3 class="text-lg md:text-xl font-bold mb-1">{{ $prestataire->name }} {{ $prestataire->surname }}</h3>
                <p class="text-yellow-100 text-xs md:text-sm">Prestataire principal</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Table Section -->
    @if(isset($repas) && count($repas) > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="bg-[#27AE60] text-white">
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">#</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Prestataire</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold">Plats</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold">Période</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-right font-bold">Montant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                     @php 
                        $i=0;
                    @endphp
                    @forelse($repas as $key=>$rep)
                    @php 
                         $i+=1;
                        $total= 0;
                       foreach($rep as $meal){
                         $total+=$meal->commandes()->where("status_commande","VALIDER")->count();
                       }
                      $montantTotal= $total*600;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-semibold">{{ $i}}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-medium">
                            {{ $prestataire->name }} {{ $prestataire->surname }}
                        </td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center text-gray-800 font-semibold">{{$total}}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4  text-center">
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">
                                 {{$key}}
                            </span>
                        </td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-right text-gray-800 font-bold text-[#F39C12]">
                            {{ number_format($montantTotal, 0, "", "") }} FCFA
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
                <!-- @if(count($repas) > 0)
                <tfoot>
                    <tr class="bg-gray-100 border-t-2 border-gray-300">
                        <td colspan="3" md:colspan="4" class="px-3 md:px-4 py-3 md:py-4 text-right font-bold text-gray-800">Total :</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-right font-bold text-[#27AE60] text-lg">
                            {{ number_format($montantTotal, 0, "", "") }} FCFA
                        </td>
                    </tr>
                </tfoot>
                @endif -->
            </table>
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-md p-8 md:p-12 text-center">
        <i class="fa-solid fa-inbox text-4xl md:text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">Aucun paiement enregistré</h3>
        <p class="text-gray-600 text-sm md:text-base">
            Aucune donnée de paiement disponible pour cette période.
        </p>
    </div>
    @endif
</div>

@endsection