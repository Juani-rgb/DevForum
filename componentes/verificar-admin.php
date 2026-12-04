<?php


require_once __DIR__ . '/verificar-sesion.php';


if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {

    http_response_code(403);

    exit("No tenés permisos para acceder a esta sección.");
}

?>