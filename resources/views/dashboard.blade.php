@extends('base')

@section('content')

    <div class="p-3 m-0 overflow-auto shadow-xl bg-gradient-to-br from-gray-200 to-black rounded-xl">

        {{-- POUR LE Statistiques des Emprunts --}}
        {{-- NOUVEAU CODE POUR LES STATISTIQUES DU DASHBOARD --}}

        <!-- LE SCRIPT SE TROUVE EN BAS DE LA PAGE -->
        <!-- Section des Emprunts -->
        {{-- <div class="mb-4 row">
            <div class="p-2 m-3 bg-white shadow-xl rounded-xl col-md-6">
                <h3>Évolution des Emprunts</h3>
                <canvas id="empruntsChart"></canvas>
            </div>

            <div class="p-2 m-3 bg-white shadow-xl rounded-xl col-md-5 ">
                <h3>Répartition des Matériels par Catégorie</h3>
                <canvas id="categoriesChart"></canvas>
            </div>

            <!-- Section des Matériels -->
            <div class="p-2 m-3 bg-white col-md-5 rounded-xl">
                <h3>Évolution des Matériels</h3>
                <canvas id="materielsChart"></canvas>
            </div>

            <div class="p-2 m-3 bg-white col-md-6 rounded-xl">
                <h3>État des Emprunts</h3>
                <canvas id="etatEmpruntsChart"></canvas>
            </div>
        </div> --}}

        {{-- NOUVEAU CODE POUR LES STATISTIQUES DU DASHBOARD --}}

        <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-3">
            <div class="p-2 bg-white rounded-md shadow-xl">
                <div class="card-content">
                    <div class="flex items-center justify-between">
                        <div class="widget-label">
                            <h3 class="text-3xl font-extrabold text-gray-600 uppercase">
                                Utilisateurs
                            </h3>
                            <h1 class="text-3xl font-extrabold text-blue-700 ">
                                {{ $utilisateurs->count() }}
                            </h1>
                        </div>
                        <span class="text-green-500 icon widget-icon">
                            <svg class="w-12 h-12 text-blue-700 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
            <div class="p-2 bg-white rounded-md shadow-xl">
                <div class="card-content">
                    <div class="flex items-center justify-between">
                        <div class="widget-label">
                            <h3 class="text-3xl font-extrabold text-gray-600 uppercase">
                                EMPRUNTS
                            </h3>
                            <h1 class="text-3xl font-extrabold text-yellow-700 ">
                                {{ $emprunts->count() }}
                            </h1>
                        </div>
                        <span class="text-blue-500 icon widget-icon">
                            <svg class="w-12 h-12 text-yellow-700 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 20V7m0 13-4-4m4 4 4-4m4-12v13m0-13 4 4m-4-4-4 4" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-2 bg-white rounded-md shadow-xl">
                <div class="card-content">
                    <div class="flex items-center justify-between">
                        <div class="widget-label">
                            <h3 class="text-3xl font-extrabold text-gray-600 uppercase">
                                MATéRIELS
                            </h3>
                            <h1 class="text-3xl font-extrabold text-red-700 ">
                                {{ $materiels->count() }}
                            </h1>
                        </div>
                        <span class="text-red-500 icon widget-icon"><svg
                                class="w-12 h-12 text-red-700 rounded-lg dark:text-white group-hover:bg-gray-300" p-1
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M5.024 3.783A1 1 0 0 1 6 3h12a1 1 0 0 1 .976.783L20.802 12h-4.244a1.99 1.99 0 0 0-1.824 1.205 2.978 2.978 0 0 1-5.468 0A1.991 1.991 0 0 0 7.442 12H3.198l1.826-8.217ZM3 14v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5h-4.43a4.978 4.978 0 0 1-9.14 0H3Zm5-7a1 1 0 0 1 1-1h6a1 1 0 1 1 0 2H9a1 1 0 0 1-1-1Zm0 2a1 1 0 0 0 0 2h8a1 1 0 1 0 0-2H8Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid gap-2 overflow-x-auto xl:grid-cols-2 2xl:grid-cols-3">
            <!-- Main widget -->
            <div
                class="p-2 mb-4 overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <h3 class="pl-2 bg-gray-300 rounded-xl">Évolution des Emprunts</h3>
                <canvas id="empruntsChart"></canvas>
            </div>
            <div
                class="p-2 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <h3 class="pl-2 bg-gray-300 rounded-xl">Répartition des Matériels par Catégorie</h3>
                <canvas id="categoriesChart"></canvas>
            </div>
            <div
                class="p-2 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <h3 class="pl-2 bg-gray-300 rounded-xl">Évolution des Matériels</h3>
                <canvas id="materielsChart"></canvas>
            </div>
            <div
                class="p-2 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <h3 class="pl-2 bg-gray-300 rounded-xl">État des Emprunts</h3>
                <canvas id="etatEmpruntsChart"></canvas>
            </div>

            <div
                class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <div class="items-center justify-between mb-4 ">
                    <h1 class="pl-2 bg-gray-300 rounded-xl">CATEGORIES
                    </h1>

                </div>
                <!-- Card Footer -->
                <div
                    class="flex items-center justify-between pt-3 mt-4 border-t border-gray-200 sm:pt-6 dark:border-gray-700">


                    <div class="relative overflow-x-auto">
                        <table
                            class="w-full overflow-x-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        #
                                    </th>
                                    <td scope="col" class="px-6 py-3">
                                        Nom Catégorie
                                    </td>
                                    <td scope="col" class="px-6 py-3">
                                        date enregistrement
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $categorie)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $loop->index + 1 }}
                                        </th>
                                        <td class="px-6 py-4">
                                            {{ $categorie->nomCat }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ \Carbon\Carbon::parse($categorie->created_at)->format('H:i d/m/Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>
                                        <a href="{{ route('listeCategories.materiels') }}"
                                            class="m-6 text-sm hover:text-blue-700">
                                            Voir plus ...
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- POUR LES DOMAINES  --}}
            <div
                class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <div class="items-center justify-between mb-4">

                    <h1 class="pl-2 bg-gray-300 rounded-xl">DOMAINES
                    </h1>

                </div>
                <!-- Card Footer -->
                <div
                    class="flex items-center justify-between pt-3 mt-4 border-t border-gray-200 sm:pt-6 dark:border-gray-700">


                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        #
                                    </th>
                                    <td scope="col" class="px-6 py-3">
                                        Nom domaine
                                    </td>
                                    <td scope="col" class="px-6 py-3">
                                        date création
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($domaines as $domaine)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $loop->index + 1 }}
                                        </th>
                                        <td class="px-6 py-4">
                                            {{ $domaine->nomDomaine }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ \Carbon\Carbon::parse($domaine->created_at)->format('H:i d/m/Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>
                                        <a href="{{ route('listeDomaines.materiels') }}"
                                            class="m-6 text-sm hover:text-blue-700">
                                            Voir plus ...
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            {{-- POUR LES EMPRUNTS EN ATTENTE DE VALIDATION  --}}
            <div
                class="p-2 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <div class="items-center justify-between mb-4 ">

                    <h1 class="pl-2 bg-gray-300 rounded-xl">EMPRUNTS<small
                            class="font-semibold text-gray-500 ms-2 dark:text-gray-400">( en attente de validation
                            )</small><strong
                            class="px-3 text-white bg-black rounded-xl">{{ $empruntsEnAttenteValidation }}</strong>
                    </h1>

                </div>
                <!-- Card Footer -->
                <div
                    class="flex items-center justify-between pt-3 mt-4 border-t border-gray-200 sm:pt-6 dark:border-gray-700">


                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        ID Emprunt
                                    </th>
                                    <td scope="col" class="px-6 py-3">
                                        D ate emprunt
                                    </td>
                                    <td scope="col" class="px-6 py-3">
                                        Date retour
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($empruntsEnAttentes))
                                    @foreach ($empruntsEnAttentes as $empruntsEnAttente)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                            <th scope="row"
                                                class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                <a class="hover:text-blue-700"
                                                    href="{{ route('details.emprunt') }}?id={{ $empruntsEnAttente->idEmprunt }}">{{ $empruntsEnAttente->idEmprunt }}</a>
                                            </th>
                                            <td class="px-6 py-4">
                                                {{ \Carbon\Carbon::parse($empruntsEnAttente->datePrise)->format('H:i d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ \Carbon\Carbon::parse($empruntsEnAttente->dateRetour)->format('H:i d/m/Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                <tr>
                                    <td>
                                        <a href="{{ route('liste.emprunt') }}" class="m-6 text-sm hover:text-blue-700">
                                            Voir plus ...
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>


            {{-- POUR LES SOURCE DE FINANCEMENTS  --}}
            <div
                class="p-2 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm 2xl:col-span-2 dark:border-gray-700 sm:p-2 dark:bg-gray-800">
                <div class="items-center justify-between mb-4 ">

                    <h1 class="pl-2 bg-gray-300 rounded-xl">SOURCES DE FINANCEMENT
                    </h1>

                </div>
                <!-- Card Footer -->
                <div
                    class="flex items-center justify-between pt-3 mt-4 border-t border-gray-200 sm:pt-6 dark:border-gray-700">


                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        #
                                    </th>
                                    <td scope="col" class="px-6 py-3">
                                        Nom Source
                                    </td>
                                    <td scope="col" class="px-6 py-3">
                                        date d'enregistrement
                                    </td>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($sourcefinancement as $sourcefinancement1)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $loop->index + 1 }}
                                        </th>
                                        <td class="px-6 py-4">
                                            {{ $sourcefinancement1->libelle }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ \Carbon\Carbon::parse($sourcefinancement1->created_at)->format('H:i d/m/Y') }}
                                        </td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td>
                                        <a href="{{ route('liste.sourceFinancement') }}"
                                            class="m-6 text-sm hover:text-blue-700">
                                            Voir plus ...
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>



        </div>


        {{-- POUR LES ETATS DES EMPRUNTS VALIDE --}}
        <div
            class="p-4 mt-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 sm:p-6 dark:bg-gray-800">
            <!-- Card header -->
            <div class="items-center lg:">
                <div class="mb-4 lg:mb-0">
                    <h3 class="pl-2 bg-gray-300 rounded-xl">Emprunt(s) en retard <small
                            class="px-3 text-lg font-bold text-white bg-black rounded-xl">
                            {{ $empruntsHorsDelai }}</small>
                    </h3>

                    <br>
                    <span class="text-base font-normal text-gray-500 dark:text-gray-400">Voici la liste des emprunts
                        qui ne
                        sont pas encore retourné</span>
                </div>
            </div>
            <!-- Table -->
            <div class="flex flex-col mt-6">
                <div class="overflow-x-auto rounded-lg">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col"
                                            class="p-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-white">
                                            id emprunt
                                        </th>
                                        <th scope="col"
                                            class="p-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-white">
                                            Date de prise
                                        </th>
                                        <th scope="col"
                                            class="p-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-white">
                                            date de retour
                                        </th>
                                        <th scope="col"
                                            class="p-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-white">
                                            emprunteur
                                        </th>
                                        <th scope="col"
                                            class="p-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-white">
                                            Status
                                        </th>
                                        <th>
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800">
                                    @foreach ($empruntsAutres as $empruntsAutre)
                                        @if ($empruntsAutre->etatEmprunt == 'horsDelais')
                                            <tr>
                                                <th scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <a class="hover:text-blue-700"
                                                        href="{{ route('details.emprunt') }}?id={{ $empruntsAutre->idEmprunt }}">{{ $empruntsAutre->idEmprunt }}</a>
                                                </th>
                                                <td
                                                    class="p-4 text-sm font-semibold text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ \Carbon\Carbon::parse($empruntsAutre->datePrise)->format('H:i d/m/Y') }}
                                                </td>
                                                <td
                                                    class="p-4 text-sm font-semibold text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ \Carbon\Carbon::parse($empruntsAutre->dateRetour)->format('H:i d/m/Y') }}
                                                </td>
                                                @php
                                                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                                                    $nomUtilisateur = \App\Models\User::where(
                                                        'id',
                                                        $empruntsAutre->idUtilisateur,
                                                    )->value('name');
                                                @endphp
                                                <td
                                                    class="p-4 text-sm font-normal text-gray-500 whitespace-nowrap dark:text-gray-400">
                                                    {{ $nomUtilisateur }}
                                                </td>
                                                <td class="p-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="h-2.5 w-2.5 rounded-full bg-red-700 me-2"></div>
                                                        Hors délai
                                                    </div>
                                                </td>
                                                <td>
                                                    <a class="hover:text-blue-700 group"
                                                        href="{{ route('details.emprunt') }}?id={{ $empruntsAutre->idEmprunt }}"><svg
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
                    <a href="{{ route('liste.emprunt') }}" class="m-6 text-sm hover:text-blue-700">
                        Voir plus ...
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Data for Emprunts Chart
        const labelsEmprunts = @json($labelsEmprunts);
        const dataEmprunts = @json($dataEmprunts);

        // Emprunts Chart
        const ctxEmprunts = document.getElementById('empruntsChart').getContext('2d');
        new Chart(ctxEmprunts, {
            type: 'line',
            data: {
                labels: labelsEmprunts,
                datasets: [{
                    label: 'Nombre d\'emprunts',
                    data: dataEmprunts,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Mois'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Nombre d\'emprunts'
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        // Data for Etat Emprunts Chart
        const dataEtatEmprunts = {
            labels: ['Rendus', 'En Attente de Validation', 'Hors Délai', 'En Cours'],
            datasets: [{
                label: 'Nombre d\'emprunts',
                data: [{{ $empruntsRendus }}, {{ $empruntsEnAttenteValidation }}, {{ $empruntsHorsDelai }},
                    {{ $empruntsEnCours }}
                ],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        };

        // Etat Emprunts Chart
        const ctxEtatEmprunts = document.getElementById('etatEmpruntsChart').getContext('2d');
        new Chart(ctxEtatEmprunts, {
            type: 'doughnut',
            data: dataEtatEmprunts,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });

        // Data for Materiels Chart
        const labelsMateriels = @json($labelsMateriels);
        const dataMateriels = @json($dataMateriels);

        // Materiels Chart
        const ctxMateriels = document.getElementById('materielsChart').getContext('2d');
        new Chart(ctxMateriels, {
            type: 'line',
            data: {
                labels: labelsMateriels,
                datasets: [{
                    label: 'Nombre de matériels',
                    data: dataMateriels,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    fill: true,
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Mois'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Nombre de matériels'
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        // Data for Categories Chart
        const labelsCategories = @json($labelsCategories);
        const dataCategories = @json($dataCategories);

        // Categories Chart
        const ctxCategories = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctxCategories, {
            type: 'bar',
            data: {
                labels: labelsCategories,
                datasets: [{
                    label: 'Nombre de matériels',
                    data: dataCategories,
                    backgroundColor: 'rgba(153, 102, 255, 0.2)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Catégorie'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Nombre de matériels'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@endsection
