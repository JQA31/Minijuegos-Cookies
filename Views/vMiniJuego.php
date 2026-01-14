<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniJuego</title>
    <link rel="stylesheet" href="CSS/juegos.css">
</head>
<body class="games-page mini-game-page">
    <main class="container">
        <?php
            if (!empty($datos) && is_array($datos)) {
                echo '
                <article class="mini-card">
                    <h1 class="mini-title">' . $datos['nombre'] . '</h1>
                    <p class="mini-genre">Género: ' . $datos['genero'] . '</p>
                    <p class="mini-id">ID: ' . $datos['id'] . '</p>

                    <div class="controls">
                        <a class="play-btn" href="#">Jugar</a>
                        <a class="back-link" href="index.php?controller=Juego&action=mostrarJuegos">Volver a la lista</a>
                    </div>
                </article>';
            } else if (isset($_GET['id'])) {
                echo '
                <article class="mini-card">
                    <h1 class="mini-title">¡MiniJuego no encontrado!</h1>
                    <div class="controls">
                        <a class="back-link" href="index.php?controller=Juego&action=mostrarJuegos">Volver a la lista</a>
                    </div>
                </article>';
            } else {
                echo '<p class="no-games">MiniJuego no disponible.</p>';
            }
        ?>
    </main>
</body>
</html>