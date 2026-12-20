
<?php

session_start();

// Eliminar los datos de la sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Regresar a la página principal
header("Location: ../index.html");
exit;

?>
