<?php

session_start();

require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/componentes/flash.php';

$nombre = "";
$email = "";
$asunto = "";
$mensaje = "";

$errorContacto = "";
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $asunto = trim($_POST["asunto"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");


    if (
        empty($nombre) ||
        empty($email) ||
        empty($asunto) ||
        empty($mensaje)
    ) {

        $errorContacto = "Todos los campos son obligatorios.";
    } elseif (strlen($nombre) > 50) {

        $errorContacto = "El nombre no puede superar los 50 caracteres.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errorContacto = "Ingresá un email válido.";
    } elseif (strlen($asunto) > 100) {

        $errorContacto = "El asunto no puede superar los 100 caracteres.";
    } elseif (strlen($mensaje) < 10) {

        $errorContacto = "El mensaje debe tener al menos 10 caracteres.";
    } elseif (strlen($mensaje) > 2000) {

        $errorContacto = "El mensaje no puede superar los 2000 caracteres.";
    } else {

        $enviado = true;
    }
}

require_once __DIR__ . '/componentes/header.php';

?>

<main>

    <section class="formulario-contenedor contacto-contenedor">

        <h2>Contacto</h2>

        <p class="contacto-descripcion">
            ¿Tenés alguna consulta o sugerencia?
            Completá el siguiente formulario.
        </p>

        <?php mostrarFlash(); ?>

        <?php if (!empty($errorContacto)): ?>

            <div class="mensaje-error-login">
                <?php echo htmlspecialchars($errorContacto); ?>
            </div>

        <?php endif; ?>

        <?php if ($enviado): ?>

            <div class="resumen-contacto">

                <h3>¡Mensaje recibido correctamente!</h3>

                <p>Revisá el resumen de los datos que ingresaste:</p>

                <div class="dato-contacto">
                    <strong>Nombre:</strong>
                    <span><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="dato-contacto">
                    <strong>Email:</strong>
                    <span><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="dato-contacto">
                    <strong>Asunto:</strong>
                    <span><?php echo htmlspecialchars($asunto, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="dato-contacto">
                    <strong>Mensaje:</strong>
                    <p><?php echo nl2br(htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8')); ?></p>
                </div>

                <a href="contacto.php" class="boton-publicar">
                    Volver al formulario
                </a>

            </div>

        <?php else: ?>

            <form action="" method="POST" class="formulario">

                <label>Nombre:</label>

                <input
                    type="text"
                    name="nombre"
                    maxlength="50"
                    value="<?php echo htmlspecialchars($nombre); ?>"
                    placeholder="Ingresá tu nombre"
                    required>

                <label>Email:</label>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    placeholder="Ingresá tu email"
                    required>

                <label>Asunto:</label>

                <input
                    type="text"
                    name="asunto"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($asunto); ?>"
                    placeholder="Motivo de tu consulta"
                    required>

                <label>Mensaje:</label>

                <textarea
                    name="mensaje"
                    rows="6"
                    maxlength="2000"
                    placeholder="Escribí tu mensaje..."
                    required><?php echo htmlspecialchars($mensaje); ?></textarea>

                <button type="submit">
                    Enviar mensaje
                </button>

            </form>

        <?php endif; ?>

    </section>

</main>

<?php require_once __DIR__ . '/componentes/footer.php'; ?>

</body>

</html>