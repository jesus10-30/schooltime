<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ver Tareas</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; }
.container { max-width:700px; margin:50px auto; padding:20px; background:white; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
table { width:100%; border-collapse:collapse; }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
</style>
</head>
<body>
<div class="container">
<h2>Tareas</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Tarea</th>
        <th>Asignada a</th>
        <th>Fecha</th>
    </tr>
    <?php foreach($tareas as $tarea): ?>
    <tr>
        <td><?= esc($tarea['id'] ?? '') ?></td>
        <td><?= esc($tarea['titulo'] ?? '') ?></td>
        <td><?= esc($tarea['usuario'] ?? '') ?></td>
        <td><?= esc($tarea['fecha'] ?? '') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
