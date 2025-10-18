<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Perfil</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f7fa; }
.container { max-width:600px; margin:50px auto; padding:20px; background:white; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
input[type="text"], input[type="email"], input[type="password"], input[type="file"] { width:100%; padding:8px; margin-bottom:12px; border-radius:5px; border:1px solid #ccc; }
.btn { padding:10px; border:none; border-radius:8px; cursor:pointer; margin:5px; }
.btn-primary { background:#007bff; color:white; }
.btn-danger { background:#dc3545; color:white; }
.alert { padding:10px; margin-bottom:15px; border-radius:5px; text-align:center; }
.alert-success { background:#d4edda; color:#155724; }
.alert-error { background:#f8d7da; color:#721c24; }
.lang-btn { background:#273c75; color:white; border:none; border-radius:6px; padding:6px 12px; cursor:pointer; margin:3px; }
</style>
</head>
<body>
<div class="container">

<div>
<button class="lang-btn" onclick="cambiarIdioma('es')">Español</button>
<button class="lang-btn" onclick="cambiarIdioma('en')">English</button>
</div>

<h2 id="titulo">Editar Perfil</h2>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php elseif(session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<form action="<?= base_url('profile/update') ?>" method="post">
    <?= csrf_field() ?>
    <label id="lblNombre">Nombre:</label>
    <input type="text" name="name" value="<?= esc($usuario['name']) ?>" required>

    <label id="lblCorreo">Correo:</label>
    <input type="email" name="Email" value="<?= esc($usuario['Email']) ?>" required>

    <label>Contraseña actual:</label>
    <input type="password" name="password_confirm" required>

    <label>Nueva contraseña (opcional):</label>
    <input type="password" name="password">

    <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar cambios</button>
</form>

<form action="<?= base_url('profile/change-image') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Cambiar imagen de perfil:</label>
    <input type="file" name="imagen" accept="image/*" required>
    <button type="submit" class="btn btn-primary">Subir imagen</button>
</form>

<form action="<?= base_url('profile/delete-image') ?>" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar la imagen?');">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-danger">Eliminar imagen</button>
</form>

<form action="<?= base_url('profile') ?>" method="get">
    <button class="btn btn-primary">Volver al perfil</button>
</form>

</div>

<script>
const textos = {
    es: { titulo:"Editar Perfil", lblNombre:"Nombre:", lblCorreo:"Correo:", btnGuardar:"Guardar cambios" },
    en: { titulo:"Edit Profile", lblNombre:"Name:", lblCorreo:"Email:", btnGuardar:"Save Changes" }
};
function cambiarIdioma(lang) {
    document.getElementById("titulo").innerText = textos[lang].titulo;
    document.getElementById("lblNombre").innerText = textos[lang].lblNombre;
    document.getElementById("lblCorreo").innerText = textos[lang].lblCorreo;
    document.getElementById("btnGuardar").innerText = textos[lang].btnGuardar;
}
</script>
</body>
</html>
