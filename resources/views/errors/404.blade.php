<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée - cantiX</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-2xl">
            <!-- Container principal -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-16 text-center">
                <!-- Icône -->
                <div class="mb-8 inline-block">
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-circle-exclamation text-red-500 text-6xl md:text-7xl"></i>
                    </div>
                </div>

                <!-- Code d'erreur -->
                <div class="mb-6">
                    <h1 class="text-8xl md:text-9xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-500 mb-2">404</h1>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-widest">Erreur trouvée</p>
                </div>

                <!-- Message -->
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Page non trouvée</h2>
                <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto leading-relaxed">
                    La page que vous recherchez n'existe pas ou a été supprimée. Vérifiez l'URL et réessayez.
                </p>

                <!-- Suggestions -->
                <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6 mb-8 text-left">
                    <p class="text-blue-700 font-semibold mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-lightbulb text-blue-500"></i>
                        Ce que vous pouvez faire:
                    </p>
                    <ul class="space-y-2 text-blue-600">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-blue-500"></i>
                            Vérifiez que l'URL est correcte
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-blue-500"></i>
                            Retournez à la page d'accueil
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-blue-500"></i>
                            Contactez le support si le problème persiste
                        </li>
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
                        <span>Page précédente</span>
                    </a>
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
