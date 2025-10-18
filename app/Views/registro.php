<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - SCHOOLTIME</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { background: linear-gradient(135deg,#74ebd5,#ACB6E5); font-family: 'Segoe UI', Arial; }
.container { max-width:400px; margin:80px auto; padding:30px; background:white; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.2); }
h2 { text-align:center; margin-bottom:25px; }
input { width:100%; padding:12px; margin:10px 0; border-radius:8px; border:1px solid #ccc; }
button { width:100%; padding:12px; border:none; border-radius:8px; background:#007bff; color:white; font-size:16px; cursor:pointer; }
button:hover { background:#0056b3; }
.msg { color:red; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
<h2>Registro</h2>

<?php if(session()->getFlashdata('errors')): ?>
<div class="msg">
<?php foreach(session()->getFlashdata('errors') as $error): ?>
<p><?= esc($error) ?></p>
<?php endforeach; ?>
</div>
<?php endif; ?>

<form method="post" action="<?= base_url('registro/registrar') ?>">
<input type="text" name="name" placeholder="Nombre" required>
<input type="email" name="email" placeholder="Correo electrónico" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button type="submit">Registrarse</button>
</form>
<a href="<?= base_url('login') ?>" class="d-block text-center mt-3">Ya tengo cuenta</a>
</div>
</body>
</html>
