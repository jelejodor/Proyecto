<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$nota_id = (int) ($_POST["nota_id"] ?? 0);


/*
 * VALIDAR ID
 */

if ($nota_id <= 0) {
    header("Location: notas.php");
    exit;
}


/*
 * ELIMINAR NOTA
 *
 * Solo se elimina si pertenece
 * al usuario que está conectado.
 */

$sql = "DELETE FROM notas
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "ii",
    $nota_id,
    $usuario_id
);


/*
 * REDIRECCIÓN
 */

if ($stmt->execute()) {

    header("Location: notas.php");
    exit;
} else {

    die("Error al eliminar la nota: " . $stmt->error);
}
