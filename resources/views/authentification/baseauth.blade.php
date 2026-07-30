<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title")</title>
    @vite(["resources/css/app.css","resources/js/app.js"])
</head>
<body class="bg-gray-50">
    <div id="content" class="w-full min-h-screen flex flex-col lg:flex-row">
        <!-- Colonne gauche - Image (cachée sur mobile) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-[#27AE60] to-[#1e8449] relative overflow-hidden items-center justify-center">
            <div class="absolute inset-0 opacity-20 bg-[url(/public/images/login.jpg)] bg-cover bg-center"></div>
            <div class="relative z-10 text-center px-8">
                <div class="mb-8 animate-bounce">
                    <i class="fa-solid fa-utensils text-white text-6xl"></i>
                </div>
                <h2 class="text-4xl font-bold text-white mb-4">Bienvenue sur</h2>
                <p class="text-white text-5xl font-bold mb-6">canti<span class="text-[#F39C12]">X</span></p>
                <p class="text-white text-lg opacity-90 max-w-md">Gérez vos repas à la cantine en toute simplicité et rapidité.</p>
            </div>
        </div>

        <!-- Colonne droite - Formulaire -->
        <div class="w-full lg:w-1/2 flex flex-col">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
                <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
                    <a href={{route('index')}} class="text-[#27AE60] text-2xl lg:text-3xl font-semibold hover:opacity-80 transition">
                        canti<span class="text-[#F39C12] font-bold">X</span>
                    </a>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="flex-1 flex items-center justify-center px-4 py-8 lg:py-12">
                <div class="w-full max-w-md">
                    @yield("content")
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 border-t border-gray-200 py-4 px-4 text-center text-xs text-gray-600">
                <p>&copy; 2026 cantiX. Tous droits réservés.</p>
            </div>
        </div>
    </div>
</body>
</html>