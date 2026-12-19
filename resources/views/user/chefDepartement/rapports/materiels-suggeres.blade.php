<!DOCTYPE html>
<html>

<head>
    <title>Rapport d'Inventaire des Matériels suggérés</title>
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
        <h1>Rapport d'Inventaire des Matériels suggérés</h1>
        <p>Date: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom du matériel</th>
                <th>Date d'Enregistrement</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materiels as $materiel)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $materiel->nomMateriel }}</td>
                    <td>{{ \Carbon\Carbon::parse($materiel->created_at)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
