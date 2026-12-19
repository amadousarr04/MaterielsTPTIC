<!DOCTYPE html>
<html>

<head>
    <title>Rapport des Matériels Défaillants</title>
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
        <img src="{{ public_path('images/logo.png') }}" alt="logo" style="width: 100px;">
        <h1>Université Alioune Diop de Bambey</h1>
        <h2>Rapport des Matériels Défaillants</h2>
        <p>Date: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Domaine</th>
                <th>Catégorie</th>
                <th>Source Financement</th>
                <th>Date d'Enregistrement</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materielsDefaillants as $materiel)
                @php
                    $categorie = \App\Models\Categories::where('id', $materiel->materiel->idCat)->value('nomCat');

                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                    $nomDomaine = \App\Models\Domaines::where('id', $materiel->idDom)->value('nomDomaine');

                    // Récupérer le nom de l'utilisateur associé à l'emprunt
                    $nomSource = \App\Models\SourceFinancement::where('id', $materiel->idSourceFinancement)->value(
                        'libelle',
                    );
                @endphp
                <tr>
                    <td>{{ $materiel->idExemplaire }}</td>
                    <td>{{ $materiel->materiel->nom }}</td>
                    <td>{{ $nomDomaine }}</td>
                    <td>{{ $categorie }}</td>
                    <td>{{ $nomSource }}</td>
                    <td>{{ \Carbon\Carbon::parse($materiel->dateEnregistrement)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
