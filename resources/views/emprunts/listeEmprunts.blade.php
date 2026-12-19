@extends('base')

@section('content')
    <div class="w-full px-4 py-4 m-0 overflow-auto bg-gray-300 rounded-xl">
        {{-- CODE DE LA BARRE DE RECHERCHE --}}
        <form class="mx-auto mb-5 max-w" method="POST" action="{{ route('rechercher.emprunt.Admin') }}">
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
                <input type="search" id="searchInput" name="idEmprunt"
                    class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Rechercher ici un emprunt avec son ID" required />
                <button type="submit"
                    class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Recherche</button>
            </div>
        </form>
        <div class="top-0">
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
        </div>
        {{-- POUR LES EMPRUNTS EN ATTENTE DE VALIDATION  --}}
        <div
            class="p-2 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">

                <h1 class="text-xl font-extrabold text-gray-900 dark:text-white">EMPRUNTS<small
                        class="font-semibold text-gray-500 ms-2 dark:text-gray-400">( en attente de validation
                        )</small>
                </h1>

            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-auto shadow sm:rounded-lg">
                            <table
                                class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'enAttente')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-blue-700 me-2"></div>
                                                        En attente
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    <tr>
                                        <td>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- POUR LES EMPRUNTS EN ATTENTE DE PRISE  --}}
        <div
            class="p-2 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">

                <h1 class="text-xl font-extrabold text-gray-900 dark:text-white">EMPRUNTS<small
                        class="font-semibold text-gray-500 ms-2 dark:text-gray-400">( en attente de prise
                        )</small>
                </h1>

            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-auto shadow sm:rounded-lg">
                            <table
                                class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'enAttentePrise')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-yellow-300 me-2"></div>
                                                        En attente de prise
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    <tr>
                                        <td>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- POUR LES ETATS DES EMPRUNTS EN COURS --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Emprunt(s) en cours</h3>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts en
                        cours.</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-auto shadow sm:rounded-lg">
                            <table
                                class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'enCours')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                <td>
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-pink-500 me-2"></div>
                                                        En cours
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Footer -->
            <div class="flex items-center justify-between pt-3 sm:pt-6">
                <div>

                </div>
            </div>
        </div>


        {{-- POUR LES ETATS DES EMPRUNTS EN HORS DELAIS --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Emprunt(s) hors délais</h3>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts hors
                        délais.</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td>
                                            J-Retard
                                        </td>
                                        <td>
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'horsDelais')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');

                                                    // Calculer les jours de retard pour chaque emprunt
                                                    $dateRetour = \Carbon\Carbon::parse($emprunt->dateRetour);
                                                    $now = \Carbon\Carbon::now();

                                                    // Calculer la différence en jours et convertir en entier
                                                    $joursRetard = $now->greaterThan($dateRetour)
                                                        ? intval($dateRetour->diffInDays($now))
                                                        : 0;
                                                @endphp
                                                <td>
                                                    <strong class="font-extrabold text-red-700 ">{{ $joursRetard }}
                                                        jour(s)</strong>
                                                </td>
                                                <td>
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-red-700 me-2"></div>
                                                        Hors délai
                                                    </div>

                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Footer -->
            <div class="flex items-center justify-between pt-3 sm:pt-6">
                <div>

                </div>
            </div>
        </div>

        {{-- POUR LES ETATS DES EMPRUNTS RETOURNER --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Emprunt(s) retournés</h3>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts
                        retournés.</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'rendu')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-green-700 me-2"></div>
                                                        Rendu
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Footer -->
            <div class="flex items-center justify-between pt-3 sm:pt-6">
                <div>

                </div>
            </div>
        </div>

        {{-- POUR LES ETATS DES EMPRUNTS NON Pris --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Emprunt(s) non pris</h3>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts
                        non pris.</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'nonPris')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-gray-700 me-2"></div>
                                                        Non pris
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Footer -->
            <div class="flex items-center justify-between pt-3 sm:pt-6">
                <div>

                </div>
            </div>
        </div>


        {{-- POUR LES ETATS DES EMPRUNTS NON valider --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center justify-between lg:flex">
                <div class="mb-4 lg:mb-0">
                    <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">Emprunts non validés</h3>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts
                        non validés.</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID Emprunt
                                        </th>
                                        <td scope="col" class="px-6 py-3">
                                            date emprunt
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            date retour
                                        </td>
                                        <td scope="col" class="px-6 py-3">
                                            état
                                        </td>
                                        <td>
                                            Action
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emprunts as $emprunt)
                                        @if ($emprunt->etatEmprunt == 'nonValider')
                                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}">
                                                        {{ $emprunt->idEmprunt }}</a>
                                                </th>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $emprunt->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-purple-700 me-2"></div>
                                                        Non validé
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $emprunt->idEmprunt }}"><svg
                                                            class="inline w-6 h-6 text-blue-700 group-hover:text-green-500 dark:text-white"
                                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path fill-rule="evenodd"
                                                                d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                                clip-rule="evenodd" />
                                                        </svg></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Footer -->
            <div class="flex items-center justify-between pt-3 sm:pt-6">
                <div>

                </div>
            </div>
        </div>

        {{ $emprunts->links() }}
    </div>
@endsection
