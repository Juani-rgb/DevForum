<?php
require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../componentes/verificar-admin.php';
require_once __DIR__ . '/../componentes/flash.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: usuarios.php");
    exit;
}


$idUsuario = filter_input(INPUT_POST, "id_usuario", FILTER_VALIDATE_INT);
$accion = $_POST["accion"] ?? "";

$idAdmin = (int) $_SESSION["id_usuario"];


if (!$idUsuario || $idUsuario <= 0) {
    guardarFlash("Usuario no válido.");
    header("Location: usuarios.php");
    exit;
}


if ($accion === "promover") {

    $sql = "UPDATE usuarios
            SET rol = 'admin'
            WHERE id_usuario = ? AND id_usuario <> ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $idUsuario, $idAdmin);

}

elseif ($accion === "banear") {

  
    if ($idUsuario === $idAdmin) {
        guardarFlash("No podés banear tu propia cuenta.");
        header("Location: usuarios.php");
        exit;
    }

    $sql = "UPDATE usuarios
            SET baneado = 1
            WHERE id_usuario = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);

}

elseif ($accion === "reactivar") {

    $sql = "UPDATE usuarios
            SET baneado = 0
            WHERE id_usuario = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $idUsuario);

}
else {
    guardarFlash("Acción no válida.");
    header("Location: usuarios.php");
    exit;
}


if (mysqli_stmt_execute($stmt)) {

    guardarFlash("La acción se realizó correctamente.");

} else {

    guardarFlash("No se pudo realizar la acción.");
}

mysqli_stmt_close($stmt);

header("Location: usuarios.php");
exit;

?>