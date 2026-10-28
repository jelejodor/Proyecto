<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";

if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

$sensor_id = (int) $sensor_id;


/*
 * BUSCAR EL PRODUCTO ASOCIADO
 */

$sqlProducto = "SELECT
                    id,
                    nombre
                FROM productos
                WHERE sensor_id = ?
                AND usuario_id = ?
                AND es_sensor = 1
                LIMIT 1";

$stmtProducto = $conexion->prepare($sqlProducto);

if (!$stmtProducto) {
    die("Error al buscar el producto: " . $conexion->error);
}

$stmtProducto->bind_param(
    "ii",
    $sensor_id,
    $usuario_id
);

$stmtProducto->execute();

$resultadoProducto = $stmtProducto->get_result();

$producto = $resultadoProducto->fetch_assoc();

$stmtProducto->close();


if (!$producto) {
    die("Este sensor no tiene un producto asociado.");
}


/*
 * DESVINCULAR PRODUCTO
 */

$sql = "UPDATE productos
        SET
            es_sensor = 0,
            sensor_id = NULL,
            cantidad = 1,
            peso_actual = NULL,
            peso_minimo = NULL
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la desvinculación: " . $conexion->error);
}

$stmt->bind_param(
    "ii",
    $producto["id"],
    $usuario_id
);

$stmt->execute();

$stmt->close();

$conexion->close();


header(
    "Location: configurar_sensor.php?id=" . $sensor_id
);

exit;