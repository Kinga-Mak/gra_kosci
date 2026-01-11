<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gracze</title>
    <link rel="stylesheet" href="bootstrap.css">
    <style>
        input[type="number"]{width: 60px;}
        th, td {
            text-align: center;
        }
    </style>
</head>
<body class="p-4">
     <div class="container">
        <h2>Gra w kości – {{ count($players) }} graczy</h2>

        <form method="POST" action="#">
            @csrf

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th></th>
                        @for ($r = 1; $r <= 3; $r++)
                            @foreach ($players as $index => $player)
                                <th>Runda {{ $r }}<br>{{ $player }}</th>
                            @endforeach
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @php
                        $fields = ['1', '2', '3', '4', '5', '6', 'Suma1', '1 para', '2 pary', 'SM', 'SD', 'Trójka', 'Full', 'Kareta', 'Generał', 'Szansa', 'Suma2'];
                    @endphp

                    @foreach ($fields as $field)
                        <tr>
                            <th>{{ $field }}</th>
                            @for ($r = 1; $r <= 3; $r++)
                                @foreach ($players as $index => $player)
                                    @php
                                        $readonly = ($field === 'Suma') ? 'readonly' : '';
                                        $fieldId = "r{$r}_p{$index}_{$field}";
                                    @endphp
                                    <td>
                                        <input 
                                            type="text" 
                                            name="data[{{ $r }}][{{ $index }}][{{ $field }}]" 
                                            id="{{ $fieldId }}"
                                            class="form-control text-center field-input"
                                            data-round="{{ $r }}"
                                            data-player="{{ $index }}"
                                            data-field="{{ $field }}"
                                            {{ $readonly }}
                                        >
                                    </td>
                                @endforeach
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-success">Zapisz</button>
        </form>
    </div>

    <script>
        document.querySelectorAll('.field-input').forEach(input => {
            input.addEventListener('input', handleInput);
        });

        function handleInput() {
            const roundCount = 3;
            const playerCount = {{ count($players) }};

            for (let r = 1; r <= roundCount; r++) {
                for (let p = 0; p < playerCount; p++) {
                    calcFirstSum(r, p);
                    calcTotalSum(r, p);
                }
            }
        }

        function getInputValue(id) {
            const input = document.getElementById(id);
            if (!input) return null;
            const val = input.value.trim();
            if (val === 'x' || val === '') return 0;
            return parseInt(val) || 0;
        }

        function calcFirstSum(round, player) {
            let sum = 0;
            let count = 0;
            for (let i = 1; i <= 6; i++) {
                const id = `r${round}_p${player}_${i}`;
                const val = document.getElementById(id).value.trim();
                if (val !== '') count++;
                sum += getInputValue(id);
            }

            if (count === 6) {
                const sumaId = `r${round}_p${player}_Suma1`;
                if (sum === 0) {
                    document.getElementById(sumaId).value = 0;
                } else if (sum > 1) {
                    document.getElementById(sumaId).value = 50 + sum;
                } else {
                    document.getElementById(sumaId).value = sum - 50;
                }
            }
        }

        function calcTotalSum(round, player) {
            const fieldNames = ['1', '2', '3', '4', '5', '6', 'Suma1', '1 para', '2 pary', 'SM', 'SD', 'Trójka', 'Full', 'Kareta', 'Generał', 'Szansa'];
            let sum = 0;
            let filled = 0;

            for (let field of fieldNames) {
                const id = `r${round}_p${player}_${field}`;
                const input = document.getElementById(id);
                if (!input) continue;

                const val = input.value.trim();
                if (val !== '') filled++;

                sum += getInputValue(id);
            }

            // Jeśli wszystkie inne pola poza ostatnią "Suma" są wypełnione – wyświetl wynik
            if (filled === fieldNames.length) {
                const totalId = `r${round}_p${player}_Suma2`;
                const totalInput = document.getElementById(totalId);
                if (totalInput) {
                    totalInput.value = sum;
                }
            }
        }
    </script>

</body>
</html>