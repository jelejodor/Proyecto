<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_POST["sensor_id"] ?? "";
$unidad_peso = $_POST["unidad_peso"] ?? "";

if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

$sensor_id = (int) $sensor_id;

$unidades_validas = ["g", "kg"];

if (!in_array($unidad_peso, $unidades_validas, true)) {
    die("Unidad de peso no válida.");
}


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
 * GUARDAR UNIDAD
 */

$sql = "UPDATE sensores
        SET unidad_peso = ?
        WHERE id = ?
        AND usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar el guardado: " . $conexion->error);
}

$stmt->bind_param(
    "sii",
    $unidad_peso,
    $sensor_id,
    $usuario_id
);

$stmt->execute();

$stmt->close();
$conexion->close();


header(
    "Location: configurar_sensor.php?id=" . $sensor_id
);

exit;