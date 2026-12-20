<?php
require_once "conexion.php";
// Comprobar que el formulario se envió mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}
// Recuperar los datos del formulario
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
$direccion = trim($_POST["direccion"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
// Validar los datos recibidos
if (
    $nombre === "" ||
    $correo === "" ||
    $contrasena === "" ||
    $direccion === "" ||
    $telefono === ""
) {
    die("Todos los campos son obligatorios.");
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("El correo electrónico no es válido.");
}
if (strlen($contrasena) < 8) {
    die("La contraseña debe tener al menos 8 caracteres.");
}
// Proteger la contraseña mediante un hash
$contrasenaSegura = password_hash($contrasena, PASSWORD_DEFAULT);
try {
    // Preparar la consulta SQL
    $sql = "INSERT INTO USUARIOS
            (nombre, correo, contrasena, direccion, telefono)
            VALUES (:nombre, :correo, :contrasena, :direccion, :telefono)";
    $consulta = $conexion->prepare($sql);
    // Enviar los datos a la base de datos
    $consulta->execute([
        ":nombre" => $nombre,
        ":correo" => $correo,
        ":contrasena" => $contrasenaSegura,
        ":direccion" => $direccion,
        ":telefono" => $telefono
    ]);
    echo "¡Usuario registrado correctamente!";
} catch (PDOException $e) {
    error_log("Error al registrar usuario: " . $e->getMessage());
    echo "No fue posible registrar el usuario. Comprueba los datos e inténtalo nuevamente.";
}
?>

