<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios Conectados</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; }
.container { max-width:700px; margin:50px auto; padding:20px; background:white; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
table { width:100%; border-collapse:collapse; }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
</style>
</head>
<body>
<div class="container">
<h2>Usuarios Conectados</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Correo</th>
        <th>Rol</th>
    </tr>
    <?php foreach($usuarios as $user): ?>
    <tr>
        <td><?= esc($user['id']) ?></td>
        <td><?= esc($user['usuario']) ?></td>
        <td><?= esc($user['email']) ?></td>
        <td><?= esc($user['role']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
