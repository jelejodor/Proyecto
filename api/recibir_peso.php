<?php

require_once "../config/conexion.php";

$identificador = $_POST["identificador"] ?? null;
$peso = $_POST["peso"] ?? null;

if ($identificador === null || $peso === null) {
    http_response_code(400);
    echo "Faltan datos";
    exit;
}

$peso = (float) $peso;

/*
 * Buscamos el sensor por su identificador.
 */
$sql = "SELECT id FROM sensores WHERE identificador = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $identificador);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    http_response_code(404);
    echo "Sensor no encontrado";
    exit;
}

$sensor = $resultado->fetch_assoc();
$sensor_id = $sensor["id"];

/*
 * Actualizamos los datos del sensor.
 */
$sql = "UPDATE sensores
        SET estado = 'conectado',
            ultima_medicion = ?,
            fecha_ultima_medicion = NOW()
        WHERE id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("di", $peso, $sensor_id);

if (!$stmt->execute()) {
    http_response_code(500);
    echo "Error al actualizar el sensor";
    exit;
}

/*
 * Buscamos la tara del producto asociado al sensor.
 */

$sql = "SELECT tara
        FROM productos
        WHERE sensor_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo "Error al buscar la tara del producto";
    exit;
}

$stmt->bind_param("i", $sensor_id);
$stmt->execute();

$resultadoProducto = $stmt->get_result();

$tara = 0;

if ($resultadoProducto->num_rows > 0) {

    $producto = $resultadoProducto->fetch_assoc();
    $tara = (float) ($producto["tara"] ?? 0);
} else {

    $stmt->close();

    echo "OK";
    exit;
}

$stmt->close();


/*
 * Calculamos el peso neto del producto.
 *
 * Peso neto = peso bruto - tara
 */

$peso_neto = $peso - $tara;

if ($peso_neto < 0) {
    $peso_neto = 0;
}


/*
 * Actualizamos el peso del producto asociado al sensor.
 */

$sql = "UPDATE productos
        SET peso_actual = ?
        WHERE sensor_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo "Error al preparar la actualización del producto";
    exit;
}

$stmt->bind_param("di", $peso_neto, $sensor_id);

if (!$stmt->execute()) {
    http_response_code(500);
    echo "Error al actualizar el producto";
    exit;
}

echo "OK";
