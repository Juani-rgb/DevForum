<?php

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';
require_once __DIR__ . '/componentes/verificar-sesion.php';


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

$idPublicacion = filter_input(
    INPUT_POST,
    "id_publicacion",
    FILTER_VALIDATE_INT
);

if (!$idPublicacion || $idPublicacion <= 0) {

    guardarFlash("La publicación seleccionada no es válida.");
    header("Location: " . BASE_URL . "/index.php");
    exit;

}


if ($_SESSION["rol"] === "admin") {

    $sql = "UPDATE publicaciones
            SET eliminado = 1
            WHERE id_publicacion = ? AND eliminado = 0";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $idPublicacion);

} else {

   
    $sql = "UPDATE publicaciones
            SET eliminado = 1
            WHERE id_publicacion = ?
            AND id_usuario = ?
            AND eliminado = 0";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $idPublicacion,
        $_SESSION["id_usuario"]
    );
}

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        guardarFlash("La publicación fue eliminada correctamente.");

    } else {

        guardarFlash("No se pudo eliminar la publicación o no tenés permisos.");

    }

} else {

    guardarFlash("Ocurrió un error al eliminar la publicación.");

}

mysqli_stmt_close($stmt);

header("Location: " . BASE_URL . "/index.php");
exit;

?>