<?php
require_once "php/proteger.php";
require_once "php/conexion.php";
// Obtener los productos del carrito del usuario
$sql = "SELECT
            CARRITO.id,
            PRODUCTOS.nombre,
            PRODUCTOS.precio,
            CARRITO.cantidad,
            CARRITO.monto_total,
            PRODUCTOS.stock
        FROM CARRITO
        INNER JOIN PRODUCTOS
        ON CARRITO.producto_id = PRODUCTOS.id
        WHERE CARRITO.usuario_id = :usuario_id";
$consulta = $conexion->prepare($sql);
$consulta->execute([
    ":usuario_id" => $_SESSION["usuario_id"]
]);
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
// Calcular el total de la compra
$total = 0;
foreach ($productos as $producto) {
    $total += $producto["monto_total"];
}
?>
