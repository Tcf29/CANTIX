@extends("admin.adminbase")
@section("title","Tous les services - cantiX")
@section("content")

<div class="w-full max-w-7xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Tous les Services</h1>
            <p class="text-gray-600 text-sm md:text-base">Gérez vos services ici</p>
        </div>
        <a href="{{ route('create-service') }}" class="w-full md:w-auto bg-[#27AE60] text-white px-4 md:px-6 py-2 md:py-3 rounded-lg font-semibold hover:bg-[#1e8449] transition-colors text-sm md:text-base flex items-center justify-center gap-2">
            <i class="fa-solid fa-circle-plus"></i>
            <span>Ajouter un service</span>
        </a>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="bg-[#27AE60] text-white">
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">#</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Nom du Service</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php
                        $i = 0;
                    @endphp
                    @forelse($services as $service)
                    @php
                        $i += 1;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-semibold">{{ $i }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-medium">{{ $service->nom_service }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center">
                            <a href="{{ route('edit-service', ['service' => $service->id]) }}" class="inline-flex items-center gap-2 px-3 py-1 text-[#F39C12] hover:bg-yellow-50 rounded transition-colors text-xs md:text-sm font-semibold">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span class="hidden sm:inline">Modifier</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-inbox text-3xl md:text-4xl mb-3 text-gray-300"></i>
                                <p class="text-base md:text-lg font-semibold">Aucun service enregistré</p>
                                <p class="text-xs md:text-sm text-gray-400 mt-1">Aucun service n'a encore été créé</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection