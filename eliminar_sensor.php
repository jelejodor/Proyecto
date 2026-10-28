<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];


/*
 * VERIFICAR QUE SE HAYA RECIBIDO EL SENSOR
 */

if (!isset($_POST["sensor_id"]) || $_POST["sensor_id"] === "") {
    die("Sensor no especificado.");
}

$sensor_id = (int) $_POST["sensor_id"];


/*
 * OBTENER EL PRODUCTO ASOCIADO
 *
 * También verificamos que el sensor pertenezca
 * al usuario actual.
 */

$sql = "SELECT 
            s.id,
            p.id AS producto_id,
            p.nombre AS producto_nombre,
            p.peso_actual
        FROM sensores s
        LEFT JOIN productos p
            ON p.sensor_id = s.id
            AND p.es_sensor = 1
            AND p.usuario_id = s.usuario_id
        WHERE s.id = ?
        AND s.usuario_id = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al buscar el sensor: " . $conexion->error);
}

$stmt->bind_param(
    "ii",
    $sensor_id,
    $usuario_id
);

$stmt->execute();

$resultado = $stmt->get_result();

$sensor = $resultado->fetch_assoc();

$stmt->close();


/*
 * VERIFICAR QUE EL SENSOR EXISTA
 * Y PERTENEZCA AL USUARIO
 */

if (!$sensor) {
    $conexion->close();

    die("El sensor no existe o no pertenece a tu cuenta.");
}


/*
 * COMENZAR TRANSACCIÓN
 */

$conexion->begin_transaction();

try {


    /*
     * SI HAY UN PRODUCTO ASOCIADO,
     * CONVERTIRLO EN PRODUCTO MANUAL.
     */

    if ($sensor["producto_id"] !== null) {

        $nombre_nuevo = $sensor["producto_nombre"];

        /*
         * Si existe una última medición,
         * agregarla al nombre.
         */

        if ($sensor["peso_actual"] !== null) {

            $peso = round((float) $sensor["peso_actual"]);

            $nombre_nuevo .= " " . $peso . " g";
        }


        /*
         * Convertir producto con sensor
         * en producto manual.
         */

        $sqlProducto = "UPDATE productos
                        SET nombre = ?,
                            cantidad = 1,
                            es_sensor = 0,
                            sensor_id = NULL
                        WHERE id = ?
                        AND usuario_id = ?";

        $stmtProducto = $conexion->prepare($sqlProducto);

        if (!$stmtProducto) {
            throw new Exception(
                "Error al preparar la conversión del producto."
            );
        }

        $stmtProducto->bind_param(
            "sii",
            $nombre_nuevo,
            $sensor["producto_id"],
            $usuario_id
        );

        if (!$stmtProducto->execute()) {
            throw new Exception(
                "No se pudo convertir el producto."
            );
        }

        $stmtProducto->close();
    }


    /*
     * ELIMINAR SENSOR
     *
     * Solo puede eliminarse un sensor
     * perteneciente al usuario actual.
     */

    $sqlSensor = "DELETE FROM sensores
                  WHERE id = ?
                  AND usuario_id = ?";

    $stmtSensor = $conexion->prepare($sqlSensor);

    if (!$stmtSensor) {
        throw new Exception(
            "Error al preparar la eliminación del sensor."
        );
    }

    $stmtSensor->bind_param(
        "ii",
        $sensor_id,
        $usuario_id
    );

    if (!$stmtSensor->execute()) {
        throw new Exception(
            "No se pudo eliminar el sensor."
        );
    }

    if ($stmtSensor->affected_rows === 0) {
        throw new Exception(
            "El sensor no pudo ser eliminado."
        );
    }

    $stmtSensor->close();


    /*
     * CONFIRMAR CAMBIOS
     */

    $conexion->commit();

} catch (Exception $e) {

    /*
     * SI ALGO FALLA,
     * DESHACER TODO.
     */

    $conexion->rollback();

    $conexion->close();

    die(
        "No se pudo eliminar el sensor: " .
        htmlspecialchars($e->getMessage())
    );
}


$conexion->close();


/*
 * VOLVER A SENSORES
 */

header("Location: sensores.php");
exit;