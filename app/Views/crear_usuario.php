<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Usuario</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; }
.container { max-width:500px; margin:50px auto; padding:20px; background:white; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
input, select, button { width:100%; margin:10px 0; padding:10px; border-radius:6px; border:1px solid #ccc; }
button { background:#28a745; color:white; border:none; cursor:pointer; }
</style>
</head>
<body>
<div class="container">
<h2>Crear Nuevo Usuario</h2>
<form action="<?= base_url('profile/crear-usuario') ?>" method="post">
    <label>Nombre de usuario:</label>
    <input type="text" name="usuario" required>

    <label>Correo:</label>
    <input type="email" name="email" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <label>Rol:</label>
    <select name="role" required>
        <option value="user">Usuario</option>
        <option value="admin">Administrador</option>
    </select>

    <button type="submit">Crear Usuario</button>
</form>
</div>
</body>
</html>
