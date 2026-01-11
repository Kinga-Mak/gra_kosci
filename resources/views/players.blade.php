<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Imiona graczy</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body class="p-5">
    <h2>Podaj imiona graczy ({{ $count }})</h2>
    <form method="POST" action="/players">
        @csrf
        @for ($i = 1; $i <= $count; $i++)
            <div class="mb-3">
                <label for="player{{ $i }}">Gracz {{ $i }}</label>
                <input type="text" name="player{{ $i }}" class="form-control" required>
            </div>
        @endfor
        <button type="submit" class="btn btn-success">Rozpocznij grę</button>
    </form>
</body>
</html>