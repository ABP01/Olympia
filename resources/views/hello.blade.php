<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olympia</title>
</head>
<body>
    <h1>
        Ma première page Laravel
    </h1>
    <p>
        Aujourd'hui nous sommes le {{ Carbon\Carbon::now()->format('d/m/Y') }}
    </p>
        Je m'appelle {{ $name }}
</body>
</html>
