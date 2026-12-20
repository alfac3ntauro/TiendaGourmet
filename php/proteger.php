
<?php

session_start();

// Comprobar si existe una sesión iniciada
if (!isset($_SESSION["usuario_id"])) {

    header("Location: ../login.html");
    exit;

}

?>
