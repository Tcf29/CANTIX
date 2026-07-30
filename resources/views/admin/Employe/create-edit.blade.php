@extends("admin.adminbase")
@section("title",$employee->exists? "Modifier un utilisateur - cantiX":"Créer un utilisateur - cantiX")
@section("content")

<div class="w-full max-w-2xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">
            {{ $employee->exists ? "Modifier" : "Créer" }} un Utilisateur
        </h1>
        <p class="text-gray-600 text-sm md:text-base">
            {{ $employee->exists ? "Modifiez les informations de cet utilisateur" : "Enregistrez un nouvel utilisateur dans le système" }}
        </p>
    </div>

    <!-- Success Message -->
    @if(session("success"))
    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 rounded-lg">
        <p class="text-green-800 font-semibold text-sm md:text-base">
            <i class="fa-solid fa-check-circle mr-2"></i>
            {{ session("success") }}
        </p>
    </div>
    @endif

    <!-- Form -->
    <form method="post" action="{{ route($employee->exists ? "save-employee" : 'store-employee', ["employee" => $employee->id]) }}" class="bg-white rounded-lg shadow-md p-6 md:p-8">
        @csrf

        <div class="space-y-6">
            <!-- Row 1: Nom and Prénom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Nom <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        placeholder="Entrer le nom" 
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('name') ? 'border-red-500' : '' }}"
                        value="{{ old('name', $employee->name) }}"
                        required
                    >
                    @error("name")
                    <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="surname" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Prénom <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="surname" 
                        id="surname" 
                        placeholder="Entrer le prénom" 
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('surname') ? 'border-red-500' : '' }}"
                        value="{{ old('surname', $employee->surname) }}"
                        required
                    >
                    @error("surname")
                    <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Email (only for new employees) -->
            @if(!$employee->exists)
            <div>
                <label for="email" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    placeholder="Entrer l'email" 
                    class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('email') ? 'border-red-500' : '' }}"
                    value="{{ old('email', $employee->email) }}"
                    required
                >
                @error("email")
                <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>
            @endif

            <!-- Service -->
            <div>
                <label for="service" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                    Service <span class="text-red-500">*</span>
                </label>
                <select 
                    name="service" 
                    id="service" 
                    class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('service') ? 'border-red-500' : '' }}"
                    required
                >
                    <option value="" disabled selected>Sélectionner un service</option>
                    @foreach($services as $service)
                    <option 
                        @selected(in_array($service->id, [old("service"), $employee->exists ? $employee->service->id : ""])) 
                        value="{{ $service->id }}"
                    >
                        {{ $service->nom_service }}
                    </option>
                    @endforeach
                </select>
                @error("service")
                <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Row: Role -->
            <div>
                <label for="role" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                    Rôle <span class="text-red-500">*</span>
                </label>
                <select 
                    name="role" 
                    id="role" 
                    class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('role') ? 'border-red-500' : '' }}"
                    required
                >
                    <option value="" disabled selected>Sélectionner un rôle</option>
                    <option @selected(old("role", $employee->role) === 'EMPLOYE') value="EMPLOYE">Employé</option>
                    <option @selected(old("role", $employee->role) === 'PRESTATAIRE') value="PRESTATAIRE">Prestataire</option>
                    <option @selected(old("role", $employee->role) === 'RH') value="RH">RH</option>
                    <option @selected(old("role", $employee->role) === 'ADMIN') value="ADMIN">Administrateur</option>
                </select>
                @error("role")
                <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Section (only for new employees) -->
            @if(!$employee->exists)
            <hr class="my-6">
            <p class="text-sm md:text-base font-semibold text-gray-700 mb-4">Identifiants de Connexion</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="Entrer le mot de passe" 
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('password') ? 'border-red-500' : '' }}"
                        required
                    >
                    @error("password")
                    <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        placeholder="Confirmer le mot de passe" 
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base"
                        required
                    >
                </div>
            </div>
            @endif
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col md:flex-row gap-4 mt-8">
            <button 
                type="submit" 
                class="flex-1 bg-[#F39C12] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#cf8205] transition-colors text-sm md:text-base flex items-center justify-center gap-2"
            >
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ $employee->exists ? "Modifier" : "Enregistrer" }}</span>
            </button>
            <a 
                href="{{ route('all-employee') }}" 
                class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-400 transition-colors text-sm md:text-base flex items-center justify-center gap-2"
            >
                <i class="fa-solid fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </form>
</div>

@endsection