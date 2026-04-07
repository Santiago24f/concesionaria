<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Concesionaria Premium</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #1e3c72, #2a5298);
            margin: 0;
            padding: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        form input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #16325c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #1e3c72;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f2f2f2;
        }

        img {
            width: 100px;
            border-radius: 8px;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: gray;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>🚗 Concesionaria Premium</h1>

    <!-- FORMULARIO -->
    <div class="card">
        <h2>Registrar Auto</h2>

        <form action="{{ route('autos.store') }}" method="POST">
            @csrf

            <input type="text" name="marca" placeholder="Marca (Ej: Toyota)" required>
            <input type="text" name="modelo" placeholder="Modelo (Ej: Corolla)" required>
            <input type="number" name="anio" placeholder="Año" required>
            <input type="number" name="precio" placeholder="Precio" required>
            <input type="text" name="imagen" placeholder="URL de imagen (opcional)">

            <button type="submit">Guardar Auto</button>
        </form>
    </div>

    <!-- TABLA -->
    <div class="card">
        <h2>Autos Registrados</h2>

        @if(isset($autos) && count($autos) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($autos as $auto)
                    <tr>
                        <td>{{ $auto->marca }}</td>
                        <td>{{ $auto->modelo }}</td>
                        <td>{{ $auto->anio }}</td>
                        <td>$ {{ number_format($auto->precio, 0, ',', '.') }}</td>
                        <td>
                            @if($auto->imagen)
                                <img src="{{ $auto->imagen }}">
                            @else
                                Sin imagen
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                🚫 No hay autos registrados
            </div>
        @endif

    </div>

</div>

</body>
</html>