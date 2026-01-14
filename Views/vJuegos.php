<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Juegos</title>
    <link rel="stylesheet" href="CSS/juegos.css">
</head>
<body class="games-page">
    <main class="container">
        <h1 class="page-title">Lista de Juegos</h1>

        <?php
            $juegos = [];
            $recientes = [];
            if (!empty($datos)) {
                if (isset($datos['juegos'])) {
                    $juegos = $datos['juegos'];
                    $recientes = $datos['recientes'] ?? [];
                } else if (is_array($datos)) {
                    $first = reset($datos);
                    if (is_array($first) && isset($first['id'])) {
                        $juegos = $datos;
                    }
                }
            }

            if (!empty($juegos)) {
                echo '<ul class="games-grid games-list">';

                foreach ($juegos as $juego) {
                    $link = 'index.php?controller=Juego&action=ver&id=' . urlencode($juego['id']);
                    echo '<li class="game-item">
                            <a href="' . $link . '"> 
                                <article class="game-card">
                                    <h2 class="game-title">' . $juego['nombre'] . '</h2>
                                    <p class="game-genre">' . $juego['genero'] . '</p>
                                </article>
                            </a>
                        </li>';
                }

                echo '</ul>';
            } else {
                echo '<p class="no-games">No hay juegos disponibles.</p>';
            }

            if (!empty($recientes)) {
                echo '<aside class="recently-played"><h3>Últimos jugados</h3><ul>';
                foreach ($recientes as $juego) {
                    $link = 'index.php?controller=Juego&action=ver&id=' . $juego['id'];
                    echo '<li><a href="'.$link.'">'.$juego['nombre'].'</a></li>';
                }
                echo '</ul></aside>';
            }
        ?>
    </main>
</body>
</html>