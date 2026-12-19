<!DOCTYPE html>
<html>

<head>
    <title>Liste des Matériels</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Liste des Matériels</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Quantité</th>
                <th>Date d'enregistrement</th>
                <th>ID Catégorie</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materiels as $materiel)
                <tr>
                    <td>{{ $materiel->id }}</td>
                    <td>{{ $materiel->nom }}</td>
                    <td>{{ $materiel->quantite }}</td>
                    <td>{{ $materiel->dateEnregistrement }}</td>
                    <td>{{ $materiel->idCat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
