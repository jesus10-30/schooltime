<!-- app/Views/profile.php -->
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil de Usuario</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: white;
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 400px;
    max-width: 90%;
    text-align: center;
}
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #007bff;
}
.btn {
    padding: 10px;
    width: 100%;
    border-radius: 8px;
    border: none;
    margin: 5px 0;
    cursor: pointer;
    font-size: 15px;
}
.btn-primary { background: #007bff; color: white; }
.btn-danger { background: #dc3545; color: white; }
.msg { margin-bottom: 10px; font-size: 14px; }
.msg.success { color: green; }
.msg.error { color: red; }
</style>
</head>
<body>
<div class="container">

    <h2>Perfil de Usuario</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <p class="msg success"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php elseif(session()->getFlashdata('error')): ?>
        <p class="msg error"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <img src="<?= base_url('uploads/profile_images/' . ($usuario['imagen'] ?? 'default.png')) ?>" alt="Imagen de perfil" class="profile-img">

    <p><strong>Nombre:</strong> <?= esc($usuario['name'] ?? '') ?></p>
    <p><strong>Email:</strong> <?= esc($usuario['Email'] ?? '') ?></p>

    <a href="<?= base_url('profile/editar-perfil') ?>"><button class="btn btn-primary">Editar Perfil</button></a>

    <form action="<?= base_url('logout') ?>" method="get" style="margin-top:5px;">
        <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
    </form>

</div>
</body>
</html>
