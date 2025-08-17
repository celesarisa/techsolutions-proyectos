<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Gestión de Proyectos')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
        }
        h1 {
            color: #333;
        }
        a {
            text-decoration: none;
            color: #3366cc;
        }
        a:hover {
            text-decoration: underline;
        }
        .proyecto {
            border-bottom: 1px solid #ccc;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
        }
        .acciones {
            margin-top: 0.5rem;
        }
        .volver {
            margin-top: 2rem;
            display: inline-block;
        }
    </style>
</head>
<body>

    @yield('contenido')

</body>
</html>