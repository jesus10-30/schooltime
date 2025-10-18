<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla de Bienvenida - SCHOOLTIME</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2em;
            background-color: #f9f9f9;
        }
        nav a, nav button {
            margin-right: 15px;
            text-decoration: none;
            background: none;
            border: none;
            color: blue;
            font-weight: bold;
            cursor: pointer;
        }
        nav {
            margin-bottom: 2em;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="<?= base_url('/') ?>">🏠 Home</a>
            <button onclick="cambiarIdioma('es')">Español</button>
            <button onclick="cambiarIdioma('en')">English</button>
            <a href="<?= base_url('registro') ?>">📝 Registro</a>
            <a href="<?= base_url('login') ?>">🔐 Iniciar sesión</a>
        </nav>
    </header>

    <main>
        <h1 id="bienvenida">¡Bienvenido a SCHOOLTIME!</h1>
        <p id="descripcion">
          Bienvenido a Nuestra Pagina Web 
        </p>
    </main>

    <script>
        function cambiarIdioma(idioma) {
            if (idioma === 'en') {
                document.getElementById('bienvenida').innerText = 'Welcome to SCHOOLTIME!';
                document.getElementById('descripcion').innerText = 'This screen serves as the system entry point. Here you can navigate, select language, and log in.';
            } else {
                document.getElementById('bienvenida').innerText = '¡Bienvenido a SCHOOLTIME!';
                document.getElementById('descripcion').innerText = 'Esta pantalla funciona como punto de entrada al sistema. Aquí podés navegar, seleccionar idioma y autenticarte.';
            }
        }
    </script>

</body>
</html>
