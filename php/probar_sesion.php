<?php
require_once "proteger.php";
echo "Sesión iniciada correctamente.<br>";
echo "Bienvenido, " . htmlspecialchars($_SESSION["usuario_nombre"]);
echo "<br><br>";
echo '<a href="cerrar_sesion.php">Cerrar sesión</a>';
?>
