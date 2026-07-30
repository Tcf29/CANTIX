@extends("layouts.base")
@section("title","HOME|cantiX")
@section("content")
<!-- Hero Section -->
<div class="relative w-full min-h-screen bg-gradient-to-br from-[#27AE60] via-[#229954] to-[#1e8449] overflow-hidden pt-30">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative h-full flex flex-col justify-center items-center text-center px-4 md:px-8 lg:px-16 pb-8 sm:pb-2">
        <div class="mb-6 md:mb-8 animate-bounce">
            <i class="fa-solid fa-utensils text-white text-5xl md:text-7xl"></i>
        </div>
        
        <h1 class="text-white text-3xl md:text-5xl lg:text-6xl font-bold mb-4 md:mb-6 leading-tight">
            Bienvenue sur <span class="text-[#F39C12]">cantiX</span>
        </h1>
        <p class="text-white text-lg md:text-2xl font-light mb-4 md:mb-6 max-w-3xl opacity-95">
            Gérez vos repas à la cantine en toute simplicité. Consultez le menu du jour, commandez votre plat et gagnez du temps.
        </p>
        
        <div class="flex flex-col md:flex-row gap-4 md:gap-6 mt-8">
            <a href="#menu_today" class="bg-[#F39C12] text-white px-8 md:px-10 py-3 md:py-4 rounded-lg font-bold text-lg md:text-xl hover:bg-[#E67E22] transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fa-solid fa-arrow-down mr-2"></i>Voir le menu
            </a>
            <a href="#nos_repas" class="border-2 border-white text-white px-8 md:px-10 py-3 md:py-4 rounded-lg font-bold text-lg md:text-xl hover:bg-white hover:text-[#27AE60] transition-all duration-300 transform hover:scale-105">
                <i class="fa-solid fa-book mr-2"></i>Nos repas
            </a>
        </div>
    </div>
    
    <!-- Vague decorative en bas -->
    <!-- <div class="absolute bottom-0 w-full">
        <svg class="w-full h-20 md:h-32" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.87,168.19-17.54,250.45-.39C823.78,31,906.4,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#ffffff" opacity="1"></path>
        </svg>
    </div> -->
