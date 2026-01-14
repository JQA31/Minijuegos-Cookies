<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../MINIJUEGOS/CSS/styles.css">
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <p id="mensaje"><?php echo $datos ?? '' ?></p>

        <form id="loginForm" class="login-form" action="index.php?controller=Inicio&action=comprobarUsuario" method="POST">
            <div class="form-group">
                <label>Correo electrónico</label>
                <input name="email" type="email" id="email" placeholder="Correo electrónico" required>
            </div>  
            
            <div class="form-group">
                <label>Contraseña</label>
                <input name="password" type="password" id="password" placeholder="Contraseña" required>
            </div>
            
            <button type="submit" class="login-btn">Entrar</button>
        </form>
    </div>

</body>
</html>