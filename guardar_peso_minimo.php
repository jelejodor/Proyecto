<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";
$peso_minimo_ingresado = $_POST["peso_minimo"] ?? "";


if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

$sensor_id = (int) $sensor_id;


if ($peso_minimo_ingresado === "" || !is_numeric($peso_minimo_ingresado)) {
    die("Debés ingresar un peso mínimo válido.");
}

$peso_minimo_ingresado = (float) $peso_minimo_ingresado;


if ($peso_minimo_ingresado < 0) {
    die("El peso mínimo no puede ser negativo.");
}


/*
 * OBTENER UNIDAD Y VERIFICAR SENSOR
 */

$sqlSensor = "SELECT
                  id,
                  unidad_peso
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

$sensor = $resultadoSensor->fetch_assoc();

$stmtSensor->close();


if (!$sensor) {
    die("El sensor no existe o no pertenece a tu cuenta.");
}


/*
 * CONVERTIR A GRAMOS
 */

if ($sensor["unidad_peso"] === "kg") {

    $peso_minimo_gramos = $peso_minimo_ingresado * 1000;
} else {

    $peso_minimo_gramos = $peso_minimo_ingresado;
}


/*
 * BUSCAR PRODUCTO ASOCIADO
 */

$sqlProducto = "SELECT id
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
 * GUARDAR PESO MÍNIMO
 */

$sql = "UPDATE productos
        SET peso_minimo = ?
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar el guardado: " . $conexion->error);
}

$stmt->bind_param(
    "dii",
    $peso_minimo_gramos,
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
