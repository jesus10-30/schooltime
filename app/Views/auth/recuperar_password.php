<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #E3F2FD, #BBDEFB);
            text-align: center;
            margin-top: 100px;
        }
        form {
            background: white;
            display: inline-block;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        input[type="email"] {
            padding: 10px;
            width: 250px;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 20px;
            background-color: #1E88E5;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1565C0;
        }
        a {
            color: #1E88E5;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h2>Recuperar Contraseña</h2>
    <p>Introduce tu correo electrónico para enviarte un enlace de recuperación.</p>

    <?php if(session()->getFlashdata('mensaje')): ?>
        <p style="color: green;"><?php echo session()->getFlashdata('mensaje'); ?></p>
    <?php endif; ?>

    <form action="<?= site_url('recuperar/enviar') ?>" method="post">
        <input type="email" name="email" placeholder="Tu correo electrónico" required><br>
        <button type="submit">Enviar enlace</button>
    </form>

    <p><a href="<?= base_url('/') ?>">Volver al inicio</a></p>

</body>
</html>
