<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="p-5 bg-gray-50 font-body">
    <div class="fixed z-50 text-center top-1/2 left-1/2" id="chargement">
        <div class="relative">
            <div class="w-24 h-24 border-t-8 border-b-8 border-gray-200 rounded-full"></div>
            <div class="absolute top-0 left-0 w-24 h-24 border-t-8 border-b-8 border-blue-500 rounded-full animate-spin">
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("chargement").style.display = "none";
        });
    </script>

    <nav class="z-40 mb-4 bg-white border-gray-200 shadow-xl rounded-xl dark:bg-gray-900 dark:border-gray-700">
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
                    <li>
                        <a href="{{ route('accueil') }}"
                            class="block px-3 py-2 bg-blue-700 rounded @if (Route::is('accueil')) text-blue-700 @else text-gray-900 @endif md:bg-transparent  md:p-0 md:dark:text-blue-500 dark:bg-blue-600 md:dark:bg-transparent">Accueil</a>
                    </li>
                    <li>
                        <button onclick="scrollToSection2()"
                            class="block px-3 py-2 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">
                            Présentation</button>
                    </li>
                    <li>
                        <button onclick="scrollToSection()"
                            class="block px-3 py-2 text-gray-900 rounded hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Contact</button>
                    </li>
                    @guest
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar"
                                class="flex items-center justify-between w-full px-3 py-2 text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:hover:bg-gray-700 md:dark:hover:bg-transparent">Connexion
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

    @if (session('success'))
        <div class="alert alert-success">
            <div id="toast-success"
                class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                    </svg>
                    <span class="sr-only">Check icon</span>
                </div>
                <div class="text-sm font-normal ms-3">{{ session('success') }}</div>
                <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-success" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div id="alert-2"
            class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
            role="alert">
            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
            </svg>
            <span class="sr-only">Info</span>
            <div class="text-sm font-medium ms-3">
                {{ session('error') }}
            </div>
            <button type="button"
                class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-gray-700"
                data-dismiss-target="#alert-2" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
            </button>
        </div>
    @endif

    {{-- CODE CAROUSEL --}}
    <div class="z-30 p-0 my-5">
        <div id="default-carousel" class="relative w-full rounded-xl" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg shadow-xl md:h-64 rounded-xl">
                <!-- Item 1 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="assets/images/others/imgcarrousel1.jpg"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 rounded-xl top-1/2 left-1/2"
                        alt="Image">
                </div>
                <!-- Item 2 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="assets/images/others/imgcarrousel2.jpg"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 rounded-xl top-1/2 left-1/2"
                        alt="Image">
                </div>
                <!-- Item 3 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="assets/images/others/imgcarrousel3.jpg"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 rounded-xl top-1/2 left-1/2"
                        alt="Image">
                </div>
                <!-- Item 4 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="assets/images/others/imgcarrousel4.jpg"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 rounded-xl top-1/2 left-1/2"
                        alt="Image">
                </div>
                <!-- Item 5 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="assets/images/others/imgcarrousel5.jpg"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 rounded-xl top-1/2 left-1/2"
                        alt="Image">
                </div>
            </div>
            <!-- Slider indicators -->
            <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2 rtl:space-x-reverse">
                <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1"
                    data-carousel-slide-to="0"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2"
                    data-carousel-slide-to="1"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 3"
                    data-carousel-slide-to="2"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 4"
                    data-carousel-slide-to="3"></button>
                <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 5"
                    data-carousel-slide-to="4"></button>
            </div>
            <!-- Slider controls -->
            <button type="button"
                class="absolute top-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer start-0 group focus:outline-none"
                data-carousel-prev>
                <span
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 1 1 5l4 4" />
                    </svg>
                    <span class="sr-only">Previous</span>
                </span>
            </button>
            <button type="button"
                class="absolute top-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer end-0 group focus:outline-none"
                data-carousel-next>
                <span
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <span class="sr-only">Next</span>
                </span>
            </button>
        </div>
    </div>
    {{-- FIN CODE CAROUSEL --}}



    <!-- Container for demo purpose -->
    <div
        class="container mx-auto my-0 text-blue-700 bg-gray-50 md:px-6 rounded-xl bg-cover bg-[100%] bg-no-repeat bg-[url('../../public/assets/images/others/ap.svg')]">
        <!-- Section: Design Block -->
        <section class="mb-4 text-center lg:text-left">
            <div class="px-6 py-6 md:px-12">
                <div class="grid items-center lg:grid-cols-2 lg:gap-x-12">
                    <div class="mb-12 lg:mb-0">
                        <h2 class="my-4 text-3xl font-bold leading-tight tracking-tight xl:text-7xl">
                            Emprunt de matériels de TP<br />
                            <span class="text-gray-700 dark:text-gray-400">en ligne</span>
                        </h2>
                        @auth
                            @if (Auth::user()->profil === 'etudiant')
                                <a href="{{ route('accueiletu') }}"
                                    class="flex items-center justify-center px-8 py-2 text-base font-medium text-white uppercase bg-blue-700 border border-transparent rounded-md w-max hover:bg-gray-600 md:py-2 md:text-lg md:px-10">
                                    Démarrer
                                </a>
                            @endif
                            @if (Auth::user()->profil === 'enseignant')
                                <a href="{{ route('accueilEns') }}"
                                    class="flex items-center justify-center px-8 py-2 text-base font-medium text-white uppercase bg-blue-700 border border-transparent rounded-md w-max hover:bg-gray-600 md:py-2 md:text-lg md:px-10">
                                    Démarrer
                                </a>
                            @endif
                            @if (Auth::user()->profil === 'administrateur')
                                <a href="{{ route('dashboard') }}"
                                    class="flex items-center justify-center px-8 py-2 text-base font-medium text-white uppercase bg-blue-700 border border-transparent rounded-md w-max hover:bg-gray-600 md:py-2 md:text-lg md:px-10">
                                    Démarrer
                                </a>
                            @endif
                            @if (Auth::user()->profil === 'chefDeDepartement')
                                <a href="{{ route('accueilChefDeDepartement') }}"
                                    class="flex items-center justify-center px-8 py-2 text-base font-medium text-white uppercase bg-blue-700 border border-transparent rounded-md w-max hover:bg-gray-600 md:py-2 md:text-lg md:px-10">
                                    Démarrer
                                </a>
                            @endif
                        @endauth
                        @guest
                            <a href="{{ route('login') }}"
                                class="flex items-center justify-center px-8 py-2 text-base font-medium text-white uppercase bg-blue-700 border border-transparent rounded-md w-max hover:bg-gray-600 md:py-2 md:text-lg md:px-10">
                                Démarrer
                            </a>
                        @endguest

                    </div>

                    <div class="mb-12 lg:mb-0">
                        <img src="assets/images/others/IMG2.jpg"
                            class="float-right border-2 shadow-xl rounded-xl dark:shadow-black/20" alt="" />
                    </div>
                </div>
            </div>
        </section>
        <!-- Section: Design Block -->
    </div>
    <!-- Container for demo purpose -->



    <!-- Section: Design Block -->
    <section class="mb-20">

        <!-- Background image -->
        <div
            class=" rounded-xl relative overflow-hidden bg-cover bg-no-repeat bg-[50%] bg-[url('../../public/assets/images/others/imgaccueil2.jpg')] h-[500px]">
        </div>

        <div class="px-6 mx-auto w-100 sm:max-w-2xl md:max-w-3xl md:px-12 lg:max-w-5xl xl:max-w-7xl xl:px-32">
            <div class="text-center">
                <div
                    class="block rounded-lg bg-[hsla(0,0%,100%,0.55)] px-6 py-12 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] dark:bg-[hsla(0,0%,5%,0.55)] dark:shadow-black/20 md:py-16 md:px-12 mt-[-170px] backdrop-blur-[30px]">
                    <h1 class="mt-2 mb-16 text-4xl font-bold tracking-tight md:text-6xl xl:text-7xl">
                        Bienvenue dans l'UFR SATIC <br /><span class="text-blue-700">Département TIC</span>
                    </h1>

                    @guest
                        <a class="mb-2 inline-block rounded bg-blue-700 px-12 pt-4 pb-3.5 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-primary-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-primary-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-primary-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] md:mr-2 md:mb-0"
                            data-te-ripple-init data-te-ripple-color="light" href="{{ route('login') }}" role="button">
                            COMMENCER
                        </a>
                    @endguest
                </div>
            </div>
        </div>
        <!-- Background image -->
    </section>
    <!-- Section: Design Block -->


    {{-- DESIGN DES MATERIEL INCLINES --}}
    {{-- <section class="overflow-hidden bg-zinc-50">
        <div
            class="flex flex-col justify-center max-w-screen-xl px-8 py-12 mx-auto space-y-24 2xl:max-w-screen-3xl md:px-12 lg:py-24 h-svh">
            <div class="flex flex-col mx-auto sm:flex-row">
                <!--- Starts component --> <a href="#_"> <img src="assets/images/others/mat1.jpg"
                        class="h-64 duration-500 origin-bottom transform rounded-xl rotate-6 hover:rotate-0 hover:-translate-y-12 hover:scale-150"
                        alt="#_"> </a><a href="#_"> <img src="assets/images/others/mat2.jpg"
                        class="h-64 duration-500 origin-bottom transform rounded-xl -rotate-12 hover:rotate-0 hover:-translate-y-12 hover:scale-150"
                        alt="#_"> </a><a href="#_"> <img src="assets/images/others/mat3.png"
                        class="h-64 duration-500 origin-bottom transform rounded-xl rotate-6 hover:rotate-0 hover:-translate-y-12 hover:scale-150"
                        alt="#_"> </a><a href="#_"> <img src="assets/images/others/mat4.jpg"
                        class="h-64 duration-500 origin-bottom transform rounded-xl -rotate-12 hover:rotate-0 hover:-translate-y-12 hover:scale-150"
                        alt="#_"> </a>
                <!--- Ends component -->
            </div> <!-- Starts links to tutorial -->
        </div>
    </section> --}}
    {{-- DESIGN DES MATERIEL INCLINES --}}



    <div class="grid grid-cols-1 gap-10 my-4 sm:grid-cols-2 md:grid-cols-4">
        @foreach ($materiels as $materiel)
            <!-- CARD 1 -->
            <div class="flex flex-col overflow-hidden rounded shadow-lg">
                <a href="#"></a>
                <div class="relative">
                    <div>
                        <img class="w-full h-56" src="{{ $materiel->photo }}" alt="img materiel">
                        <div
                            class="absolute top-0 bottom-0 left-0 right-0 transition duration-300 bg-gray-900 opacity-25 hover:bg-transparent">
                        </div>
                    </div>
                    <form action="{{ route('liste.materiels.par.categorie') }}" method="POST">
                        @csrf
                        @method('POST')
                        <input type="hidden" name="idCategorie" value="{{ $materiel->categorie->id }}">
                        <button type="submit"
                            class="absolute top-0 right-0 px-4 py-2 mt-3 mr-3 font-bold text-blue-700 transition duration-500 ease-in-out bg-gray-200 rounded-md hover:bg-blue-700 hover:text-white">
                            {{ $materiel->categorie->nomCat }}
                        </button>
                    </form>
                </div>
                <div class="px-6 py-4 mb-auto">
                    <div class="inline-block mb-2 text-lg font-medium transition duration-500 ease-in-out">
                        {{ Str::limit($materiel->nom, 35) }}</div>
                    {{-- <p class="text-sm text-gray-500">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                    </p> --}}

                </div>
                <div class="flex flex-row items-center justify-between px-6 py-3 bg-gray-100">

                    <span href="#"
                        class="flex flex-row items-center py-1 mr-1 text-xs text-gray-900 font-regular">
                        <form action="{{ route('details.materiel') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idMat" value="{{ $materiel->id }}">

                            <button
                                class="hover:bg-blue-500 inline-block w-full rounded bg-blue-700 px-6 p-1 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">Emprunter</button>
                        </form>
                    </span>

                    <span href="#"
                        class="flex flex-row items-center py-1 mr-1 text-xs text-gray-900 font-regular">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                        </svg>
                        <span class="ml-1">{{ $materiel->quantite }}</span>
                    </span>
                    </span>
                </div>
            </div>
        @endforeach
    </div><br>
    <div class="grid justify-center mt-0 mb-5 text-center">
        {{ $materiels->links() }}
    </div>



    <!-- Container for demo purpose -->
    <div class="container mx-auto my-0 text-blue-700 bg-white md:px-6 rounded-xl">
        <!-- Section: Design Block -->
        <section class="mb-4 text-center lg:text-left">
            <div class="px-6 py-12 md:px-12">
                <div class="grid items-center lg:grid-cols-2 lg:gap-x-12">


                    <div class="mb-12 lg:mb-0">
                        <img src="assets/images/others/IMG3.jpg"
                            class="w-full shadow-xl rounded-xl dark:shadow-black/20" alt="" />
                    </div>
                    <div class="mb-12 lg:mb-0">
                        <h2 class="my-12 text-6xl font-bold leading-tight tracking-tight">
                            CAMERA PRO AGAC30
                            <br />
                            <span class="text-gray-700 dark:text-gray-400">Matériel MULTIMEDIA</span>
                        </h2>
                    </div>
                </div>
            </div>
        </section>
        <!-- Section: Design Block -->
    </div>
    <!-- Container for demo purpose -->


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
                        setTimeout(type, 20);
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



    <!-- Container for demo purpose -->
    <div class="container mx-auto my-8 md:px-6" id="sectionCible">
        <!-- Section: Design Block -->
        <section class="mb-8">
            <div
                class="relative h-[300px] overflow-hidden bg-cover bg-[50%] bg-no-repeat bg-[url('../../public/assets/images/others/ap3.jpg')]">
            </div>
            <div class="container px-6 md:px-12">
                <div
                    class="block rounded-lg bg-[hsla(0,0%,100%,0.8)] px-6 py-12 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)] dark:bg-[hsla(0,0%,5%,0.7)] dark:shadow-black/20 md:py-16 md:px-12 -mt-[100px] backdrop-blur-[30px]">

                    <div>
                        <h2
                            class="p-3 mb-12 text-4xl font-bold text-center text-white uppercase bg-gray-400 shadow-xl rounded-xl">
                            Contacter nous !</h2>
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-full mb-12 shrink-0 grow-0 basis-auto md:px-3 lg:mb-0 lg:w-5/12 lg:px-6">
                            <form method="POST" action="{{ route('envoyer.email.admin') }}">
                                @csrf
                                @method('POST')
                                <div class="relative mb-6" data-te-input-wrapper-init>
                                    <input type="text" name="nom" required
                                        class="peer block min-h-[auto] w-full rounded border-1 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-blue-700 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:peer-focus:text-blue-700 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                                        id="exampleInput90" placeholder="Name" />
                                    <label
                                        class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-blue-700 peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-blue-700"
                                        for="exampleInput90">Nom complet
                                    </label>
                                </div>
                                <div class="relative mb-6" data-te-input-wrapper-init>
                                    <input type="email" name="email" required
                                        class="peer block min-h-[auto] w-full rounded border-1 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-blue-700 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:peer-focus:text-blue-700 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                                        id="exampleInput91" placeholder="Email address" />
                                    <label
                                        class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-blue-700 peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-blue-700"
                                        for="exampleInput91">Adresse email
                                    </label>
                                </div>
                                <div class="relative mb-6" data-te-input-wrapper-init>
                                    <textarea name="message" maxlength="1000" required
                                        class="peer block min-h-[auto] w-full rounded border-1 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                                        id="exampleFormControlTextarea1" rows="3" placeholder="Your message"></textarea>
                                    <label for="exampleFormControlTextarea1"
                                        class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-blue-700 peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-blue-700">Message</label>
                                </div>
                                <button type="submit" data-te-ripple-init data-te-ripple-color="light"
                                    class="mb-6 inline-block w-full rounded bg-blue-700 px-6 pt-2.5 pb-2 text-xs font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">
                                    Envoyer
                                </button>
                            </form>
                        </div>
                        <div class="w-full shrink-0 grow-0 basis-auto lg:w-7/12 text-wrap">
                            <div class="flex flex-wrap text-wrap">
                                <div
                                    class="w-full mb-12 text-wrap shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
                                    <div class="flex items-start">
                                        <div class="shrink-0">
                                            <div class="inline-block p-4 text-blue-700 bg-blue-200 rounded-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    class="w-6 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M14.25 9.75v-4.5m0 4.5h4.5m-4.5 0l6-6m-3 18c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 014.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 00-.38 1.21 12.035 12.035 0 007.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 011.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 01-2.25 2.25h-2.25z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-6 grow">
                                            <p class="mb-2 font-bold dark:text-white">
                                                Technicien
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                technicien@exemple.com
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                +221 77 000 00 00
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="w-full mb-12 shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
                                    <div class="flex items-start">
                                        <div class="shrink-0">
                                            <div class="inline-block p-4 text-blue-700 bg-blue-200 rounded-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                    fill="currentColor" class="bi bi-mortarboard-fill"
                                                    viewBox="0 0 16 16">
                                                    <path
                                                        d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917z" />
                                                    <path
                                                        d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-6 grow">
                                            <p class="mb-2 font-bold dark:text-white">
                                                Rectorat
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                rectorat@uadb.edu.sn
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                +221 33 973 30 93
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:mb-12 xl:w-6/12">
                                    <div class="flex align-start">
                                        <div class="shrink-0">
                                            <div class="inline-block p-4 text-blue-700 bg-blue-200 rounded-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                    fill="currentColor" class="bi bi-book-half" viewBox="0 0 26 26">
                                                    <path
                                                        d="M8.5 2.687c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-6 grow">
                                            <p class="mb-2 font-bold dark:text-white">Scolarité</p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                scolarite@uadb.edu.sn
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                +221 33 973 34 32
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="w-full mb-12 shrink-0 grow-0 basis-auto md:mb-0 md:w-6/12 md:px-3 lg:mb-12 lg:w-full lg:px-6 xl:w-6/12">
                                    <div class="flex align-start">
                                        <div class="shrink-0">
                                            <div class="inline-block p-4 text-blue-700 bg-blue-200 rounded-md">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                    fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-6 grow">
                                            <p class="mb-2 font-bold dark:text-white">Secrétariat Général</p>
                                            <p class="text-neutral-500 dark:text-neutral-200 text-wrap">
                                                secretariatgeneral@uadb.edu.sn
                                            </p>
                                            <p class="text-neutral-500 dark:text-neutral-200">
                                                +221 33 973 30 84
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('user.etudiant.footer')

    </div>

    <script src="../path/to/flowbite/dist/flowbite.min.js"></script>
    <script>
        function scrollToSection() {
            // Récupérer l'élément cible
            var section = document.getElementById('sectionCible');

            // Utiliser scrollIntoView() pour faire défiler la page jusqu'à l'élément cible
            section.scrollIntoView({
                behavior: 'smooth'
            }); // Utilisation d'un défilement fluide
        }

        function scrollToSection1() {
            // Récupérer l'élément cible
            var section = document.getElementById('sectionCible1');

            // Utiliser scrollIntoView() pour faire défiler la page jusqu'à l'élément cible
            section.scrollIntoView({
                behavior: 'smooth'
            }); // Utilisation d'un défilement fluide
        }

        function scrollToSection2() {
            // Récupérer l'élément cible
            var section = document.getElementById('sectionCible2');

            // Utiliser scrollIntoView() pour faire défiler la page jusqu'à l'élément cible
            section.scrollIntoView({
                behavior: 'smooth'
            }); // Utilisation d'un défilement fluide
        }
    </script>
</body>

</html>
