<?php
    include 'php/componentes.php';
    include 'php/session.php';
?>
<!DOCTYPE html>
<html lang="es" data-mdb-theme="light">
    <head>
        <?php headContent("Administracion de Peliculas"); ?>
    </head>
    <body class="layout-blue">
        <header class="top-bar">
            <div class="top-bar__brand">
                <img src="static/img/utc_logo.webp" alt="UTC logo">
                <div>
                    <small>Panel de peliculas</small>
                    <h1>Administracion</h1>
                </div>
            </div>

            <div class="top-bar__actions">
                <span class="status-pill">
                    <i class="fa-solid fa-circle-user me-2"></i>
                    Sesion activa
                </span>
                <a href="php/logout.php" class="btn btn-outline-light">
                    Cerrar sesion
                    <i class="fa-solid fa-right-from-bracket ms-2"></i>
                </a>
            </div>
        </header>
    </body>
</html>
