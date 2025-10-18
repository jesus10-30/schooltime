<h2>Confirmar Contraseña</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" action="<?= base_url('profile/editar') ?>">
    <label>Contraseña:</label>
    <input type="password" name="password" required>
    <button type="submit">Confirmar</button>
</form>
