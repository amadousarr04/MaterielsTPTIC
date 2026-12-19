<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Tableau de Bord Administrateur</h1>

        <!-- Section des Emprunts -->
        <div class="mb-4 row">
            <div class="col-md-6">
                <h3>Évolution des Emprunts</h3>
                <canvas id="empruntsChart"></canvas>
            </div>
            <div class="col-md-6">
                <h3>État des Emprunts</h3>
                <canvas id="etatEmpruntsChart"></canvas>
            </div>
        </div>

        <!-- Section des Matériels -->
        <div class="mb-4 row">
            <div class="col-md-6">
                <h3>Évolution des Matériels</h3>
                <canvas id="materielsChart"></canvas>
            </div>
            <div class="col-md-6">
                <h3>Répartition des Matériels par Catégorie</h3>
                <canvas id="categoriesChart"></canvas>
            </div>
        </div>

        <!-- Section des Utilisateurs -->
        <div class="mb-4 row">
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
</body>

</html>
