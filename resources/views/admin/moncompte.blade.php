@extends("admin.adminbase")
@section("title","Mon Compte - cantiX")
@section("content")

<div class="w-full max-w-2xl mx-auto py-4 md:py-8 px-4 md:px-0">
    <!-- Header Section with Avatar -->
    <div class="text-center mb-8">
        <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-[#F39C12] to-[#cf8205] flex items-center justify-center text-white text-3xl font-bold shadow-lg">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}{{ mb_strtoupper(mb_substr($user->surname, 0, 1)) }}
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-1">Mon Compte</h1>
        <p class="text-gray-600 text-sm md:text-base">Gérez vos informations personnelles et vos paramètres de sécurité</p>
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

    <!-- Error Message -->
    @if(session("erreur"))
    <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 rounded-lg">
        <p class="text-red-800 font-semibold text-sm md:text-base">
            <i class="fa-solid fa-exclamation-circle mr-2"></i>
            {{ session("erreur") }}
        </p>
    </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('profile-save', ['admin' => $user->id]) }}" class="bg-white rounded-lg shadow-md p-6 md:p-8">
        @csrf
        @method('post')

        <div class="space-y-6">
            <!-- Section: Informations Personnelles -->
            <div>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-4 pb-3 border-b-2 border-gray-200">
                    <i class="fa-solid fa-user text-[#27AE60] mr-2"></i>
                    Informations Personnelles
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                            Nom <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            placeholder="Entrer votre nom" 
                            value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('name') ? 'border-red-500' : '' }}"
                            required
                        >
                        @error("name")
                        <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Prénom -->
                    <div>
                        <label for="surname" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                            Prénom <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="surname" 
                            id="surname" 
                            placeholder="Entrer votre prénom" 
                            value="{{ old('surname', $user->surname) }}"
                            class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('surname') ? 'border-red-500' : '' }}"
                            required
                        >
                        @error("surname")
                        <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="mt-6">
                    <label for="email" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        placeholder="Entrer votre email" 
                        value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('email') ? 'border-red-500' : '' }}"
                        required
                    >
                    @error("email")
                    <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section: Sécurité -->
            <div>
                <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-4 pb-3 border-b-2 border-gray-200">
                    <i class="fa-solid fa-lock text-[#F39C12] mr-2"></i>
                    Paramètres de Sécurité
                </h2>

                <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-3 md:p-4 mb-6">
                    <p class="text-blue-900 text-xs md:text-sm">
                        <i class="fa-solid fa-info-circle mr-2"></i>
                        Pour modifier vos informations personnelles, veuillez d'abord entrer votre mot de passe actuel.
                    </p>
                </div>

                <!-- Ancien Mot de passe -->
                <div class="mb-6">
                    <label for="password_ancien" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                        Mot de passe Actuel <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="password" 
                        name="password_ancien" 
                        id="password_ancien" 
                        placeholder="Entrer votre mot de passe actuel" 
                        class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('password_ancien') ? 'border-red-500' : '' }}"
                        required
                    >
                    @error("password_ancien")
                    <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nouveau Mot de passe -->
                    <div>
                        <label for="password" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                            Nouveau Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            placeholder="Entrer votre nouveau mot de passe" 
                            class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base {{ $errors->has('password') ? 'border-red-500' : '' }}"
                            required
                        >
                        @error("password")
                        <p class="text-red-500 text-xs md:text-sm font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmer Mot de passe -->
                    <div>
                        <label for="password_confirmation" class="block text-sm md:text-base font-semibold text-gray-700 mb-2">
                            Confirmer le Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation" 
                            placeholder="Confirmer votre nouveau mot de passe" 
                            class="w-full px-4 py-2 md:py-3 border-2 border-gray-300 rounded-lg focus:border-[#27AE60] focus:outline-none transition-colors text-sm md:text-base"
                            required
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col md:flex-row gap-4 mt-8">
            <button 
                type="submit" 
                class="flex-1 bg-[#F39C12] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#cf8205] transition-colors text-sm md:text-base flex items-center justify-center gap-2"
            >
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Enregistrer les modifications</span>
            </button>
            <a 
                href="{{ route('dashboard') }}" 
                class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-400 transition-colors text-sm md:text-base flex items-center justify-center gap-2"
            >
                <i class="fa-solid fa-arrow-left"></i>
                <span>Retour</span>
            </a>
        </div>
    </form>
</div>

@endsection