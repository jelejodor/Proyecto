<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];


/*
 * OBTENER ESTADO DE LAS NOTIFICACIONES
 */

$notificar_stock_bajo =
    isset($_POST["notificar_stock_bajo"]) ? 1 : 0;

$notificar_vencimiento =
    isset($_POST["notificar_vencimiento"]) ? 1 : 0;


/*
 * GUARDAR PREFERENCIAS
 */

$sql = "UPDATE usuarios
        SET
            notificar_stock_bajo = ?,
            notificar_vencimiento = ?
        WHERE id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al guardar las preferencias: " . $conexion->error);
}

$stmt->bind_param(
    "iii",
    $notificar_stock_bajo,
    $notificar_vencimiento,
    $usuario_id
);

$stmt->execute();

$stmt->close();


/*
 * VOLVER A CONFIGURACIÓN
 */

header("Location: configuracion.php");

exit;
