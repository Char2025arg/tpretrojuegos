<?php


$secciones_validas = [

    "home" => [
        "titulo" => "Bienvenidos"
    ],

    "nosotros" => [
        "titulo" => "Nosotros"
    ],

    "producto" =>  [
        "titulo" => "Detalle Comic"
    ],

    "contacto" => [
        "titulo" => "contacto"
    ],

    "creditos" => [
        "titulo" => "Creditos"
    ],

    "juegos" => [
        "titulo" => "Accion"
    ],

    "particular" => [
        "titulo" => "Accion"
    ],

    "consolas" => [
        "titulo" => "consolas"
    ],

];



$seccion = isset($_GET['sec']) ? $_GET['sec'] : "home";


if (!array_key_exists($seccion, $secciones_validas)) {
    $vista = "404";
    $titulo = "404 - Página no encontrada";
} else {
    $vista = $seccion;
    $titulo = $secciones_validas[$seccion]['titulo'];
}








?>

<!doctype html>
<html lang="es">

<head>
    <meta char+set="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RetroJuegos - <?= $titulo  ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg " style="background-color:#0D5EA6;" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Retro Games</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="index.php?sec=home">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=nosotros">Nosotros</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=consolas">Consolas</a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link text-white" href="index.php?sec=contacto">Contactenos</a>
                        </li>
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Categorias
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=accion">Accion</a></li>
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=aventura">Aventura</a></li>
                                <li><a class="dropdown-item" href="index.php?sec=juegos&ser=pelea">Pelea</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  text-white" href="index.php?sec=creditos">Creditos</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php
        require ("views/$vista.php")  ? "views/$vista.php" : "views/404.php";
        ?>
    </main>

    <footer class="bg-primary">
        <p class="text-light text-center p-4">Todos los derechos reservados - 2025 - </p>
    </footer>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>