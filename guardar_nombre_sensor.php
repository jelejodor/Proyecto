<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";
$nombre = trim($_POST["nombre"] ?? "");

/*
 * VALIDAR SENSOR
 */

if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

$sensor_id = (int) $sensor_id;


/*
 * VALIDAR NOMBRE
 */

if ($nombre === "") {
    die("El nombre del sensor no puede estar vacío.");
}

if (mb_strlen($nombre) > 100) {
    die("El nombre del sensor no puede superar los 100 caracteres.");
}


/*
 * COMPROBAR QUE EL SENSOR PERTENECE AL USUARIO
 */

$sqlSensor = "SELECT id
              FROM sensores
              WHERE id = ?
              AND usuario_id = ?";

$stmtSensor = $conexion->prepare($sqlSensor);

if (!$stmtSensor) {
    die("Error al consultar el sensor: " . $conexion->error);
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
 * ACTUALIZAR NOMBRE
 */

$sqlActualizar = "UPDATE sensores
                  SET nombre = ?
                  WHERE id = ?
                  AND usuario_id = ?";

$stmtActualizar = $conexion->prepare($sqlActualizar);

if (!$stmtActualizar) {
    die("Error al actualizar el nombre: " . $conexion->error);
}

$stmtActualizar->bind_param(
    "sii",
    $nombre,
    $sensor_id,
    $usuario_id
);

$stmtActualizar->execute();

$stmtActualizar->close();


/*
 * VOLVER A CONFIGURAR SENSOR
 */

header(
    "Location: configurar_sensor.php?id=" . $sensor_id
);

exit;
