<?php
require_once "proteger.php";
require_once "conexion.php";
// Comprobar que los datos fueron enviados mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}
// Recuperar los datos
$producto_id = filter_input(INPUT_POST, "producto_id", FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, "cantidad", FILTER_VALIDATE_INT);
if (!$producto_id || !$cantidad || $cantidad < 1) {
    die("Los datos del producto no son válidos.");
}
try {
    $conexion->beginTransaction();
    // Buscar el producto y comprobar su stock
    $sql = "SELECT id, precio, stock
            FROM PRODUCTOS
            WHERE id = :id
            FOR UPDATE";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([":id" => $producto_id]);
    $producto = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$producto) {
        throw new Exception("El producto no existe.");
    }
    // Comprobar si el producto ya está en el carrito
    $sql = "SELECT id, cantidad
            FROM CARRITO
            WHERE usuario_id = :usuario_id
            AND producto_id = :producto_id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ":usuario_id" => $_SESSION["usuario_id"],
        ":producto_id" => $producto_id
    ]);
    $item = $consulta->fetch(PDO::FETCH_ASSOC);
    // Calcular la nueva cantidad
    $nuevaCantidad = $cantidad;
    if ($item) {
        $nuevaCantidad += (int) $item["cantidad"];
    }
    // Comprobar que no supere el inventario
    if ($nuevaCantidad > $producto["stock"]) {
        throw new Exception("No hay stock suficiente para esa cantidad.");
    }
    // Calcular el subtotal utilizando el precio de la base de datos
    $subtotal = $producto["precio"] * $nuevaCantidad;
    if ($item) {
        // Actualizar el producto existente
        $sql = "UPDATE CARRITO
                SET cantidad = :cantidad,
                    monto_total = :monto_total
                WHERE id = :id
                AND usuario_id = :usuario_id";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ":cantidad" => $nuevaCantidad,
            ":monto_total" => $subtotal,
            ":id" => $item["id"],
            ":usuario_id" => $_SESSION["usuario_id"]
        ]);
    } else {
        // Agregar un producto nuevo
        $sql = "INSERT INTO CARRITO
                (usuario_id, producto_id, cantidad, monto_total)
                VALUES (:usuario_id, :producto_id, :cantidad, :monto_total)";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ":usuario_id" => $_SESSION["usuario_id"],
            ":producto_id" => $producto_id,
            ":cantidad" => $nuevaCantidad,
            ":monto_total" => $subtotal
        ]);
    }
    $conexion->commit();
    header("Location: ../carrito.php");
    exit;
} catch (Exception $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    echo htmlspecialchars($e->getMessage());
    echo '<br><a href="../productos_catalogo.php">Volver al catálogo</a>';
} catch (PDOException $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    error_log("Error al agregar al carrito: " . $e->getMessage());
    echo "No fue posible agregar el producto.";
    echo '<br><a href="../productos_catalogo.php">Volver al catálogo</a>';
}
?>
