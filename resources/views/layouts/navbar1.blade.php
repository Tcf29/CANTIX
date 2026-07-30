<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 md:h-20">
            <!-- Logo -->
            <div id="cantix" class="flex-shrink-0">
                <a href={{route('index')}} class="text-[#27AE60] text-2xl md:text-3xl font-semibold hover:opacity-80 transition">
                    canti<span class="text-[#F39C12] text-3xl md:text-4xl font-bold">X</span>
                </a>
            </div>

            @php 
            $route=request()->route()->getName();
            @endphp

            <!-- Menu - Desktop -->
            <nav class="hidden md:flex items-center gap-2 lg:gap-4">
                @guest
                    <!-- Non authentifié -->
                    <a 
                        href={{route('index')}} 
                        @class([
                            "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                            "bg-[#27AE60] text-white" => $route=="index",
                            "text-gray-700 hover:bg-gray-100" => $route!="index"
                        ])
                    >
                        <i class="fa-solid fa-home"></i>
                        <span class="hidden lg:inline">Accueil</span>
                    </a>
                    <a 
                        href={{route('sign-in')}} 
                        @class([
                            "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                            "bg-[#27AE60] text-white" => $route=="sign-in",
                            "text-gray-700 hover:bg-gray-100" => $route!="sign-in"
                        ])
                    >
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Connexion</span>
                    </a>
                    <a 
                        href={{route('sign-up')}} 
                        @class([
                            "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                            "bg-[#F39C12] text-white" => $route=="sign-up",
                            "text-gray-700 hover:bg-gray-100" => $route!="sign-up"
                        ])
                    >
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Inscription</span>
                    </a>
                @endguest

                @auth
                    <!-- Authentifié -->
                    <a 
                        href={{route('index')}} 
                        @class([
                            "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                            "bg-[#27AE60] text-white" => $route=="index",
                            "text-gray-700 hover:bg-gray-100" => $route!="index"
                        ])
                    >
                        <i class="fa-solid fa-home"></i>
                        <span class="hidden lg:inline">Accueil</span>
                    </a>

                    @if(auth()->user()->role=="EMPLOYE")
                        <a 
                            href={{route('commande')}} 
                            @class([
                                "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                                "bg-[#27AE60] text-white" => $route=="commande",
                                "text-gray-700 hover:bg-gray-100" => $route!="commande"
                            ])
                        >
                            <i class="fa-solid fa-ticket"></i>
                            <span class="hidden lg:inline">Tickets</span>
                        </a>
                    @endif

                    <div class="border-l border-gray-300 h-6 mx-2"></div>

                    @if(auth()->user()->role=="EMPLOYE")
                        <a 
                            href={{route('compte',["employee"=>auth()->user()->id])}} 
                            @class([
                                "flex items-center gap-2 px-4 py-2 rounded-lg transition duration-300",
                                "bg-[#27AE60] text-white" => $route=="compte",
                                "text-gray-700 hover:bg-gray-100" => $route!="compte"
                            ])
                        >
                            <i class="fa-solid fa-user"></i>
                            <span class="hidden lg:inline">Mon Compte</span>
                        </a>
                        <a 
                            href={{route('compte-logout',["employee"=>auth()->user()->id])}} 
                            class="flex items-center gap-2 px-4 py-2 rounded-lg text-gray-700 hover:bg-red-100 hover:text-red-600 transition duration-300"
                        >
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="hidden lg:inline">Déconnexion</span>
                        </a>
                    @else
                        <a 
                            href="{{route('compte-logoutUser',['user'=>auth()->user()->id])}}" 
                            class="flex items-center gap-2 px-4 py-2 rounded-lg text-gray-700 hover:bg-red-100 hover:text-red-600 transition duration-300"
                        >
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="hidden lg:inline">Déconnexion</span>
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Menu Mobile - Hamburger -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-[#27AE60] transition cursor-pointer">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>
        </div>

        <!-- Menu Mobile Dropdown -->
        <nav id="mobile-menu" class="hidden md:hidden border-t border-gray-200 pb-4">
            @guest
                <a href={{route('index')}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-home mr-2"></i>Accueil
                </a>
                <a href={{route('sign-in')}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>Connexion
                </a>
                <a href={{route('sign-up')}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-user-plus mr-2"></i>Inscription
                </a>
            @endguest

            @auth
                <a href={{route('index')}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-home mr-2"></i>Accueil
                </a>
                @if(auth()->user()->role=="EMPLOYE")
                    <a href={{route('commande')}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                        <i class="fa-solid fa-ticket mr-2"></i>Tickets
                    </a>
                    <a href={{route('compte',["employee"=>auth()->user()->id])}} class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">
                        <i class="fa-solid fa-user mr-2"></i>Mon Compte
                    </a>
                    <a href={{route('compte-logout',["employee"=>auth()->user()->id])}} class="block px-4 py-3 text-red-600 hover:bg-red-50 transition">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i>Déconnexion
                    </a>
                @else
                    <a href="{{route('compte-logoutUser',['user'=>auth()->user()->id])}}" class="block px-4 py-3 text-red-600 hover:bg-red-50 transition">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i>Déconnexion
                    </a>
                @endif
            @endauth
        </nav>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn?.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    });
</script>