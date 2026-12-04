<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/flash.php';


if (!isset($_SESSION["id_usuario"])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}


$sql = "SELECT id_usuario, nombre, rol, baneado
        FROM usuarios
        WHERE id_usuario = ?";

$stmt = mysqli_prepare($conexion, $sql);

if (!$stmt) {
    http_response_code(500);
    exit("No se pudo validar la sesión.");
}

mysqli_stmt_bind_param($stmt, "i", $_SESSION["id_usuario"]);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);


if (!$usuario || (int)$usuario["baneado"] === 1) {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"] ?? "Lax"
        ]);
    }

    session_destroy();
    session_start();

    guardarFlash("Tu sesión finalizó porque tu cuenta fue deshabilitada.");

    header("Location: " . BASE_URL . "/login.php");
    exit;
}


$_SESSION["nombre"] = $usuario["nombre"];
$_SESSION["rol"] = $usuario["rol"];

?>