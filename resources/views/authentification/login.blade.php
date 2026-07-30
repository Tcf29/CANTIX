@extends("authentification.baseauth")
@section("title","Connexion|cantiX")
@section("content")
<div class="space-y-6">
    <!-- En-tête du formulaire -->
    <div class="text-center mb-8">
        <h2 class="text-3xl lg:text-4xl font-bold text-[#27AE60] mb-3">Connexion</h2>
        <p class="text-gray-600 text-base">Entrez vos identifiants pour accéder à votre espace personnalisé.</p>
    </div>

    <!-- Messages d'alerte -->
    @if(session("success"))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                <p class="text-green-700 font-medium">{{session("success")}}</p>
            </div>
        </div>
    @endif

    @if(session("echec"))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>
                <p class="text-red-700 font-medium">{{session("echec")}}</p>
            </div>
        </div>
    @endif

    @if(session("connect"))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-xl"></i>
                <p class="text-red-700 font-medium">{{session("connect")}}</p>
            </div>
        </div>
    @endif

    <!-- Formulaire -->
    <form action={{route('login')}} method="post" class="space-y-5">
        @csrf
        
        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Adresse e-mail</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                placeholder="Votre adresse e-mail"
                value="{{old('email')}}"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                required
            >
            @error("email")
                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    {{$message}}
                </p>
            @enderror
        </div>

        <!-- Mot de passe -->
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                placeholder="Votre mot de passe"
                value="{{old('password')}}"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                required
            >
            @error("password")
                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    {{$message}}
                </p>
            @enderror
        </div>

        <!-- Bouton de soumission -->
        <button 
            type="submit"
            class="w-full bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold py-3 px-4 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2 cursor-pointer"
        >
            <i class="fa-solid fa-right-to-bracket"></i>
            Se connecter
        </button>
    </form>

    <!-- Lien inscription -->
    <div class="relative flex items-center gap-4">
        <div class="flex-1 h-px bg-gray-300"></div>
        <span class="text-gray-500 text-sm">ou</span>
        <div class="flex-1 h-px bg-gray-300"></div>
    </div>

    <div class="text-center">
        <p class="text-gray-600 text-sm mb-3">Vous n'avez pas de compte ?</p>
        <a 
            href={{route('sign-up')}} 
            class="inline-block w-full bg-gray-100 text-[#27AE60] font-bold py-3 px-4 rounded-lg hover:bg-[#F39C12] hover:text-white transition-all duration-300"
        >
            <i class="fa-solid fa-user-plus mr-2"></i>Créer un compte
        </a>
    </div>
</div>
@endsection
