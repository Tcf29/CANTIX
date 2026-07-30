<div id="footer" class="bg-gradient-to-b from-gray-900 to-gray-950 text-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Contenu principal -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 mb-12">
            <!-- Section cantiX -->
            <div class="flex flex-col gap-4">
                <div class="text-2xl md:text-3xl font-semibold">
                    <span class="text-[#27AE60]">canti</span><span class="text-[#F39C12] font-bold">X</span>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Votre plateforme de commande en ligne permettant de commander en toute sérénité votre plat en cantine.
                </p>
                <div class="flex gap-4 mt-4">
                    <a href="#" class="text-white hover:text-[#F39C12] transition text-xl"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-white hover:text-[#F39C12] transition text-xl"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="text-white hover:text-[#F39C12] transition text-xl"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>

            <!-- Section Liens rapides -->
            <div class="flex flex-col gap-4">
                <h3 class="text-lg font-bold text-[#F39C12]">Liens rapides</h3>
                <ul class="space-y-3 text-gray-300 text-sm">
                    <li>
                        <a href={{route('index')}} class="hover:text-[#F39C12] transition flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[#27AE60]"></i>
                            Accueil
                        </a>
                    </li>
                    @if(auth()->user())
                    @if(auth()->user()->role == "EMPLOYE")
                    <li>
                        <a href="{{route('commande')}}" class="hover:text-[#F39C12] transition flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[#27AE60]"></i>
                            Ticket
                        </a>
                    </li>
                    @endif
                  @endif
                    <li>
                        <a href={{route('politique')}} class="hover:text-[#F39C12] transition flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-[#27AE60]"></i>
                            Politique de confidentialité
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Section Contact -->
            <div class="flex flex-col gap-4">
                <h3 class="text-lg font-bold text-[#F39C12]">Nous contacter</h3>
                <ul class="space-y-3 text-gray-300 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-phone text-[#27AE60] mt-1 flex-shrink-0"></i>
                        <div>
                            <p class="font-medium text-white">Téléphone</p>
                            <a href="tel:+237675837802" class="hover:text-[#F39C12] transition">+237 675 837 802</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-envelope text-[#27AE60] mt-1 flex-shrink-0"></i>
                        <div>
                            <p class="font-medium text-white">Email</p>
                            <a href="mailto:ndoumbeyann10@gmail.com" class="hover:text-[#F39C12] transition">ndoumbeyann10@gmail.com</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-map-marker-alt text-[#27AE60] mt-1 flex-shrink-0"></i>
                        <div>
                            <p class="font-medium text-white">Adresse</p>
                            <p>Douala, Cameroun</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Ligne de séparation -->
        <div class="border-t border-gray-700 py-6"></div>

        <!-- Bas du footer -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-400 text-sm text-center md:text-left">
                &copy; 2026 <span class="text-[#F39C12] font-bold">cantiX</span>. Tous droits réservés.
            </p>
            <div class="flex gap-6 text-sm text-gray-400">
                <a href={{route('politique')}} class="hover:text-[#F39C12] transition">Politique de confidentialité</a>
            </div>
        </div>
    </div>
</div>