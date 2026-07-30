@extends("layouts.base")
@section("title","Mon Compte - cantiX")
@section("content")

<div class="min-h-screen bg-gradient-to-b from-gray-50 to-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- En-tête du profil -->
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-8">
            <div class="flex flex-col md:flex-row items-center gap-8 mb-8 pb-8 border-b-2 border-gray-200">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-gradient-to-br from-[#27AE60] to-[#1e8449] flex items-center justify-center shadow-lg">
                        <span class="text-4xl md:text-5xl font-bold text-white">
                            {{mb_strtoupper(mb_substr($user->name,0,1))}}{{mb_strtoupper(mb_substr($user->surname,0,1))}}
                        </span>
                    </div>
                </div>

                <!-- Infos profil -->
                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Mon Compte</h1>
                    <p class="text-gray-600 text-lg">{{$user->name}} {{$user->surname}}</p>
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fa-solid fa-envelope mr-2"></i>
                        {{$user->email}}
                    </p>
                </div>
            </div>

            <p class="text-gray-700 text-center md:text-left">Gérez et modifiez les informations de votre compte en toute sécurité.</p>
        </div>

        <!-- Messages d'alerte -->
        @if(session("success"))
            <div class="mb-8 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 flex items-start gap-3">
                <i class="fa-solid fa-circle-check text-green-500 text-xl mt-1"></i>
                <div>
                    <p class="text-green-700 font-bold">Succès</p>
                    <p class="text-green-600">{{session("success")}}</p>
                </div>
            </div>
        @endif

        @if(session("erreur"))
            <div class="mb-8 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 flex items-start gap-3">
                <i class="fa-solid fa-circle-xmark text-red-500 text-xl mt-1"></i>
                <div>
                    <p class="text-red-700 font-bold">Erreur</p>
                    <p class="text-red-600">{{session("erreur")}}</p>
                </div>
            </div>
        @endif

        <!-- Formulaire de modification -->
        <form method="POST" action="{{route('compte-save',['employee'=>$user->id])}}" class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
            @csrf
            @method('post')

            <!-- Informations personnelles -->
            <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b-2 border-gray-200 flex items-center gap-2">
                <i class="fa-solid fa-user text-[#27AE60]"></i>
                Informations personnelles
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">Nom</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        placeholder="Votre nom" 
                        value="{{old('name',$user->name)}}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                    >
                    @error("name")
                        <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-exclamation-circle"></i>
                            {{$message}}
                        </p>
                    @enderror
                </div>

                <!-- Prénom -->
                <div>
                    <label for="surname" class="block text-sm font-semibold text-gray-700 mb-3">Prénom</label>
                    <input 
                        type="text" 
                        name="surname" 
                        id="surname" 
                        placeholder="Votre prénom" 
                        value="{{old('surname',$user->surname)}}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                    >
                    @error("surname")
                        <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-exclamation-circle"></i>
                            {{$message}}
                        </p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email" 
                        placeholder="Votre email" 
                        value="{{old('email',$user->email)}}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                    >
                    @error("email")
                        <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-exclamation-circle"></i>
                            {{$message}}
                        </p>
                    @enderror
                </div>

                <!-- Service -->
                <div>
                    <label for="service" class="block text-sm font-semibold text-gray-700 mb-3">Service</label>
                    <select 
                        name="service" 
                        id="service" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition bg-white"
                        required
                    >
                        <option value="" disabled>Sélectionner votre Service</option>
                        @foreach($services as $service)
                            <option 
                                @class(["hidden"=>in_array($service->nom_service,["PRESTATAIRE","RH","ADMIN"])])  
                                @selected(old("service",$user->service->id)==$service->id) 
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
            </div>

            <!-- Modification du mot de passe -->
            <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b-2 border-gray-200 flex items-center gap-2">
                <i class="fa-solid fa-lock text-[#F39C12]"></i>
                Modifier votre mot de passe
            </h2>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg">
                <p class="text-blue-700 text-sm">
                    <i class="fa-solid fa-info-circle mr-2"></i>
                    Entrez votre ancien mot de passe pour confirmer votre identité avant de modifier le mot de passe.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <!-- Ancien mot de passe -->
                <div>
                    <label for="password_ancien" class="block text-sm font-semibold text-gray-700 mb-3">Ancien Mot de passe</label>
                    <input 
                        type="password" 
                        name="password_ancien" 
                        id="password_ancien" 
                        placeholder="Entrez votre ancien mot de passe" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                        required
                    >
                    @error("password_ancien")
                        <p class="text-red-500 text-sm mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-exclamation-circle"></i>
                            {{$message}}
                        </p>
                    @enderror
                </div>

                <!-- Nouveau mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">Nouveau Mot de passe</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        placeholder="Entrez votre nouveau mot de passe" 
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
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-3">Confirmer le mot de passe</label>
                    <input 
                        type="password" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        placeholder="Confirmez votre nouveau mot de passe" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#27AE60] focus:ring-2 focus:ring-[#27AE60] focus:ring-opacity-20 transition"
                        required
                    >
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex flex-col sm:flex-row gap-4 mt-12 pt-8 border-t-2 border-gray-200">
                <button 
                    type="submit" 
                    class="flex-1 bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold py-4 px-6 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2"
                >
                    <i class="fa-solid fa-save"></i>
                    <span>Enregistrer les modifications</span>
                </button>
                <a 
                    href="{{route('index')}}" 
                    class="flex-1 bg-gray-200 text-gray-800 font-bold py-4 px-6 rounded-lg hover:bg-gray-300 transition-all duration-300 flex items-center justify-center gap-2"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Retour</span>
                </a>
            </div>
        </form>
    </div>
</div>

@endsection