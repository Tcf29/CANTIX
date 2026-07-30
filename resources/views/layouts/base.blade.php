<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <title>@yield("title")</title>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav id="navbar_content" class="sticky top-0 z-50 shadow-md">
        @include("layouts.navbar1")
    </nav>

    <!-- Contenu principal -->
    <div id="content" class="min-h-screen flex flex-col">
        <main class="flex-1">
            @yield("content")
        </main>
        
        <!-- Footer -->
        <footer class="mt-auto">
            @include("layouts.footer")
        </footer>
    </div>
</body>
</html>