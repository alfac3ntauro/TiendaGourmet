<?php
require_once "conexion.php";
// Comprobar que el formulario se envió mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}
// Recuperar los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$precio = $_POST["precio"] ?? "";
$stock = $_POST["stock"] ?? "";
// Validar los campos
if (
    $nombre === "" ||
    $descripcion === "" ||
    $categoria === "" ||
    $precio === "" ||
    $stock === ""
) {
    die("Todos los campos son obligatorios.");
}
// Validar categoría
$categoriasPermitidas = ["Vinos", "Quesos", "Chocolates"];
if (!in_array($categoria, $categoriasPermitidas, true)) {
    die("La categoría seleccionada no es válida.");
}
// Validar precio y cantidad
if (!is_numeric($precio) || $precio <= 0) {
    die("El precio debe ser mayor que cero.");
}
if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
    die("La cantidad disponible debe ser un número entero igual o mayor que cero.");
}
try {
    // Preparar la consulta SQL
    $sql = "INSERT INTO PRODUCTOS
            (nombre, descripcion, categoria, precio, stock)
            VALUES (:nombre, :descripcion, :categoria, :precio, :stock)";
    $consulta = $conexion->prepare($sql);
    // Guardar los datos
    $consulta->execute([
        ":nombre" => $nombre,
        ":descripcion" => $descripcion,
        ":categoria" => $categoria,
        ":precio" => $precio,
        ":stock" => $stock
    ]);
    echo "¡Producto registrado correctamente!";
} catch (PDOException $e) {
    error_log("Error al registrar producto: " . $e->getMessage());
    echo "No fue posible registrar el producto. Inténtalo nuevamente.";
}
?>
