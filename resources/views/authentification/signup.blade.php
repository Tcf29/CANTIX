@extends("authentification.baseauth")
@section("title","Inscription|cantiX")
@section("content")
<div class="space-y-6">
    <!-- En-tête du formulaire -->
    <div class="text-center mb-8">
        <h2 class="text-3xl lg:text-4xl font-bold text-[#27AE60] mb-3">Créer un compte</h2>
        <p class="text-gray-600 text-base">Rejoignez-nous dès aujourd'hui et profitez d'une expérience de commande fluide et pratique.</p>
    </div>

    <!-- Message de succès -->
    @if(session("success"))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                <p class="text-green-700 font-medium">{{session("success")}}</p>
            </div>
        </div>
    @endif

    <!-- Formulaire -->
    <form action="{{route('register')}}" method="post" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                placeholder="Votre nom"
                value="{{old('name')}}"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                required
            >
            @error("name")
                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    {{$message}}
                </p>
            @enderror
        </div>
        <div>
            <label for="surname" class="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
            <input 
                type="text" 
                name="surname" 
                id="surname"
                placeholder="Votre prénom"
                value="{{old('surname')}}"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                required
            >
            @error("surname")
                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    {{$message}}
                </p>
            @enderror
        </div>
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
        <div>
            <label for="service" class="block text-sm font-semibold text-gray-700 mb-2">Service</label>
            <select 
                name="service" 
                id="service" 
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition bg-white"
                required
            >
                <option value="" disabled selected>Sélectionnez votre service</option>
                @foreach($services as $service)
                    <option 
                        @class(["hidden"=>in_array($service->nom_service,["PRESTATAIRE","RH","ADMIN"])])  
                        @selected(old("service")==$service->id) 
                        value={{$service->id}}
                    >
                        {{$service->nom_service}}
                    </option>
                @endforeach
            </select>
            @error("service")
                <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    {{$message}}
                </p>
            @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                placeholder="Créez un mot de passe fort"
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

        <!-- Confirmation mot de passe -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le mot de passe</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation"
                placeholder="Confirmez votre mot de passe"
                value="{{old('password_confirmation')}}"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                required
            >
        </div>

        <!-- Bouton de soumission -->
        <button 
            type="submit"
            class="w-full bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold py-3 px-4 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2 mt-6 cursor-pointer"
        >
            <i class="fa-solid fa-user-plus"></i>
            S'inscrire
        </button>
    </form>

    <!-- Lien connexion -->
    <div class="relative flex items-center gap-4">
        <div class="flex-1 h-px bg-gray-300"></div>
        <span class="text-gray-500 text-sm">ou</span>
        <div class="flex-1 h-px bg-gray-300"></div>
    </div>

    <div class="text-center">
        <p class="text-gray-600 text-sm mb-3">Vous avez déjà un compte ?</p>
        <a 
            href={{route('sign-in')}} 
            class="inline-block w-full bg-gray-100 text-[#27AE60] font-bold py-3 px-4 rounded-lg hover:bg-[#F39C12] hover:text-white transition-all duration-300"
        >
            <i class="fa-solid fa-right-to-bracket mr-2"></i>Se connecter
        </a>
    </div>
</div>
@endsection
