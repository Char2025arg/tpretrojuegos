<?php
/*require_once "validaciones/validar_contactos";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"] ?? '');
    $apellido = trim($_POST["apellido"] ?? '');
    $correo = trim($_POST["correo"] ?? '');
    $telefono = trim($_POST["telefono"] ?? '');
    $msj = trim($_POST["msj"] ?? '');

    $errores = [];

    if (!validarNombre($nombre)) {
        $errores[] = "El nombre debe contener solo letras y espacios.";
    }

    if (!validarApellido($apellido)) {
        $errores[] = "El apellido debe contener solo letras y espacios.";
    }

    if (!validarCorreo($correo)) {
        $errores[] = "El correo no es válido.";
    }

    if (!validarTelefono($telefono)) {
        $errores[] = "El teléfono solo puede contener números, +, espacios o guiones.";
    }

    if (empty($errores)) {
        echo "<h3>Formulario enviado correctamente</h3>";
        // Aquí podrías guardar en BD, enviar mail, etc.
    } else {
        echo "<h3>Errores encontrados:</h3><ul>";
        foreach ($errores as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    }
}*/
?>
