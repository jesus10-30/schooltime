<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro Exitoso</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { background:#f7ff70; font-family:Arial,sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; }
.card { background:white; padding:40px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.2); text-align:center; }
a { margin-top:20px; display:inline-block; text-decoration:none; color:#007bff; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="card">
<h1>¡Registro exitoso!</h1>
<p>Bienvenido, <?= esc($name) ?> ✅</p>
<a href="<?= site_url('login') ?>">Iniciar sesión</a>
</div>

</body>
</html>
