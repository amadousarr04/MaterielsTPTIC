<!DOCTYPE html>
<html>

<head>
    <title>Exemplaires de Matériels</title>
</head>

<body>
    <h1>Liste des ID des Exemplaires de Matériels</h1>
    <ul>
        @foreach ($exemplairesIds as $id)
            <li>{{ $id }}</li>
        @endforeach
    </ul>
</body>

</html>
