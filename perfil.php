<?php

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';
require_once __DIR__ . '/componentes/verificar-sesion.php';


$idUsuario = (int) $_SESSION["id_usuario"];

$sql = "SELECT nombre, email
        FROM usuarios
        WHERE id_usuario = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $idUsuario);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$usuario) {
    header("Location: logout.php");
    exit;
}

$nombre = $usuario["nombre"];
$email = $usuario["email"];

$errorPerfil = "";
$errorPassword = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $accion = $_POST["accion"] ?? "";

  
    if ($accion === "editar_perfil") {

        $nombre = trim($_POST["nombre"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if (empty($nombre) || empty($email)) {

            $errorPerfil = "Todos los campos son obligatorios.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $errorPerfil = "El email ingresado no es válido.";

        } else {

           
            $sqlDuplicado = "SELECT id_usuario
                             FROM usuarios
                             WHERE (nombre = ? OR email = ?)
                             AND id_usuario <> ?
                             LIMIT 1";

            $stmtDuplicado = mysqli_prepare($conexion, $sqlDuplicado);

            mysqli_stmt_bind_param(
                $stmtDuplicado,
                "ssi",
                $nombre,
                $email,
                $idUsuario
            );

            mysqli_stmt_execute($stmtDuplicado);

            $resultadoDuplicado = mysqli_stmt_get_result($stmtDuplicado);
            $duplicado = mysqli_fetch_assoc($resultadoDuplicado);

            mysqli_stmt_close($stmtDuplicado);

            if ($duplicado) {

                $errorPerfil = "Ese nombre o email ya está registrado.";

            } else {

              
                $sqlUpdate = "UPDATE usuarios
                              SET nombre = ?, email = ?
                              WHERE id_usuario = ?";

                $stmtUpdate = mysqli_prepare($conexion, $sqlUpdate);

                mysqli_stmt_bind_param(
                    $stmtUpdate,
                    "ssi",
                    $nombre,
                    $email,
                    $idUsuario
                );

                if (mysqli_stmt_execute($stmtUpdate)) {

                    $_SESSION["nombre"] = $nombre;

                    guardarFlash("¡Tus datos personales fueron actualizados correctamente!");

                    mysqli_stmt_close($stmtUpdate);

                    header("Location: perfil.php");
                    exit;

                } else {

                    $errorPerfil = "No se pudieron actualizar tus datos.";

                }

                mysqli_stmt_close($stmtUpdate);

            }
        }
    }

 
    elseif ($accion === "cambiar_password") {

        $passwordActual = $_POST["password_actual"] ?? "";
        $passwordNueva = $_POST["password_nueva"] ?? "";
        $passwordConfirmar = $_POST["password_confirmar"] ?? "";

        if (
            empty($passwordActual) ||
            empty($passwordNueva) ||
            empty($passwordConfirmar)
        ) {

            $errorPassword = "Todos los campos son obligatorios.";

        } elseif (strlen($passwordNueva) < 8) {

            $errorPassword = "La nueva contraseña debe tener al menos 8 caracteres.";

        } elseif ($passwordNueva !== $passwordConfirmar) {

            $errorPassword = "Las contraseñas nuevas no coinciden.";

        } else {

            
            $sqlPassword = "SELECT password
                            FROM usuarios
                            WHERE id_usuario = ?";

            $stmtPassword = mysqli_prepare($conexion, $sqlPassword);

            mysqli_stmt_bind_param($stmtPassword, "i", $idUsuario);
            mysqli_stmt_execute($stmtPassword);

            $resultadoPassword = mysqli_stmt_get_result($stmtPassword);
            $datosPassword = mysqli_fetch_assoc($resultadoPassword);

            mysqli_stmt_close($stmtPassword);

            if (
                !$datosPassword ||
                !password_verify($passwordActual, $datosPassword["password"])
            ) {

                $errorPassword = "La contraseña actual es incorrecta.";

            } else {

                
                $passwordHash = password_hash(
                    $passwordNueva,
                    PASSWORD_DEFAULT
                );

                $sqlUpdatePassword = "UPDATE usuarios
                                      SET password = ?
                                      WHERE id_usuario = ?";

                $stmtUpdatePassword = mysqli_prepare(
                    $conexion,
                    $sqlUpdatePassword
                );

                mysqli_stmt_bind_param(
                    $stmtUpdatePassword,
                    "si",
                    $passwordHash,
                    $idUsuario
                );

                if (mysqli_stmt_execute($stmtUpdatePassword)) {

                    guardarFlash("¡Tu contraseña fue modificada correctamente!");

                    mysqli_stmt_close($stmtUpdatePassword);

                    header("Location: perfil.php");
                    exit;

                } else {

                    $errorPassword = "No se pudo modificar la contraseña.";

                }

                mysqli_stmt_close($stmtUpdatePassword);

            }
        }
    }
}

?>

<?php require_once 'componentes/header.php'; ?>

<main>

    <section class="formulario-contenedor">

        <h2>Mi perfil</h2>

        <?php mostrarFlash(); ?>

        <h3>Datos personales</h3>

        <?php if (!empty($errorPerfil)): ?>

            <p class="mensaje-error-login">
                <?php echo htmlspecialchars($errorPerfil); ?>
            </p>

        <?php endif; ?>

        <form method="POST" class="formulario">

            <input type="hidden" name="accion" value="editar_perfil">

            <label>Nombre:</label>

            <input
                type="text"
                name="nombre"
                value="<?php echo htmlspecialchars($nombre); ?>"
                required
            >

            <label>Email:</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required
            >

            <button type="submit">
                Guardar cambios
            </button>

        </form>

        <hr>

        <h3>Cambiar contraseña</h3>

        <?php if (!empty($errorPassword)): ?>

            <p class="mensaje-error-login">
                <?php echo htmlspecialchars($errorPassword); ?>
            </p>

        <?php endif; ?>

        <form method="POST" class="formulario">

            <input type="hidden" name="accion" value="cambiar_password">

            <label>Contraseña actual:</label>

            <input
                type="password"
                name="password_actual"
                required
            >

            <label>Nueva contraseña:</label>

            <input
                type="password"
                name="password_nueva"
                required
            >

            <label>Repetir nueva contraseña:</label>

            <input
                type="password"
                name="password_confirmar"
                required
            >

            <button type="submit">
                Cambiar contraseña
            </button>

        </form>

        <a href="index.php" class="boton-publicar volver-publicacion">
            ← Volver al foro
        </a>

    </section>

</main>

<?php require_once 'componentes/footer.php'; ?>

</body>
</html>