<?php

require_once __DIR__ . '/../conn.php';
require_once __DIR__ . '/../componentes/flash.php';
require_once __DIR__ . '/../componentes/verificar-admin.php';


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: categorias.php");
    exit;
}

$accion = $_POST["accion"] ?? "";


if ($accion === "crear") {

    $nombre = trim($_POST["nombre"] ?? "");

    if (empty($nombre)) {

        guardarFlash("El nombre de la categoría es obligatorio.");
        header("Location: categorias.php");
        exit;
    }

    if (mb_strlen($nombre, "UTF-8") > 50) {

        guardarFlash("El nombre no puede superar los 50 caracteres.");
        header("Location: categorias.php");
        exit;
    }

    
    $sql = "SELECT id_categoria
            FROM categorias
            WHERE nombre = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $existente = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($stmt);

    if ($existente) {

        guardarFlash("Ya existe una categoría con ese nombre.");

    } else {

        $sql = "INSERT INTO categorias (nombre) VALUES (?)";

        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "s", $nombre);

        try {

            mysqli_stmt_execute($stmt);
            guardarFlash("¡Categoría creada correctamente!");

        } catch (mysqli_sql_exception $e) {

            guardarFlash("No se pudo crear la categoría.");

        }

        mysqli_stmt_close($stmt);
    }
}



elseif ($accion === "editar") {

    $idCategoria = filter_input(
        INPUT_POST,
        "id_categoria",
        FILTER_VALIDATE_INT
    );

    $nombre = trim($_POST["nombre"] ?? "");

    if (!$idCategoria || $idCategoria <= 0 || empty($nombre)) {

        guardarFlash("Los datos de la categoría no son válidos.");

    } elseif (mb_strlen($nombre, "UTF-8") > 50) {

        guardarFlash("El nombre no puede superar los 50 caracteres.");

    } else {

       
        $sql = "SELECT id_categoria
                FROM categorias
                WHERE nombre = ? AND id_categoria <> ?";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $nombre,
            $idCategoria
        );

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $existente = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        if ($existente) {

            guardarFlash("Ya existe otra categoría con ese nombre.");

        } else {

            $sql = "UPDATE categorias
                    SET nombre = ?
                    WHERE id_categoria = ?";

            $stmt = mysqli_prepare($conexion, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $nombre,
                $idCategoria
            );

            try {

                mysqli_stmt_execute($stmt);
                guardarFlash("¡Categoría modificada correctamente!");

            } catch (mysqli_sql_exception $e) {

                guardarFlash("No se pudo modificar la categoría.");

            }

            mysqli_stmt_close($stmt);
        }
    }
}



elseif ($accion === "eliminar") {

    $idCategoria = filter_input(
        INPUT_POST,
        "id_categoria",
        FILTER_VALIDATE_INT
    );

    if (!$idCategoria || $idCategoria <= 0) {

        guardarFlash("La categoría seleccionada no es válida.");

    } else {

        
        $sql = "SELECT id_publicacion
                FROM publicaciones
                WHERE id_categoria = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($stmt, "i", $idCategoria);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $tienePublicaciones = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        if ($tienePublicaciones) {

            guardarFlash(
                "No se puede eliminar esta categoría porque tiene publicaciones asociadas."
            );

        } else {

            $sql = "DELETE FROM categorias
                    WHERE id_categoria = ?";

            $stmt = mysqli_prepare($conexion, $sql);

            mysqli_stmt_bind_param($stmt, "i", $idCategoria);

            try {

                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) > 0) {

                    guardarFlash("¡Categoría eliminada correctamente!");

                } else {

                    guardarFlash("La categoría no existe.");

                }

            } catch (mysqli_sql_exception $e) {

                guardarFlash("No se pudo eliminar la categoría.");

            }

            mysqli_stmt_close($stmt);
        }
    }
}


else {

    guardarFlash("La acción solicitada no es válida.");

}

header("Location: categorias.php");
exit;

?>