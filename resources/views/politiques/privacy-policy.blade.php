@extends("layouts.base")
@section("title", "Politique de Confidentialité - cantiX")
@section("content")
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#27AE60] to-[#1e8449] rounded-2xl shadow-lg p-8 md:p-12 text-white mb-12">
            <h1 class="text-4xl md:text-5xl font-black mb-3">Politique de Confidentialité</h1>
            <p class="text-green-100 text-lg">Votre vie privée est importante pour nous</p>
            <p class="text-green-200 text-sm mt-4">Dernière mise à jour: {{now()->translatedFormat('d F Y')}}</p>
        </div>

        <!-- Table of Contents -->
        <div class="bg-white rounded-xl shadow-md p-6 md:p-8 mb-8 border-l-4 border-[#27AE60]">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-list text-[#27AE60]"></i>
                Table des Matières
            </h2>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <li><a href="#intro" class="text-[#27AE60] font-semibold hover:underline">Introduction</a></li>
                <li><a href="#info-collect" class="text-[#27AE60] font-semibold hover:underline">Informations Collectées</a></li>
                <li><a href="#utilisation" class="text-[#27AE60] font-semibold hover:underline">Utilisation des Données</a></li>
                <li><a href="#partage" class="text-[#27AE60] font-semibold hover:underline">Partage des Données</a></li>
                <li><a href="#securite" class="text-[#27AE60] font-semibold hover:underline">Sécurité</a></li>
                <li><a href="#droits" class="text-[#27AE60] font-semibold hover:underline">Vos Droits</a></li>
            </ul>
        </div>

        <!-- Content Sections -->
        <div class="space-y-8">
            <!-- Section 1 -->
            <div id="intro" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-blue-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500"></i>
                    Introduction
                </h2>
                <p class="text-gray-700 leading-relaxed">
                    Bienvenue sur cantiX. Cette politique de confidentialité explique comment nous collectons, utilisons, divulguons et protégeons vos informations lorsque vous utilisez notre plateforme de gestion de cantine. Nous nous engageons à protéger votre vie privée et à garantir que vous disposez d'une expérience positive sur nos plateformes.
                </p>
            </div>

            <!-- Section 2 -->
            <div id="info-collect" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-green-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-database text-green-500"></i>
                    Informations Collectées
                </h2>
                <div class="space-y-4">
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-user"></i>
                            Informations Personnelles
                        </h3>
                        <ul class="text-gray-700 space-y-1 ml-6">
                            <li>• Nom complet et prénom</li>
                            <li>• Adresse e-mail professionnelle</li>
                            <li>• Numéro de téléphone</li>
                            <li>• Service/Département</li>
                            <li>• Nom d'utilisateur et mot de passe</li>
                        </ul>
                    </div>

                    <div class="bg-orange-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-utensils"></i>
                            Données de Consommation
                        </h3>
                        <ul class="text-gray-700 space-y-1 ml-6">
                            <li>• Historique des commandes</li>
                            <li>• Préférences alimentaires</li>
                            <li>• Horaires d'accès</li>
                            <li>• Historique de facturation</li>
                        </ul>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-computer"></i>
                            Données Techniques
                        </h3>
                        <ul class="text-gray-700 space-y-1 ml-6">
                            <li>• Adresse IP</li>
                            <li>• Type de navigateur</li>
                            <li>• Système d'exploitation</li>
                            <li>• Pages visitées et durée</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Section 3 -->
            <div id="utilisation" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-orange-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-cogs text-orange-500"></i>
                    Utilisation des Données
                </h2>
                <div class="bg-gradient-to-r from-orange-50 to-amber-50 p-6 rounded-lg">
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span><strong>Gestion des Comptes:</strong> Créer et gérer votre compte utilisateur</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span><strong>Traitement des Commandes:</strong> Traiter vos commandes et paiements</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span><strong>Communication:</strong> Envoyer des notifications et mises à jour</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span><strong>Amélioration du Service:</strong> Analyser et améliorer nos services</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-check text-green-500 mt-1"></i>
                            <span><strong>Conformité Légale:</strong> Respecter nos obligations légales</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Section 4 -->
            <div id="partage" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-purple-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-share-nodes text-purple-500"></i>
                    Partage des Données
                </h2>
                <div class="space-y-4">
                    <p class="text-gray-700">Vos données ne sont partagées que lorsque cela est nécessaire:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-800 mb-2">Partenaires Autorisés</h4>
                            <p class="text-sm text-gray-700">Prestataires de services, fournisseurs de paiement</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h4 class="font-bold text-gray-800 mb-2">Obligations Légales</h4>
                            <p class="text-sm text-gray-700">Conformité légale et demandes judiciaires</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5 -->
            <div id="securite" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-red-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-shield text-red-500"></i>
                    Sécurité des Données
                </h2>
                <div class="bg-red-50 p-6 rounded-lg">
                    <p class="text-gray-700 mb-4">Nous mettons en œuvre des mesures de sécurité appropriées:</p>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-green-500"></i>
                            Chiffrement SSL/TLS
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-green-500"></i>
                            Pare-feu et protections anti-malware
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-green-500"></i>
                            Contrôle d'accès basé sur les rôles
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check-circle text-green-500"></i>
                            Audits de sécurité réguliers
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Section 6 -->
            <div id="droits" class="bg-white rounded-xl shadow-md p-6 md:p-8 border-l-4 border-green-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-gavel text-green-500"></i>
                    Vos Droits
                </h2>
                <div class="bg-green-50 p-6 rounded-lg space-y-3">
                    <p class="text-gray-700"><strong>Droit d'accès:</strong> Vous pouvez demander l'accès à vos données personnelles</p>
                    <p class="text-gray-700"><strong>Droit de rectification:</strong> Vous pouvez corriger vos données</p>
                    <p class="text-gray-700"><strong>Droit à l'oubli:</strong> Vous pouvez demander la suppression de vos données</p>
                    <p class="text-gray-700"><strong>Droit à la portabilité:</strong> Vous pouvez recevoir vos données dans un format structuré</p>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="bg-gradient-to-r from-[#27AE60] to-[#1e8449] rounded-2xl shadow-lg p-8 md:p-10 text-white mt-12">
            <h2 class="text-2xl font-bold mb-4">Questions sur notre Politique?</h2>
            <p class="text-green-100 mb-6">Si vous avez des questions concernant cette politique de confidentialité, veuillez nous contacter:</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-600 p-4 rounded-lg">
                    <p class="text-xs text-green-100 mb-1">Email</p>
                    <p class="font-bold">ndoumbeyann10@gmail.com</p>
                </div>
                <div class="bg-green-600 p-4 rounded-lg">
                    <p class="text-xs text-green-100 mb-1">Téléphone</p>
                    <p class="font-bold">+237 675 837 802</p>
                </div>
                <div class="bg-green-600 p-4 rounded-lg">
                    <p class="text-xs text-green-100 mb-1">Adresse</p>
                    <p class="font-bold">Douala, Cameroun</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
