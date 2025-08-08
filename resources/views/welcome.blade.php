<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Brainstorming App - Landing</title>
    @vite('resources/css/app.css')
    <style>
        /* Simple fade animation for slides */
        .fade {
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            position: absolute;
            width: 100%;
            height: 100%;
        }
        .fade.active {
            opacity: 1;
            position: relative;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">Brainstorming App</a>
            <nav class="space-x-6 text-gray-700 hidden md:flex">
             
                <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Connexion</a>
                <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Inscription</a>
            </nav>
            <!-- Mobile menu toggle -->
            <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                </svg>
            </button>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden px-4 pb-4 space-y-3 bg-white">
            <a href="#about" class="block text-gray-700 hover:text-blue-600">À propos</a>
            <a href="#features" class="block text-gray-700 hover:text-blue-600">Fonctionnalités</a>
            <a href="#contact" class="block text-gray-700 hover:text-blue-600">Contact</a>
            <a href="{{ route('login') }}" class="block text-blue-600 font-semibold hover:underline">Connexion</a>
            <a href="{{ route('register') }}" class="block text-blue-600 font-semibold hover:underline">Inscription</a>
        </div>
    </header>

    <main class="flex-grow">

        <!-- Slider Section -->
        <section class="relative h-96 max-w-7xl mx-auto mt-8 rounded-lg overflow-hidden shadow-lg bg-white">
            <div class="relative h-full w-full overflow-hidden">
                <div class="fade active flex flex-col justify-center items-center text-center p-10">
                    <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Organisez vos idées efficacement</h1>
                    <p class="text-gray-700 max-w-xl mb-6">Collaborez, partagez et votez sur des projets innovants avec votre équipe.</p>
                    <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 transition">Commencer maintenant</a>
                </div>
                <div class="fade flex flex-col justify-center items-center text-center p-10">
                    <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Gérez vos projets facilement</h1>
                    <p class="text-gray-700 max-w-xl mb-6">Suivez l’avancement de vos idées et projets en temps réel.</p>
                    <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 transition">Inscrivez-vous aujourd'hui</a>
                </div>
                <div class="fade flex flex-col justify-center items-center text-center p-10">
                    <h1 class="text-4xl font-extrabold text-blue-700 mb-4">Votez et influencez les décisions</h1>
                    <p class="text-gray-700 max-w-xl mb-6">Participez à la sélection des meilleures idées pour faire avancer votre organisation.</p>
                    <a href="{{ route('register') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 transition">Rejoignez-nous</a>
                </div>
            </div>
            <!-- Controls -->
            <button id="prev-slide" aria-label="Previous slide" class="absolute top-1/2 left-4 -translate-y-1/2 bg-white rounded-full shadow p-2 hover:bg-gray-100 transition">
                &#10094;
            </button>
            <button id="next-slide" aria-label="Next slide" class="absolute top-1/2 right-4 -translate-y-1/2 bg-white rounded-full shadow p-2 hover:bg-gray-100 transition">
                &#10095;
            </button>
        </section>

        <!-- About Section -->
        <section id="about" class="max-w-7xl mx-auto mt-20 px-6 text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">À propos de Brainstorming App</h2>
            <p class="text-gray-600 max-w-3xl mx-auto">
                Brainstorming App est une plateforme collaborative qui facilite la gestion des idées, des projets et des votes.
                Que vous soyez une équipe, une organisation ou un groupe d'étudiants, notre application vous aide à organiser vos travaux de façon efficace.
            </p>
        </section>

        <!-- Features Section -->
        <section id="features" class="max-w-7xl mx-auto mt-20 px-6 grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-blue-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h5l5 5v7a2 2 0 01-2 2z" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">Gestion de projets</h3>
                <p class="text-gray-600">Organisez vos projets simplement avec des outils intuitifs et collaboratifs.</p>
            </div>
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-blue-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m0-5v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6m16 0V5a2 2 0 00-2-2H8a2 2 0 00-2 2v7" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">Idées et brainstorming</h3>
                <p class="text-gray-600">Proposez et discutez vos idées pour améliorer votre travail en équipe.</p>
            </div>
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-blue-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <h3 class="text-xl font-semibold mb-2">Système de votes</h3>
                <p class="text-gray-600">Votez pour les meilleures idées et priorisez ce qui compte vraiment.</p>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="max-w-7xl mx-auto mt-20 px-6 text-center mb-20">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Contactez-nous</h2>
            <p class="text-gray-600 max-w-3xl mx-auto mb-6">
                Pour toute question, suggestion ou partenariat, n'hésitez pas à nous écrire.
            </p>
            <a href="mailto:support@brainstormingapp.com" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition">Envoyer un e-mail</a>
        </section>
    </main>

    <footer class="bg-white border-t border-gray-200 p-6 text-center text-gray-500 text-sm">
        © 2025 Brainstorming App. Tous droits réservés.
    </footer>

    <script>
     
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

       
        const slides = document.querySelectorAll('.fade');
        let currentIndex = 0;

        const showSlide = (index) => {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
        };

        document.getElementById('prev-slide').addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            showSlide(currentIndex);
        });

        document.getElementById('next-slide').addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        });

      
        setInterval(() => {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }, 5000);
    </script>
</body>
</html>
