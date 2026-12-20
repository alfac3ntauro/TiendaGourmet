<?php
session_start();
require_once "conexion.php";
// Comprobar el método de envío
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}
// Recuperar los datos
$correo = trim($_POST["correo"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";
// Validar campos
if ($correo === "" || $contrasena === "") {
    die("Debes completar todos los campos.");
}
try {
    // Buscar al usuario por su correo
    $sql = "SELECT * FROM USUARIOS WHERE correo = :correo";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ":correo" => $correo
    ]);
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
    // Verificar usuario y contraseña
    if ($usuario && password_verify($contrasena, $usuario["contrasena"])) {
        // Regenerar el identificador de sesión
        session_regenerate_id(true);
        // Guardar información del usuario en la sesión
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nombre"] = $usuario["nombre"];
        $_SESSION["usuario_correo"] = $usuario["correo"];
        header("Location: ../index.html");
        exit;
    } else {
        echo "Correo electrónico o contraseña incorrectos.";
    }
} catch (PDOException $e) {
    error_log("Error al iniciar sesión: " . $e->getMessage());
    echo "No fue posible iniciar sesión. Inténtalo nuevamente.";
}
?>
