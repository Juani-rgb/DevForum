<?php

session_start();


require_once 'conn.php';
require_once 'componentes/flash.php';

$errorLogin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {

        $errorLogin = "Todos los campos son obligatorios.";

    }
    else {

    $sql = "SELECT id_usuario, nombre, email, password, rol, baneado
            FROM usuarios
            WHERE email = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $usuario = mysqli_fetch_assoc($resultado);

    if (!$usuario) {

        $errorLogin = "El email o la contraseña son incorrectos.";

    }

    else {

    
   if ((int)$usuario["baneado"] === 1) {

  $errorLogin = "Tu cuenta se encuentra deshabilitada.";

}
else if (password_verify($password, $usuario["password"])) {

    session_regenerate_id(true);

    $_SESSION["id_usuario"] = $usuario["id_usuario"];
    $_SESSION["nombre"] = $usuario["nombre"];
    $_SESSION["rol"] = $usuario["rol"];

    guardarFlash("¡Bienvenido a DevForum!");
    header("Location: index.php");
    exit;

}
    else {

        $errorLogin = "El email o la contraseña son incorrectos.";  

    }

}

}

}   

?>

<?php require_once 'componentes/header.php'; ?>

<main>
     <section class="formulario-contenedor">

        <h2>Iniciar sesión</h2>

        <?php mostrarFlash(); ?>

        <?php if (!empty($errorLogin)): ?>

            <div class="mensaje-error-login">
                <?php echo htmlspecialchars($errorLogin); ?>
            </div>

        <?php endif; ?>

        <form action="" method="POST" class="formulario">

            <label>Email:</label>
            <input type="email" name="email" placeholder="Ingresá tu email" required>

            <label>Contraseña:</label>
            <input type="password" name="password" placeholder="Ingresá tu contraseña" required>

            <button type="submit">Ingresar</button>

        </form>

        <p class="enlace-formulario">
            ¿Todavía no tenés cuenta? <a href="registro.php">Registrate</a>
        </p>

    </section>

</main>

  <?php require_once 'componentes/footer.php'; ?>

</body>
</html>