@extends('user.chefDepartement.base')

@section('content')
    <div class=" sm:ml-64">
        <div class="p-2 mt-6 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-5">

                <div class="container px-3 mt-8">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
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
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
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
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M8 20V7m0 13-4-4m4 4 4-4m4-12v13m0-13 4 4m-4-4-4 4" />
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
                                            class="w-12 h-12 text-red-700 rounded-lg dark:text-white group-hover:bg-gray-300"
                                            p-1 aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M5.024 3.783A1 1 0 0 1 6 3h12a1 1 0 0 1 .976.783L20.802 12h-4.244a1.99 1.99 0 0 0-1.824 1.205 2.978 2.978 0 0 1-5.468 0A1.991 1.991 0 0 0 7.442 12H3.198l1.826-8.217ZM3 14v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5h-4.43a4.978 4.978 0 0 1-9.14 0H3Zm5-7a1 1 0 0 1 1-1h6a1 1 0 1 1 0 2H9a1 1 0 0 1-1-1Zm0 2a1 1 0 0 0 0 2h8a1 1 0 1 0 0-2H8Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section des Emprunts -->
                    <div class="mb-4 row">
                        <div class="p-2 m-3 bg-white shadow-xl rounded-xl col-md-6">
                            <h3 class="pl-2 bg-gray-300 rounded-xl">Évolution des Emprunts</h3>
                            <canvas id="empruntsChart"></canvas>
                        </div>

                        <div class="p-2 m-3 bg-white shadow-xl rounded-xl col-md-5 ">
                            <h3 class="pl-2 bg-gray-300 rounded-xl">Répartition des Matériels par Catégorie</h3>
                            <canvas id="categoriesChart"></canvas>
                        </div>

                        <!-- Section des Matériels -->
                        <div class="p-2 m-3 bg-white col-md-5 rounded-xl">
                            <h3 class="pl-2 bg-gray-300 rounded-xl">Évolution des Matériels</h3>
                            <canvas id="materielsChart"></canvas>
                        </div>

                        <div class="p-2 m-3 bg-white col-md-6 rounded-xl">
                            <h3 class="pl-2 bg-gray-300 rounded-xl">État des Emprunts</h3>
                            <canvas id="etatEmpruntsChart"></canvas>
                        </div>
                    </div>

                    <!-- Section des Utilisateurs -->
                    {{-- <div class="mb-4 row">
                        <div class="col-md-12">
                            <h3>Liste des Utilisateurs</h3>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Profil</th>
                                        <th>Date de Création</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($utilisateurs as $utilisateur)
                                        <tr>
                                            <td>{{ $utilisateur->id }}</td>
                                            <td>{{ $utilisateur->nom }}</td>
                                            <td>{{ $utilisateur->email }}</td>
                                            <td>{{ $utilisateur->profil }}</td>
                                            <td>{{ $utilisateur->created_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> --}}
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
@endsection
