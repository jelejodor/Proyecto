<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";
$producto_id = $_POST["producto_id"] ?? "";


/*
 * VALIDAR DATOS
 */

if (
    $sensor_id === "" ||
    !is_numeric($sensor_id)
) {
    die("Sensor no válido.");
}

if (
    $producto_id === "" ||
    !is_numeric($producto_id)
) {
    die("Producto no válido.");
}

$sensor_id = (int) $sensor_id;
$producto_id = (int) $producto_id;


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
 * VERIFICAR QUE EL SENSOR NO TENGA OTRO PRODUCTO
 */

$sqlSensorAsignado = "SELECT
                          id,
                          nombre
                      FROM productos
                      WHERE sensor_id = ?
                      AND usuario_id = ?
                      AND es_sensor = 1
                      LIMIT 1";

$stmtSensorAsignado = $conexion->prepare($sqlSensorAsignado);

if (!$stmtSensorAsignado) {
    die("Error al verificar el sensor: " . $conexion->error);
}

$stmtSensorAsignado->bind_param(
    "ii",
    $sensor_id,
    $usuario_id
);

$stmtSensorAsignado->execute();

$resultadoSensorAsignado = $stmtSensorAsignado->get_result();

if ($resultadoSensorAsignado->num_rows > 0) {

    $productoAsignado = $resultadoSensorAsignado->fetch_assoc();

    $stmtSensorAsignado->close();

    die("Este sensor ya está asociado al producto \"" .
        htmlspecialchars($productoAsignado["nombre"]) .
        "\".");
}

$stmtSensorAsignado->close();


/*
 * VERIFICAR QUE EL PRODUCTO PERTENEZCA AL USUARIO
 * Y QUE TODAVÍA ESTÉ DISPONIBLE
 */

$sqlProducto = "SELECT
                    id,
                    nombre
                FROM productos
                WHERE id = ?
                AND usuario_id = ?
                AND es_sensor = 0
                AND sensor_id IS NULL
                LIMIT 1";

$stmtProducto = $conexion->prepare($sqlProducto);

if (!$stmtProducto) {
    die("Error al verificar el producto: " . $conexion->error);
}

$stmtProducto->bind_param(
    "ii",
    $producto_id,
    $usuario_id
);

$stmtProducto->execute();

$resultadoProducto = $stmtProducto->get_result();

$producto = $resultadoProducto->fetch_assoc();

$stmtProducto->close();

if (!$producto) {
    die("El producto no existe, no pertenece a tu cuenta " .
        "o ya está asociado a un sensor.");
}


/*
 * ASOCIAR PRODUCTO AL SENSOR
 */

$sql = "UPDATE productos
        SET
            es_sensor = 1,
            sensor_id = ?,
            cantidad = NULL,
            peso_actual = NULL,
            peso_minimo = NULL
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la asociación: " . $conexion->error);
}

$stmt->bind_param(
    "iii",
    $sensor_id,
    $producto_id,
    $usuario_id
);

$stmt->execute();

$stmt->close();

$conexion->close();


/*
 * VOLVER A LA CONFIGURACIÓN DEL SENSOR
 */

header(
    "Location: configurar_sensor.php?id=" . $sensor_id
);

exit;
