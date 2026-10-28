<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";
$producto_actual_id = $_POST["producto_actual_id"] ?? "";
$nuevo_producto_id = $_POST["nuevo_producto_id"] ?? "";


/*
 * VALIDAR DATOS
 */

if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

if ($producto_actual_id === "" || !is_numeric($producto_actual_id)) {
    die("Producto actual no válido.");
}

if ($nuevo_producto_id === "" || !is_numeric($nuevo_producto_id)) {
    die("Nuevo producto no válido.");
}

$sensor_id = (int) $sensor_id;
$producto_actual_id = (int) $producto_actual_id;
$nuevo_producto_id = (int) $nuevo_producto_id;


/*
 * VERIFICAR QUE EL SENSOR PERTENEZCA AL USUARIO
 */

$sqlSensor = "SELECT id
              FROM sensores
              WHERE id = ?
              AND usuario_id = ?";

$stmtSensor = $conexion->prepare($sqlSensor);

if (!$stmtSensor) {
    die("Error al verificar el sensor: " . $conexion->error);
}

$stmtSensor->bind_param(
    "ii",
    $sensor_id,
    $usuario_id
);

$stmtSensor->execute();

$resultadoSensor = $stmtSensor->get_result();

if ($resultadoSensor->num_rows === 0) {
    $stmtSensor->close();
    die("El sensor no existe o no pertenece a tu cuenta.");
}

$stmtSensor->close();


/*
 * VERIFICAR EL PRODUCTO ACTUAL
 */

$sqlProductoActual = "SELECT id, nombre
                      FROM productos
                      WHERE id = ?
                      AND usuario_id = ?
                      AND sensor_id = ?
                      AND es_sensor = 1
                      LIMIT 1";

$stmtProductoActual = $conexion->prepare($sqlProductoActual);

if (!$stmtProductoActual) {
    die("Error al verificar el producto actual: " . $conexion->error);
}

$stmtProductoActual->bind_param(
    "iii",
    $producto_actual_id,
    $usuario_id,
    $sensor_id
);

$stmtProductoActual->execute();

$resultadoProductoActual = $stmtProductoActual->get_result();

$productoActual = $resultadoProductoActual->fetch_assoc();

$stmtProductoActual->close();

if (!$productoActual) {
    die("El producto actual no está asociado a este sensor.");
}


/*
 * VERIFICAR EL NUEVO PRODUCTO
 */

$sqlNuevoProducto = "SELECT id, nombre
                     FROM productos
                     WHERE id = ?
                     AND usuario_id = ?
                     AND es_sensor = 0
                     AND sensor_id IS NULL
                     LIMIT 1";

$stmtNuevoProducto = $conexion->prepare($sqlNuevoProducto);

if (!$stmtNuevoProducto) {
    die("Error al verificar el nuevo producto: " . $conexion->error);
}

$stmtNuevoProducto->bind_param(
    "ii",
    $nuevo_producto_id,
    $usuario_id
);

$stmtNuevoProducto->execute();

$resultadoNuevoProducto = $stmtNuevoProducto->get_result();

$nuevoProducto = $resultadoNuevoProducto->fetch_assoc();

$stmtNuevoProducto->close();

if (!$nuevoProducto) {
    die("El nuevo producto no existe, no pertenece a tu cuenta " .
        "o ya está asociado a un sensor.");
}


/*
 * DESVINCULAR PRODUCTO ACTUAL
 */

$sqlDesvincular = "UPDATE productos
                   SET
                       es_sensor = 0,
                       sensor_id = NULL,
                       cantidad = 1,
                       peso_actual = NULL,
                       peso_minimo = NULL
                   WHERE id = ?
                   AND usuario_id = ?";

$stmtDesvincular = $conexion->prepare($sqlDesvincular);

if (!$stmtDesvincular) {
    die("Error al desvincular el producto actual: " . $conexion->error);
}

$stmtDesvincular->bind_param(
    "ii",
    $producto_actual_id,
    $usuario_id
);

$stmtDesvincular->execute();

$stmtDesvincular->close();


/*
 * ASOCIAR NUEVO PRODUCTO
 */

$sqlAsociar = "UPDATE productos
               SET
                   es_sensor = 1,
                   sensor_id = ?,
                   cantidad = NULL,
                   peso_actual = NULL,
                   peso_minimo = NULL
               WHERE id = ?
               AND usuario_id = ?";

$stmtAsociar = $conexion->prepare($sqlAsociar);

if (!$stmtAsociar) {
    die("Error al asociar el nuevo producto: " . $conexion->error);
}

$stmtAsociar->bind_param(
    "iii",
    $sensor_id,
    $nuevo_producto_id,
    $usuario_id
);

$stmtAsociar->execute();

$stmtAsociar->close();

$conexion->close();


/*
 * VOLVER A LA CONFIGURACIÓN DEL SENSOR
 */

header(
    "Location: configurar_sensor.php?id=" . $sensor_id
);

exit;
