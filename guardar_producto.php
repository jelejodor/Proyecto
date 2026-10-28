;<?php

    session_start();

    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit;
    }

    require_once "config/conexion.php";


    $usuario_id = $_SESSION["usuario_id"];

    $historial_id = (int) ($_POST["historial_id"] ?? 0);

    $nombre = trim($_POST["nombre"] ?? "");
    $categoria = $_POST["categoria"] ?? "";
    $cantidad = $_POST["cantidad"] ?? null;
    $fecha_adquisicion = $_POST["fecha_adquisicion"] ?? null;
    $fecha_vencimiento = $_POST["fecha_vencimiento"] ?? null;
    $notas = trim($_POST["notas"] ?? "");

    $es_sensor = isset($_POST["es_sensor"]) ? 1 : 0;

    $sensor_id = $_POST["sensor_id"] ?? null;
    $peso_minimo = $_POST["peso_minimo"] ?? null;
    $tara = $_POST["tara"] ?? null;

    if ($nombre === "") {
        die("El nombre del producto es obligatorio.");
    }

    $categorias_validas = [
        "alimentos",
        "limpieza",
        "higiene"
    ];

    if (!in_array($categoria, $categorias_validas, true)) {
        die("Categoría no válida.");
    }


    /*
 * PRODUCTO NORMAL
 *
 * La cantidad se maneja en unidades.
 */

    if ($es_sensor === 0) {

        if ($cantidad === null || $cantidad < 1) {
            die("La cantidad debe ser mayor a 0.");
        }

        $cantidad = (int) $cantidad;

        $sensor_id = null;
        $peso_actual = null;
        $peso_minimo = null;
        $tara = null;
    }


    /*
     * PRODUCTO CON SENSOR
     *
     * La cantidad en unidades no se utiliza.
     * Un sensor solo puede estar asignado a un producto.
     */ else {

        $cantidad = null;

        if ($sensor_id === "" || $sensor_id === null) {
            die("Debés seleccionar un sensor.");
        }

        $sensor_id = (int) $sensor_id;

        if ($peso_minimo === "") {
            $peso_minimo = null;
        }

        $peso_actual = null;

        if ($tara === "" || $tara === null) {
            $tara = 0;
        }

        $tara = (float) $tara;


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

            die("El sensor seleccionado no pertenece a tu cuenta.");
        }

        $stmtSensor->close();


        /*
         * VERIFICAR QUE EL SENSOR NO ESTÉ ASIGNADO
         */

        $sqlSensorAsignado = "SELECT id, nombre
                              FROM productos
                              WHERE sensor_id = ?
                              AND es_sensor = 1
                              AND usuario_id = ?";

        $stmtSensorAsignado = $conexion->prepare($sqlSensorAsignado);

        if (!$stmtSensorAsignado) {
            die("Error al verificar la asignación del sensor: " . $conexion->error);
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

            die("Este sensor ya está asignado al producto \"" .
                htmlspecialchars($productoAsignado["nombre"]) .
                "\".");
        }

        $stmtSensorAsignado->close();
    }


    /*
 * FECHAS VACÍAS
 */

    if ($fecha_adquisicion === "") {
        header("Location: productos.php?error=fecha_adquisicion");
        exit;
    }

    if ($fecha_vencimiento === "") {
        $fecha_vencimiento = null;
    }


    /*
 * INSERTAR PRODUCTO
 */

    $sql = "INSERT INTO productos (
            usuario_id,
            nombre,
            categoria,
            cantidad,
            fecha_adquisicion,
            fecha_vencimiento,
            notas,
            es_sensor,
            sensor_id,
            peso_actual,
            peso_minimo,
            tara
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error al preparar la consulta: " . $conexion->error);
    }


    $stmt->bind_param(
        "ississsiiddd",
        $usuario_id,
        $nombre,
        $categoria,
        $cantidad,
        $fecha_adquisicion,
        $fecha_vencimiento,
        $notas,
        $es_sensor,
        $sensor_id,
        $peso_actual,
        $peso_minimo,
        $tara
    );

    if ($stmt->execute()) {

        // Si el producto fue restaurado desde el historial,
        // eliminar su registro del historial.
        if ($historial_id > 0) {

            $sqlEliminarHistorial = "DELETE FROM historial
                                 WHERE id = ?
                                 AND usuario_id = ?";

            $stmtEliminarHistorial =
                $conexion->prepare($sqlEliminarHistorial);

            $stmtEliminarHistorial->bind_param(
                "ii",
                $historial_id,
                $usuario_id
            );

            $stmtEliminarHistorial->execute();
        }

        header("Location: productos.php");
        exit;
    } else {

        die("Error al guardar el producto: " . $stmt->error);
    }
