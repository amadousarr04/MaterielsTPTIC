<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Matériels les Plus Empruntés</title>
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

<body class="bg-gray-100">
    <div class="container py-10 mx-auto">
        <div class="mb-8 text-center">
            {{-- <img src="assets/images/logo/logoUadb.png" alt="logo" class="w-24 mx-auto mb-4"> --}}
            <h1 class="text-3xl font-bold">Université Alioune Diop de Bambey</h1>
            <h2 class="text-3xl font-bold">Rapport des Matériels les Plus Empruntés</h2>
            <p class="text-gray-700">Date: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
        <table class="w-full border border-collapse border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Nom</th>
                    <th class="px-4 py-2">Total Emprunts</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr class="border-b border-gray-300">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $item['nom'] }}</td>
                        <td class="px-4 py-2">{{ $item['totalEmprunts'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>
