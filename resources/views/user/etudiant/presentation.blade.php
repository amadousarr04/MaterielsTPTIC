<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-5 bg-gray-50 font-body">

    <nav class="z-40 bg-white border-gray-200 shadow-xl rounded-xl dark:bg-gray-900 dark:border-gray-700">
        <div class="flex flex-wrap items-center justify-between max-w-screen-xl p-4 mx-auto">
            <a href="{{ route('accueil') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <x-application-logo class="block w-auto text-gray-800 fill-current h-9" />
            </a>
            <button data-collapse-toggle="navbar-multi-level" type="button"
                class="inline-flex items-center justify-center w-10 h-10 p-2 text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                aria-controls="navbar-multi-level" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
            <div class="hidden w-full md:block md:w-auto" id="navbar-multi-level">
                <ul
                    class="flex flex-col p-4 mt-4 font-medium border border-gray-100 rounded-lg md:p-0 bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                    @guest
                        <li>
                            <a href="{{ route('accueil') }}"
                                class="block px-3 py-2 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent"
                                aria-current="page">Accueil</a>
                        </li>
                    @endguest
                    @auth
                        @if (Auth::user()->profil === 'etudiant')
                            <li>
                                <a href="{{ route('accueiletu') }}"
                                    class="block px-3 py-2 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Accueil
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->profil === 'enseignant')
                            <li>
                                <a href="{{ route('accueilEns') }}"
                                    class="block px-3 py-2 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Accueil
                                </a>
                            </li>
                        @endif
                    @endauth
                    <li>
                        <a href="{{ route('presentation') }}"
                            class="block px-3 py-2  rounded @if (Route::is('presentation')) text-blue-700 @endif hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">
                            Présentation
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}"
                            class="block px-3 py-2  rounded hover:bg-gray-100 @if (Route::is('contact')) text-blue-700 @endif md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Contact
                        </a>
                    </li>
                    @guest
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar"
                                class="flex items-center justify-between w-full px-3 py-2 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent">Connexion
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="gray" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                            <!-- Dropdown menu -->
                            <div id="dropdownNavbar"
                                class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600">

                                <a href="{{ route('login') }}"
                                    class="block px-4 py-2 text-gray-700 text-md hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Se
                                    connecter</a>
                            </div>
                        </li>
                    @endguest
                    @auth
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar"
                                class="flex items-center justify-between w-full px-3 py-2 text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent">{{ Auth::user()->name }}
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="gray" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                            <!-- Dropdown menu -->
                            <div id="dropdownNavbar"
                                class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600">

                                <div class="py-1">
                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-responsive-nav-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </x-responsive-nav-link>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>


    {{-- CODE DE LA PARTIE PRESENTATION --}}

    <div id="sectionCible2">


        <section
            class="shadow-xl rounded-xl m-8 bg-white dark:bg-gray-900 bg-[url('../../public/assets/images/others/ap.svg')]">
            <div class="relative z-10 w-full px-4 py-8 mx-auto text-center lg:py-16">
                <h1
                    class="mb-4 text-3xl font-extrabold leading-none tracking-tight text-yellow-800 md:text-5xl lg:text-6xl dark:text-white">
                    Présentation de l'application</h1>


                {{-- ANIMATION DU TEXTE DE LE PRESENTATION --}}
                <div class="flex items-center justify-center w-full h-full">
                    <h1 id="typewriter"
                        class="mb-8 text-lg font-normal text-justify text-gray-500 lg:text-xl sm:px-16 lg:px-48 dark:text-gray-200">
                    </h1>
                </div>

                <script>
                    const words = [
                        "Bienvenue sur notre plateforme de gestion des emprunts de matériels de travaux pratiques en ligne Chez nous, vous trouverez une solution complète et efficace pour gérer facilement les emprunts de matériel pour vos travaux pratiques. Que vous soyez un étudiant ou un enseignant, notre site vous offre les outils nécessaires pour simplifier et optimiser ce processus crucial. Grâce à notre interface conviviale, vous pouvez facilement consulter le catalogue de matériel Fini les tracas administratifs et les pertes de temps ! Notre plateforme vous permet de gérer vos emprunts en quelques clics, où que vous soyez. Nous sommes déterminés à vous offrir une expérience fluide et sans souci. Notre équipe est à votre disposition pour répondre à vos questions, résoudre vos problèmes et vous accompagner à chaque étape. Rejoignez-nous dès aujourd'hui et découvrez comment notre plateforme peut simplifier la gestion des emprunts de matériel de travaux pratiques pour votre établissement.Avec nous, optimisez votre temps, votre énergie et vos ressources, et concentrez - vous sur ce qui compte vraiment: la réussite de vos projets pédagogiques. Bienvenue sur notre site, votre partenaire de confiance pour une gestion efficace des emprunts de matériel de travaux pratiques en ligne!"
                    ];
                    let i = 0;
                    let j = 0;
                    let currentWord = "";
                    let isDeleting = false;

                    function type() {
                        currentWord = words[i];
                        if (isDeleting) {
                            document.getElementById("typewriter").textContent = currentWord.substring(0, j - 1);
                            j--;
                            if (j == 0) {
                                isDeleting = false;
                                i++;
                                if (i == words.length) {
                                    i = 0;
                                }
                            }
                        } else {
                            document.getElementById("typewriter").textContent = currentWord.substring(0, j + 1);
                            j++;
                            // if (j == currentWord.length) {
                            //     isDeleting = true;
                            // }
                        }
                        setTimeout(type, 10);
                    }

                    type();
                </script>
                {{-- ANIMATION DU TEXTE DE LE PRESENTATION --}}


                <div
                    class="items-center justify-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4 rtl:space-x-reverse">
                    <img src="assets/images/logo/logoUadb.png" alt="logo" width="300px"
                        class="bg-gray-200 text-white rounded-lg inline-flex items-center justify-center px-4 py-2.5 dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700">
                    <img src="assets/images/logo/logoUadbIT.png" alt="logo" width="230px"
                        class="inline-flex items-center justify-center p-1 px-4 py-0 text-white bg-gray-200 rounded-lg dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700">

                    <div class="text-left rtl:text-right">
                        <div class="mb-1 text-xs">Lien</div>
                        <div class="-mt-1 font-sans text-sm font-semibold"><a href="https://uadb.edu.sn/"
                                class="hover:text-blue-700">Site
                                officiel de l'UADB</a></div>
                    </div>
                </div>
            </div>
        </section>

    </div>
    {{-- FIN CODE DE LA PARTIE PRESENTATION --}}

    @include('user.etudiant.footer')


</body>

</html>
