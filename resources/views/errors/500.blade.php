<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur serveur - cantiX</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-12">
        <div class="w-full max-w-2xl">
            <!-- Container principal -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-16 text-center">
                <!-- Icône -->
                <div class="mb-8 inline-block animate-pulse">
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-server text-red-500 text-6xl md:text-7xl"></i>
                    </div>
                </div>

                <!-- Code d'erreur -->
                <div class="mb-6">
                    <h1 class="text-8xl md:text-9xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-orange-500 mb-2">500</h1>
                    <p class="text-gray-600 text-sm font-semibold uppercase tracking-widest">Erreur interne du serveur</p>
                </div>

                <!-- Message -->
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Oups! Quelque chose a mal tourné</h2>
                <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto leading-relaxed">
                    Le serveur a rencontré une erreur inattendue. Nos équipes ont été notifiées et travaillent à la résolution du problème.
                </p>

                <!-- Alerte de urgence -->
                <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6 mb-8">
                    <div class="flex items-start gap-4">
                        <i class="fa-solid fa-triangle-exclamation text-red-500 text-2xl mt-1"></i>
                        <div class="text-left">
                            <p class="text-red-700 font-bold mb-2">Erreur système détectée</p>
                            <p class="text-red-600 text-sm">
                                Nous nous efforçons de résoudre ce problème au plus vite. Votre demande a été enregistrée.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Statut du service -->
                <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6 mb-8 text-left">
                    <p class="text-blue-700 font-semibold mb-3">
                        <i class="fa-solid fa-circle-info mr-2 text-blue-500"></i>
                        Vérification du statut:
                    </p>
                    <ul class="space-y-2 text-blue-600 text-sm">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-500"></i>
                            API: <span class="font-semibold">Vérification...</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-500"></i>
                            Base de données: <span class="font-semibold">Vérification...</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-500"></i>
                            Services: <span class="font-semibold">Vérification...</span>
                        </li>
                    </ul>
                </div>

                <!-- Que faire -->
                <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-8 text-left">
                    <p class="text-green-700 font-semibold mb-3">
                        <i class="fa-solid fa-lightbulb mr-2 text-green-500"></i>
                        Ce que vous pouvez faire:
                    </p>
                    <ul class="space-y-2 text-green-600">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-green-500"></i>
                            Réessayez dans quelques minutes
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-green-500"></i>
                            Videz le cache de votre navigateur
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-chevron-right text-green-500"></i>
                            Essayez une autre page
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
                    <button 
                        onclick="location.reload()"
                        class="bg-gray-200 text-gray-800 font-bold py-4 px-8 rounded-lg hover:bg-gray-300 transition-all duration-300 inline-flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-rotate-right"></i>
                        <span>Actualiser</span>
                    </button>
                </div>

                <!-- Support -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <p class="text-gray-600 mb-4">
                        Si le problème persiste, veuillez nous contacter:
                    </p>
                    <div class="space-y-2">
                        <p class="text-gray-700">
                            <i class="fa-solid fa-envelope mr-2 text-[#F39C12]"></i>
                            <a href="mailto:ndoumbeyann10@gmail.com" class="text-[#27AE60] font-bold hover:underline">
                                ndoumbeyann10@gmail.com
                            </a>
                        </p>
                        <p class="text-gray-700">
                            <i class="fa-solid fa-phone mr-2 text-[#F39C12]"></i>
                            <a href="tel:+237675837802" class="text-[#27AE60] font-bold hover:underline">
                                +237 675 837 802
                            </a>
                        </p>
                    </div>
                </div>

                <!-- ID de suivi -->
                <div class="mt-6 p-4 bg-gray-100 rounded-lg">
                    <p class="text-gray-600 text-xs">
                        ID de suivi: <code class="bg-white px-2 py-1 rounded text-gray-800 font-mono">{{ uniqid() }}</code>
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

    <script>
        // Animation de pulsation
        document.addEventListener('DOMContentLoaded', function() {
            const statusElements = document.querySelectorAll('li span.font-semibold');
            let index = 0;
            
            function updateStatus() {
                statusElements.forEach((el, i) => {
                    if (i === index % statusElements.length) {
                        el.textContent = 'En cours...';
                        el.classList.add('text-orange-500');
                    } else if (i === (index + 1) % statusElements.length) {
                        el.textContent = 'Vérification...';
                        el.classList.remove('text-orange-500');
                    }
                });
                index++;
                setTimeout(updateStatus, 1500);
            }
            updateStatus();
        });
    </script>
</body>
</html>
