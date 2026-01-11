<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ilość graczy</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body class="p-5">
    <h2>Podaj liczbę graczy</h2>
    <form method="POST" action="/set-count">
        @csrf
        <div class="mb-3">
            <input type="number" name="count" min="2" max="6" class="form-control" required placeholder="np. 2">
        </div>
        <button type="submit" class="btn btn-primary">Dalej</button>
    </form>
</body>
</html>