</div>
<div id="menu_today" class="w-full bg-white py-12 md:py-20 px-4 md:px-8 lg:px-16">
    <div class="max-w-6xl mx-auto">
        <div class="mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-[#27AE60] mb-2">Menu du Jour</h2>
            <p class="text-gray-600 text-lg">Découvrez ce que nous vous proposons aujourd'hui</p>
        </div>
        
        @if(isset($meal))
            <div class="bg-linear-to-br from-white to-gray-50 rounded-2xl shadow-lg overflow-hidden border-l-4 border-[#F39C12] hover:shadow-xl transition-shadow duration-300">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 p-6 md:p-10">
                    <div class="flex items-center justify-center">
                        <img src="{{$meal->menu->imageUrl()}}" alt="{{$meal->menu->name_menu}}" class="w-full h-64 md:h-80 object-cover rounded-xl shadow-md"/>
                    </div>
                    
                    <!-- Contenu -->
                    <div class="flex flex-col justify-center">
                        <div class="mb-4">
                            <span class="inline-block bg-[#F39C12] text-white px-4 py-1 rounded-full text-sm font-bold">Aujourd'hui</span>
                        </div>
                        
                        <h3 class="text-3xl md:text-4xl font-bold text-[#27AE60] mb-4">{{$meal->menu->name_menu}}</h3>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-bowl-food text-[#F39C12] text-2xl"></i>
                                <div>
                                    <p class="text-gray-600 text-sm">Plats disponibles</p>
                                    <p class="text-2xl font-bold text-[#27AE60]">{{$reste}}</p>
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-gray-700 text-lg mb-6 leading-relaxed">Ce délicieux menu est préparé avec soin par nos cuisiniers. Commandez maintenant pour réserver votre plat!</p>
                        
                        @if(!$disabled)
                             @if(auth()->user())
                             @if(auth()->user()->role=="EMPLOYE")
                            <button type="button" id="openModal" class="bg-[#F39C12] text-white px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#E67E22] transition-all duration-300 transform hover:scale-105 shadow-lg inline-flex items-center justify-center gap-2 w-full md:w-auto cursor-pointer">
                                <i class="fa-solid fa-shopping-cart"></i>Commander maintenant
                            </button>
                            @endif
                            @if(auth()->user()->role != "EMPLOYE")
                             <button type="button" class="bg-gray-500 text-white px-6 py-3 rounded-lg font-bold text-lg inline-flex items-center justify-center gap-2 w-full md:w-auto" disabled>
                                <i class="fa-solid fa-shopping-cart"></i>Votre status vous interdit de commander 
                            </button>
                            @endif
                            @else
                             <button type="button" id="openModal" class="bg-[#F39C12] text-white px-6 py-3 rounded-lg font-bold text-lg hover:bg-[#E67E22] transition-all duration-300 transform hover:scale-105 shadow-lg inline-flex items-center justify-center gap-2 w-full md:w-auto cursor-pointer">
                                <i class="fa-solid fa-shopping-cart"></i>Commander maintenant
                            </button> 
                            @endif
                        @else
                            <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4">
                                <p class="text-red-600 font-bold text-center"><i class="fa-solid fa-exclamation-circle mr-2"></i>Épuisé pour aujourd'hui</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <!-- Pas de menu -->
            <div class="bg-linear-to-r from-orange-50 to-yellow-50 rounded-2xl shadow-lg p-10 md:p-16 text-center border-l-4 border-[#F39C12]">
                <i class="fa-solid fa-calendar-xmark text-6xl text-[#F39C12] mb-4"></i>
                <h3 class="text-2xl md:text-3xl font-bold text-[#27AE60] mb-3">Aucun menu pour aujourd'hui</h3>
                <p class="text-gray-700 text-lg mb-6">Le menu du jour n'a pas encore été défini. Voici les raisons possibles:</p>
                <ul class="text-left inline-block space-y-3">
                    <li class="flex items-center gap-3 text-gray-700">
                        <i class="fa-solid fa-circle-check text-[#F39C12]"></i>
                        Indisponibilité du prestataire pour raisons personnelles
                    </li>
                    <li class="flex items-center gap-3 text-gray-700">
                        <i class="fa-solid fa-circle-check text-[#F39C12]"></i>
                        Le prestataire ne propose pas de menu ce jour
                    </li>
                </ul>
                <p class="text-gray-600 mt-6">Revenez demain pour consulter le menu!</p>
            </div>
        @endif
    </div>
</div>
<div id="nos_repas" class="w-full bg-linear-to-b from-gray-50 to-white py-16 md:py-24 px-4 md:px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12 md:mb-16">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-[#27AE60] mb-4">Nos Repas Populaires</h2>
            <p class="text-gray-600 text-lg md:text-xl max-w-2xl mx-auto">Découvrez la variété de nos plats typiques préparés avec passion. Chaque repas est une expérience culinaire unique.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="images/ndole.webp" alt="Le Ndole" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">Le Ndole</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Un des mets camerounais les plus savoureux et délicieux à manger. Préparé avec les meilleures épices.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
             
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="/images/ikok.jpg" alt="Le kok" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">L'Okok</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Feuilles d'okok écrasées, cuisinées avec arachide et huile de palme.Plat riche au goût traditionnel et savoureux.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
             
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="/images/poisson.jpg" alt="Le Poisson" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">Le Poisson braisé</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Poisson grillé à la braise,bien assaisonné aux épices locales.Un goût fumé et irrésistible.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
             
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="/images/hero.webp" alt="Eru" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">Eru</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Savoureux mélange de feuille d'eru et waterleafe,cuisiné avec viande et poisson fumé.Un plat riche,parfumé et plein de caractère.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="/images/pile.jpg" alt="Le Pile" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">Le Pilé</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Pommes de terre écrasées,douce et bien assaissonées.Un accompagnement simple,fondant et savoureux.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
             <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border-2 border-transparent hover:border-[#F39C12]">
                <div class="relative h-56 md:h-64 overflow-hidden bg-linear-to-br from-gray-200 to-gray-300">
                    <img src="/images/taros.webp" alt="Le taro" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"/>
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 md:p-7">
                    <h3 class="text-xl md:text-2xl font-bold text-[#27AE60] mb-2 group-hover:text-[#F39C12] transition-colors">Le Taro</h3>
                    <p class="text-gray-600 text-sm md:text-base mb-4">Taro écrasé accompagné d'une sauce jaune parfumée et rempli d'obstacles que sont la viande,la peau et poisson fumé.</p>
                    <div class="flex items-center gap-2 text-[#F39C12]">
                        <i class="fa-solid fa-star"></i>
                        <span class="font-semibold">Très populaire</span>
                    </div>
                </div>
             </div>
        </div>
    </div>
</div>

<div class="w-full bg-white py-16 md:py-24 px-4 md:px-8 lg:px-16">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-[#27AE60] mb-4">Pourquoi choisir cantiX ?</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 bg-linear-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fa-solid fa-clock text-5xl text-[#27AE60] mb-4"></i>
                <h3 class="text-2xl font-bold text-[#27AE60] mb-3">Rapide</h3>
                <p class="text-gray-600">Commandez en quelques clics. Accédez à votre repas sans attendre.</p>
            </div>
            
            <div class="text-center p-8 bg-linear-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fa-solid fa-leaf text-5xl text-[#F39C12] mb-4"></i>
                <h3 class="text-2xl font-bold text-[#27AE60] mb-3">Frais & Sain</h3>
                <p class="text-gray-600">Des repas préparés avec les meilleurs ingrédients frais chaque jour.</p>
            </div>
            <div class="text-center p-8 bg-linear-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <i class="fa-solid fa-mobile text-5xl text-[#27AE60] mb-4"></i>
                <h3 class="text-2xl font-bold text-[#27AE60] mb-3">Accessible</h3>
                <p class="text-gray-600">Utilisable sur tous les appareils, partout, à tout moment.</p>
            </div>
        </div>
    </div>
</div>

<div class="w-full bg-linear-to-br from-[#27AE60] to-[#229954] py-16 md:py-20 px-4 md:px-8 lg:px-16">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Prêt à commander ?</h2>
        <p class="text-white text-lg md:text-xl mb-8 opacity-95">Rejoignez des centaines d'employés qui font confiance à cantiX pour leurs repas quotidiens.</p>
        <a href="#menu_today" class="inline-block bg-[#F39C12] text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-[#E67E22] transition-all duration-300 transform hover:scale-105 shadow-lg">
            <i class="fa-solid fa-arrow-up mr-2"></i>Voir le menu du jour
        </a>
    </div>
</div>

<!-- Modal de confirmation -->
@if(isset($meal))
<div class="fixed top-12 left-0 bg-black bg-opacity-50 h-full w-full z-40 justify-center items-center py-32 overflow-scroll hidden" id="modal">
    <div class="bg-white rounded-2xl shadow-2xl py-8 px-6 md:px-10 max-w-md w-full mx-4" id="modal-content">
        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-[#F39C12] bg-opacity-20 mx-auto mb-4">
            <i class="fa-solid fa-check text-[#F39C12] text-2xl"></i>
        </div>
        
        <h2 class="text-center text-2xl font-bold text-[#27AE60] mb-6">Confirmer votre commande</h2>
        
        <div class="border-t border-b border-gray-200 py-6 mb-6 space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-gray-600 font-medium">Repas:</span>
                <span class="font-bold text-[#27AE60]">{{$meal->menu->name_menu}}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-600 font-medium">Plats disponibles:</span>
                <span class="font-bold text-[#F39C12]">{{$reste}}</span>
            </div>
            <div class="flex justify-center">
                <img src="{{$meal->menu->imageUrl()}}" alt="{{$meal->menu->name_menu}}" class="h-32 w-40 object-cover rounded-lg shadow-md"/>
            </div>
        </div>
        
        <div class="flex gap-4">
            <button id="btn-close" class="flex-1 px-4 py-3 rounded-lg bg-gray-200 text-gray-800 font-bold hover:bg-gray-300 transition-colors cursor-pointer">
                Annuler
            </button>
            <button class="flex-1 px-4 py-3 rounded-lg bg-[#27AE60] text-white font-bold hover:bg-[#229954] transition-colors">
                <a href="{{route('confirm-commande')}}" class="block">Confirmer</a>
            </button>
        </div>
    </div>
</div>
@endif
@if(session("info"))
<div class="fixed top-12 left-0 bg-black bg-opacity-50 h-full w-full z-40 justify-center items-center py-32 overflow-scroll flex" id="modal1">
    <div class="bg-white rounded-2xl shadow-2xl py-8 px-6 md:px-10 max-w-md w-full mx-4 flex flex-col gap-3" id="modal-content">
        <div class="flex gap-2 items-center">
            <i class="fa-solid fa-circle-info mr-2 text-red-500"></i>
            <p class="text-red-500 font-bold">{{session("info")}}</p>
        </div> 
        <hr class="text-gray-300">
        <div class="flex gap-4">
                <button id="btn-close1" class="flex-1 px-4 py-3 rounded-lg bg-gray-200 text-gray-800 font-bold hover:bg-gray-300 transition-colors cursor-pointer">
                    Ok j'ai compris
                </button>
        </div>
    </div>
</div>
@endif

@endsection