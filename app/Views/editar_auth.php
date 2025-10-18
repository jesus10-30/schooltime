<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Confirmar Contraseña</title>
<style>
body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
.container { background: white; padding: 30px 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; max-width: 90%; text-align: center; }
.profile-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid #007bff; }
input[type="password"] { width: 100%; padding: 12px; margin: 12px 0; border-radius: 8px; border: 1px solid #ccc; font-size: 15px; }
button { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #007bff; color: white; font-size: 16px; cursor: pointer; margin-bottom: 10px; }
button:hover { background: #0056b3; }
.msg { color: red; font-size: 14px; margin-bottom: 10px; }
.btn-danger { background:#dc3545; }
.btn-danger:hover { background:#a71d2a; }
</style>
</head>
<body>
<div class="container">
<h2>Confirmar Contraseña</h2>

<?php if(session()->getFlashdata('error')): ?>
    <p class="msg"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<img src="<?= base_url('uploads/profile_images/' . ($usuario['imagen'] ?? 'default.png')) ?>" alt="Imagen de perfil" class="profile-img">

<form method="post" action="<?= base_url('profile/editar-auth') ?>">
    <?= csrf_field() ?>
    <input type="password" name="password" placeholder="Ingresa tu contraseña" required>
    <button type="submit">Confirmar</button>
</form>

<a href="<?= base_url('profile') ?>"><button class="btn btn-danger">Cancelar</button></a>
</div>
</body>
</html>
