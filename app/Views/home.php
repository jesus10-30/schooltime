<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Pantalla de Bienvenida - SCHOOLTIME</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <style>
    body { background-color: #f7ff70; font-family: Arial, sans-serif; }
    .navbar { background-color: #273c75; }
    .navbar a, .navbar span { color: white !important; margin-right: 15px; }
    .card { border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand text-white fw-bold" href="/">Home</a>
    <div class="ms-auto d-flex align-items-center">
      <button class="btn btn-outline-light btn-sm me-2" onclick="cambiarIdioma('es')">Español</button>
      <button class="btn btn-outline-light btn-sm me-3" onclick="cambiarIdioma('en')">English</button>

      <?php if (session()->get('isLoggedIn')): ?>
        <span class="fw-bold" id="saludoUsuario">Hola, <?= esc(session()->get('userName')) ?></span>
        <a href="/profile" class="btn btn-light btn-sm ms-3" id="btnPerfil">Perfil</a>
        <a href="/logout" class="btn btn-danger btn-sm ms-2" id="btnSalir">Salir</a>
      <?php else: ?>
        <a href="/registro" class="btn btn-outline-light btn-sm" id="btnRegistro">Registro</a>
        <a href="/login" class="btn btn-success btn-sm ms-2" id="btnLogin">Iniciar sesión</a>
      <?php endif; ?>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="card p-4 text-center">
      <?php if (session()->get('isLoggedIn')): ?>
        <h3 id="tituloBienvenido">Bienvenido al sistema <strong>Schooltime</strong></h3>
        <p id="descripcionLogueado">Aquí puedes acceder a las funciones de tu cuenta, editar tu perfil o administrar usuarios.</p>
        <div class="mt-4">
          <a href="/users" class="btn btn-primary" id="btnUsuarios">👥 Ver Usuarios</a>
          <a href="/profile" class="btn btn-secondary" id="btnMiPerfil">👤 Mi Perfil</a>
        </div>
      <?php else: ?>
        <h1 id="bienvenida">¡Bienvenido a SCHOOLTIME!</h1>
        <p id="descripcion">Esta pantalla funciona como punto de entrada al sistema. Aquí podés navegar, seleccionar idioma y autenticarte.</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    const textos = {
      es: {
        bienvenida: '¡Bienvenido a SCHOOLTIME!',
        descripcion: 'Esta pantalla funciona como punto de entrada al sistema. Aquí podés navegar, seleccionar idioma y autenticarte.',
        tituloBienvenido: 'Bienvenido al sistema <strong>Schooltime</strong>',
        descripcionLogueado: 'Aquí puedes acceder a las funciones de tu cuenta, editar tu perfil o administrar usuarios.',
        btnUsuarios: '👥 Ver Usuarios',
        btnMiPerfil: '👤 Mi Perfil',
        saludoUsuario: 'Hola, ',
        btnPerfil: 'Perfil',
        btnSalir: 'Salir',
        btnRegistro: 'Registro',
        btnLogin: 'Iniciar sesión'
      },
      en: {
        bienvenida: 'Welcome to SCHOOLTIME!',
        descripcion: 'This screen serves as the system entry point. Here you can navigate, select language, and log in.',
        tituloBienvenido: 'Welcome to the <strong>Schooltime</strong> system',
        descripcionLogueado: 'Here you can access your account, edit your profile, or manage users.',
        btnUsuarios: '👥 View Users',
        btnMiPerfil: '👤 My Profile',
        saludoUsuario: 'Hello, ',
        btnPerfil: 'Profile',
        btnSalir: 'Logout',
        btnRegistro: 'Register',
        btnLogin: 'Log In'
      }
    };

    function cambiarIdioma(lang) {
      const isLoggedIn = <?= session()->get('isLoggedIn') ? 'true' : 'false' ?>;

      if (isLoggedIn) {
        document.getElementById('tituloBienvenido').innerHTML = textos[lang].tituloBienvenido;
        document.getElementById('descripcionLogueado').innerText = textos[lang].descripcionLogueado;
        document.getElementById('btnUsuarios').innerText = textos[lang].btnUsuarios;
        document.getElementById('btnMiPerfil').innerText = textos[lang].btnMiPerfil;
        document.getElementById('btnPerfil').innerText = textos[lang].btnPerfil;
        document.getElementById('btnSalir').innerText = textos[lang].btnSalir;
        const userName = "<?= esc(session()->get('userName')) ?>";
        document.getElementById('saludoUsuario').innerText = textos[lang].saludoUsuario + userName;
      } else {
        document.getElementById('bienvenida').innerText = textos[lang].bienvenida;
        document.getElementById('descripcion').innerText = textos[lang].descripcion;
        document.getElementById('btnRegistro').innerText = textos[lang].btnRegistro;
        document.getElementById('btnLogin').innerText = textos[lang].btnLogin;
      }
    }
  </script>
</body>
</html>
