<!DOCTYPE html>
<html>

<head>
    <title>Rapport d'Inventaire des Matériels</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid black;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="header">
        {{-- <img src="assets/images/logo/logoUadb.png" alt="logo"> --}}
        <h3>Université Alioune Diop de Bambey (UADB)</h3>
        <h1>Rapport d'Inventaire des Matériels</h1>
        <p>Date: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Date d'Enregistrement</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materiels as $materiel)
                @php
                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                    $categorie = \App\Models\Categories::where('id', $materiel->idCat)->value('nomCat');
                @endphp
                <tr>
                    <td>{{ $materiel->id }}</td>
                    <td>{{ $materiel->nom }}</td>
                    <td>{{ $materiel->quantite }}</td>
                    <td>{{ $categorie }}</td>
                    <td>{{ \Carbon\Carbon::parse($materiel->dateEnregistrement)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
