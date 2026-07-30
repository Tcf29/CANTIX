@extends("admin.adminbase")
@section("title","Tous les utilisateurs - cantiX")
@section("content")

<div class="w-full max-w-7xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section -->
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Tous les Utilisateurs</h1>
            <p class="text-gray-600 text-sm md:text-base">Gérez vos utilisateurs ici</p>
        </div>
        <a href="{{ route('create-employee') }}" class="w-full md:w-auto bg-[#27AE60] text-white px-4 md:px-6 py-2 md:py-3 rounded-lg font-semibold hover:bg-[#1e8449] transition-colors text-sm md:text-base flex items-center justify-center gap-2">
            <i class="fa-solid fa-circle-plus"></i>
            <span>Ajouter un utilisateur</span>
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
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold">Nom</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold hidden sm:table-cell">Prénom</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-left font-bold hidden md:table-cell">Email</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold hidden lg:table-cell">Rôle</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold hidden lg:table-cell">Status</th>
                        <th class="px-3 md:px-4 py-3 md:py-4 text-center font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php 
                        $i = 0;
                    @endphp
                    @forelse($employees as $employee)
                    @php 
                        $i += 1;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-semibold">{{ $i }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 font-medium">{{ $employee->name }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-800 hidden sm:table-cell">{{ $employee->surname }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-gray-700 text-xs md:text-sm hidden md:table-cell truncate">{{ $employee->email }}</td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center hidden lg:table-cell">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                {{ $employee->role }}
                            </span>
                        </td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center hidden lg:table-cell">
                            <span class="px-3 py-1 {{ $employee->status === 'actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full text-xs font-semibold">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </td>
                        <td class="px-3 md:px-4 py-3 md:py-4 text-center">
                            <a href="{{ route('edit-employee', ['employee' => $employee->id]) }}" class="inline-flex items-center gap-2 px-3 py-1 text-[#27AE60] hover:bg-green-50 rounded transition-colors text-xs md:text-sm font-semibold">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span class="hidden sm:inline">Modifier</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-inbox text-3xl md:text-4xl mb-3 text-gray-300"></i>
                                <p class="text-base md:text-lg font-semibold">Aucun utilisateur enregistré</p>
                                <p class="text-xs md:text-sm text-gray-400 mt-1">Aucun utilisateur n'a encore été créé</p>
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