<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Concesionaria</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        form {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }

        button {
            background: blue;
            color: white;
            padding: 10px;
            border: none;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        img {
            width: 100px;
        }
    </style>
</head>
<body>

<h1>🚗 Concesionaria</h1>

<!-- FORMULARIO (POST) -->
<form action="{{ route('autos.store') }}" method="POST">
    @csrf

    <input type="text" name="marca" placeholder="Marca" required>
    <input type="text" name="modelo" placeholder="Modelo" required>
    <input type="number" name="anio" placeholder="Año" required>
    <input type="number" name="precio" placeholder="Precio" required>
    <input type="text" name="imagen" placeholder="URL de imagen">

    <button type="submit">Guardar Auto</button>
</form>

<!-- TABLA (GET) -->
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
            <td>{{ $auto->precio }}</td>
            <td>
                @if($auto->imagen)
                    <img src="{{ $auto->imagen }}">
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>