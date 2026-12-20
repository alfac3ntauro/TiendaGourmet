<?php
require_once "php/proteger.php";
require_once "php/conexion.php";
// Consultar los productos disponibles
$sql = "SELECT * FROM PRODUCTOS WHERE stock > 0 ORDER BY nombre";
$consulta = $conexion->query($sql);
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

