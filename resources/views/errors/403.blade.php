<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès non autorisé - cantiX</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-2xl">
            <!-- Container principal -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-16 text-center">
                <!-- Icône -->
                <div class="mb-8 inline-block">
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-lock text-orange-500 text-6xl md:text-7xl"></i>
                    </div>
                </div>

                <!-- Code d'erreur -->
                <div class="mb-6">
                    <h1 class="text-8xl md:text-9xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-500 mb-2">403</h1>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-widest">Accès interdit</p>
                </div>

                <!-- Message -->
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Accès non autorisé</h2>
                <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto leading-relaxed">
                    Vous n'avez pas les permissions nécessaires pour accéder à cette ressource. Contactez un administrateur si vous pensez que c'est une erreur.
                </p>

                <!-- Informations de sécurité -->
                <div class="bg-orange-50 border-l-4 border-orange-500 rounded-lg p-6 mb-8 text-left">
                    <p class="text-orange-700 font-semibold mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-shield text-orange-500"></i>
                        Raisons possibles:
                    </p>
                    <ul class="space-y-2 text-orange-600">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-times text-orange-500"></i>
                            Vous n'avez pas le rôle requis
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-times text-orange-500"></i>
                            Votre compte n'a pas accès à cette fonctionnalité
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-times text-orange-500"></i>
                            La ressource est restreinte à des utilisateurs spécifiques
                        </li>
                    </ul>
                </div>

                <!-- Actions suggérées -->
                <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6 mb-8 text-left">
                    <p class="text-blue-700 font-semibold mb-3">
                        <i class="fa-solid fa-info-circle mr-2 text-blue-500"></i>
                        Comment procéder:
                    </p>
                    <ul class="space-y-2 text-blue-600 text-sm">
                        <li>• Connectez-vous avec les bonnes identifiants</li>
                        <li>• Demandez à un administrateur d'activer votre accès</li>
                        <li>• Consultez la politique d'accès de votre organisation</li>
                    </ul>
                </div>

                <!-- Boutons d'action -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a 
                        href="/" 
                        class="bg-gradient-to-r from-[#27AE60] to-[#229954] text-white font-bold py-4 px-8 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 inline-flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-home"></i>
                        <span>Retour à l'accueil</span>
                    </a>
                    <a 
                        href="javascript:history.back()" 
                        class="bg-gray-200 text-gray-800 font-bold py-4 px-8 rounded-lg hover:bg-gray-300 transition-all duration-300 inline-flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Retour</span>
                    </a>
                </div>

                <!-- Support -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <p class="text-gray-600">
                        Besoin d'aide? 
                        <a href="mailto:support@cantix.com" class="text-[#27AE60] font-bold hover:underline">
                            Contactez le support
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-12">
                <p class="text-gray-600">
                    <span class="text-[#27AE60] font-bold">cantiX</span> - Gestion de cantine
                </p>
            </div>
        </div>
    </div>
</body>
</html>
