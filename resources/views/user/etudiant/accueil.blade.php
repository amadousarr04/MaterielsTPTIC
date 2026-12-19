@extends('user.etudiant.base')

@section('content')
    <!-- Container for demo purpose -->
    <div class="container mx-auto mt-4 md:px-6">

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
        @if (session('erreur'))
            <div id="toast-danger"
                class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                    </svg>
                    <span class="sr-only">Error icon</span>
                </div>
                <div class="text-sm font-normal ms-3">{{ session('erreur') }}</div>
                <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-danger" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        @endif
        {{-- CODE DE LA BARRE DE RECHERCHE --}}
        <form class="mx-auto mb-0 max-w" method="POST" action="{{ route('rechercher.materiels.utilisateur') }}">
            @csrf
            @method('POST')
            <label for="default-search"
                class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Recherche</label>
            <div class="relative">
                <div class="absolute inset-y-0 flex items-center pointer-events-none start-0 ps-3">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="searchInput" name="nomMateriel"
                    class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Rechercher ici un matériel" required />
                <button type="submit"
                    class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Rechercer</button>
            </div>
        </form>
        {{-- CODE DE LA BARRE DE RECHERCHE --}}

        {{-- CODE CAROUSEL --}}
        <div class="p-0 m-0">
            <div id="default-carousel" class="relative w-full rounded-xl" data-carousel="slide">
                <!-- Carousel wrapper -->
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96 rounded-xl">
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


        {{-- ------------------------------------------------------------------------------- --}}


        <main class="relative overflow-hidden dark:bg-gray-800">
            <div class="relative z-20 flex items-center overflow-hidden dark:bg-gray-800">
                <div class="container relative flex px-6 py-6 mx-auto">
                    <div class="relative z-20 flex flex-col ">
                        <span class="w-20 h-2 mb-12 bg-gray-800 dark:bg-white">
                        </span>
                        <h1
                            class="flex flex-col text-6xl font-black leading-none text-gray-800 uppercase font-bebas-neue sm:text-8xl dark:text-white">
                            EMPRUNT
                            <span class="text-5xl text-blue-700 sm:text-7xl">
                                en ligne
                            </span>
                        </h1>
                        <p
                            class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-4xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Notre application facilite la gestion des matériels de travaux pratiques. Simplifiez vos
                            emprunts de
                            matériels de travaux
                            pratiques avec une interface intuitive et efficace.
                        </p>
                        <!-- Button Section -->
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="{{ route('listeEmpruntsEtudiant') }}"
                                    class="flex items-center justify-center w-full px-8 py-0 text-base font-medium text-white bg-gray-800 border border-transparent rounded-md hover:bg-gray-600 md:py-1 md:text-lg md:px-10">
                                    Mes emprunts
                                </a>
                            </div>
                            {{-- <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="{{ route('tousMateriels') }}"
                                    class="flex items-center justify-center w-full px-8 py-3 text-base font-medium text-gray-800 bg-white border border-transparent rounded-md hover:text-white hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                                    Tous les matériels
                                </a>
                            </div> --}}
                        </div>
                        <!-- End of Button Section -->
                    </div>
                    <div class="relative sm:block sm:w-1/2 lg:w-4/5 rounded-xl">
                        <img src="assets/images/others/mat1.png" class="float-right w-96 h-96" />
                    </div>
                </div>
            </div>
        </main>
        {{-- ------------------------------------------------------------------------------- --}}




        <div class="max-w-screen-xl p-5 mx-auto sm:p-10 md:p-16">

            <div class="flex justify-between mb-5 text-sm border-b">
                <div class="flex items-center pb-2 pr-2 text-blue-600 uppercase border-b-2 border-blue-600">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M20 10H4v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8ZM9 13v-1h6v1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1Z"
                            clip-rule="evenodd" />
                        <path d="M2 6a2 2 0 0 1 2-2h16a2 2 0 1 1 0 4H4a2 2 0 0 1-2-2Z" />
                    </svg>
                    <strong class="inline-block text-xl">&emsp; Voici quelques matériels</strong>
                </div>
                <a class="inline-block hover:text-blue-700 group" href="{{ route('tousMateriels') }}">Voir tous<svg
                        class="inline w-6 h-6 text-gray-800 group-hover:text-blue-700 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-4">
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
            {{ $materiels->links() }}
        </div>





        {{-- ------------------------------------------------------------------------------- --}}
        {{--

        <section class="px-4 mx-auto mt-12 sm:mt-6 lg:mt-8 max-w-7xl sm:px-6 lg:px-8">

            <div
                class="flex flex-col gap-3 px-4 mx-auto my-10 max-w-7xl sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28 lg:flex-justify lg:flex lg:flex-row">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl font-extrabold tracking-tight text-gray-800 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Emprunter des matériels de Travaux Pratiques</span>
                        <span class="block text-blue-600 xl:inline">en ligne</span>
                    </h1>
                    <p
                        class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Anim aute id magna aliqua ad ad non deserunt sunt. Qui irure qui lorem cupidatat commodo. Elit sunt
                        amet
                        fugiat veniam occaecat fugiat aliqua.
                    </p>
                    <!-- Button Section -->
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('listeEmpruntsEtudiant') }}"
                                class="flex items-center justify-center w-full px-8 py-3 text-base font-medium text-white bg-gray-800 border border-transparent rounded-md hover:bg-gray-600 md:py-4 md:text-lg md:px-10">
                                Mes emprunts
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="{{ route('tousMateriels') }}"
                                class="flex items-center justify-center w-full px-8 py-3 text-base font-medium text-gray-800 bg-blue-100 border border-transparent rounded-md hover:bg-blue-200 md:py-4 md:text-lg md:px-10">
                                Tous les matériels
                            </a>
                        </div>
                    </div>
                    <!-- End of Button Section -->
                </div>

                <!--   Image Section     -->
                <div class="my-4 lg:inset-y-0 lg:right-0 lg:w-1/2">
                    <img class="object-cover w-full h-72 sm:h-72 md:h-96 lg:w-full lg:h-full"
                        src="assets/images/others/IMG4.jpg" alt="">
                </div>
                <!--   End of Image Section     -->
            </div>

        </section> --}}


        <!-- Container for demo purpose -->
        {{-- <div class="container mx-auto my-4 text-blue-700 bg-white border-2 shadow-xl md:px-6 rounded-xl">
            <!-- Section: Design Block -->
            <section class="p-4 text-center lg:text-left">
                <div class="">
                    <div class="grid items-center lg:grid-cols-2 lg:gap-x-12">
                        <div class="mb-12 lg:mb-0">
                            <h2 class="my-12 text-6xl font-bold leading-tight tracking-tight">
                                Emprunt de matériels de TP<br />
                                <span class="text-gray-700 dark:text-gray-400">en ligne</span>
                            </h2>
                            <a class="mb-2 inline-block rounded bg-blue-700 px-12 pt-4 pb-3.5 text-sm font-medium uppercase leading-normal text-white shadow-blue-400 transition duration-150 ease-in-out hover:bg-blue-600 hover:shadow-blue-400 md:mr-2 md:mb-0"
                                data-te-ripple-init data-te-ripple-color="light"
                                href="{{ route('listeEmpruntsEtudiant') }}" role="button">mes
                                emptrunts</a>
                            <a class="inline-block border-2 rounded shadow-xl bg-white px-12 pt-4 pb-3.5 text-sm font-medium uppercase leading-normal text-success transition duration-150 ease-in-out hover:bg-neutral-500 hover:bg-opacity-10 hover:text-success-600 focus:text-success-600 focus:outline-none focus:ring-0 active:text-success-700 dark:hover:bg-neutral-700 dark:hover:bg-opacity-40"
                                data-te-ripple-init data-te-ripple-color="light" href="{{ route('tousMateriels') }}"
                                role="button">Tous
                                les
                                matériels</a>
                        </div>

                        <div class="mb-12 lg:mb-0">
                            <img src="assets/images/others/IMG2.jpg"
                                class="float-right border-2 shadow-xl rounded-xl dark:shadow-black/20" alt="" />
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section: Design Block -->
        </div> --}}
        <!-- Container for demo purpose -->


        {{-- <div class="grid grid-cols-1 grid-rows-1 gap-8 p-5 mb-8 md:grid-cols-4">

            {{-- CODE CARD DU MATERIEL --}}
        {{-- @foreach ($materiels as $materiel)
                <div
                    class="bg-white border border-2 border-blue-500 rounded-lg shadow hover:scale-95 dark:bg-gray-800 dark:border-gray-700">
                    <div class="">
                        <div class="grid justify-center">
                            <img class="h-48 p-8 rounded-t-lg" src="{{ $materiel->photo }}" alt="product image" />
                        </div>
                        <hr>
                        <p class="text-center uppercase text-bold">{{ Str::limit($materiel->nom, 20) }}</p>
                        <form action="{{ route('details.materiel') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idMat" value="{{ $materiel->id }}">

                            <button
                                class="mb-6 hover:bg-blue-500 inline-block w-full rounded bg-blue-700 px-6 pt-2.5 pb-2 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">Emprunter</button>
                        </form>

                    </div>

                </div>
            @endforeach --}}

        {{-- CODE CARD DU MATERIEL --}}

        {{-- </div> --}}
        {{-- <div class="grid justify-center mt-0 mb-5 text-center">
            {{ $materiels->links() }}
        </div> --}}


        <!-- Container for demo purpose -->
        <div class="container mx-auto my-0 text-yellow-800 bg-white border-2 shadow-xl md:px-6 rounded-xl">
            <!-- Section: Design Block -->
            <section class="mb-4 text-center lg:text-left">
                <div class="px-6 py-12 md:px-12">
                    <div class="grid items-center lg:grid-cols-2 lg:gap-x-12">


                        <div class="mb-12 lg:mb-0">
                            <img src="assets/images/others/suggestion.jpg"
                                class="w-full border-2 shadow-xl rounded-xl dark:shadow-black/20" alt="" />
                        </div>
                        <div class="mb-12 lg:mb-0">
                            <h2 class="my-12 text-6xl font-bold leading-tight tracking-tight">
                                Vous pouvez à tout moment
                                <br />
                                <span class="text-gray-700 dark:text-gray-400">nous suggérer d'autres matériels</span>
                            </h2>



                            {{-- CODE POUR LA SUGGESRTION DE MATERIELS --}}
                            <form class="mx-auto mb-0 max-w" method="POST" action="{{ route('suggestion.materiel') }}">
                                @csrf
                                @method('POST')
                                <label for="as"
                                    class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Suggestion</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 flex items-center pointer-events-none start-0 ps-3">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="blue" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 9a3 3 0 0 1 3-3m-2 15h4m0-3c0-4.1 4-4.9 4-9A6 6 0 1 0 6 9c0 4 4 5 4 9h4Z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="as" name="suggestion"
                                        class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                        placeholder="Suggérer ici un matériel" required />
                                    <button type="submit"
                                        class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Suggérer</button>
                                </div>
                            </form>
                            {{-- CODE DE LA BARRE DE RECHERCHE --}}



                        </div>
                    </div>
                </div>
            </section>
            <!-- Section: Design Block -->
        </div>
        <!-- Container for demo purpose -->



        {{-- <div class="flow-root my-10 sm:mt-20">
            <div
                class="p-2 -m-2 rounded-xl bg-gray-900/5 ring-1 ring-inset ring-gray-900/10 lg:-m-4 lg:rounded-2xl lg:p-4">
                <!-- Photo by '@tvick' on Unsplash -->
                <img src="assets/images/others/baniere.jpg" width="2432" height="1442"
                    class="rounded-md shadow-2xl ring-1 ring-gray-900/10">
            </div>
        </div> --}}



        {{-- <div class="grid grid-cols-1 grid-rows-1 gap-8 p-5 mb-8 md:grid-cols-4"> --}}

        {{-- CODE CARD DU MATERIEL --}}
        {{-- @foreach ($materiels2 as $materiel)
                <div
                    class="bg-white border border-2 border-blue-500 rounded-lg shadow hover:scale-95 dark:bg-gray-800 dark:border-gray-700">
                    <div class="">
                        <div class="grid justify-center">
                            <img class="h-48 p-8 rounded-t-lg" src="{{ $materiel->photo }}" alt="product image" />
                        </div>
                        <hr>
                        <p class="text-center uppercase text-bold">{{ Str::limit($materiel->nom, 20) }}</p>
                        <form action="{{ route('details.materiel') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idMat" value="{{ $materiel->id }}">
                            <button
                                class="mb-6 hover:bg-blue-500 inline-block w-full rounded bg-blue-700 px-6 pt-2.5 pb-2 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">Emprunter</button>

                        </form>

                    </div>

                </div>
            @endforeach --}}

        {{-- CODE CARD DU MATERIEL --}}
        {{--
        </div>
        <div class="grid justify-center mt-0 mb-5 text-center">
            {{ $materiels->links() }}
        </div> --}}





        <div class="max-w-screen-xl p-5 mx-auto sm:p-10 md:p-16">

            <div class="flex justify-between mb-5 text-sm border-b">
                <div class="flex items-center pb-2 pr-2 text-blue-600 uppercase border-b-2 border-blue-600">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M20 10H4v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8ZM9 13v-1h6v1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1Z"
                            clip-rule="evenodd" />
                        <path d="M2 6a2 2 0 0 1 2-2h16a2 2 0 1 1 0 4H4a2 2 0 0 1-2-2Z" />
                    </svg>
                    <strong class="inline-block text-xl">&emsp; Voici quelques matériels</strong>
                </div>
                <a class="inline-block hover:text-blue-700 group" href="{{ route('tousMateriels') }}">Voir tous<svg
                        class="inline w-6 h-6 text-gray-800 group-hover:text-blue-700 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-4">
                @foreach ($materiels2 as $materiel)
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
                                    class="absolute top-0 right-0 px-4 py-2 mt-3 mr-3 font-bold font-extrabold text-blue-700 transition duration-500 ease-in-out bg-gray-200 rounded-md hover:bg-blue-700 hover:text-white">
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
                        </div>
                    </div>
                @endforeach
            </div><br>
            {{ $materiels->links() }}
        </div>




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


    </div>
    </div>
@endsection
