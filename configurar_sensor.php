<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sensor_id = $_GET["id"] ?? "";

if ($sensor_id === "" || !is_numeric($sensor_id)) {
    die("Sensor no válido.");
}

$sensor_id = (int) $sensor_id;


/*
 * OBTENER SENSOR
 */

$sqlSensor = "SELECT
                  id,
                  nombre,
                  identificador,
                  estado,
                  ultima_medicion,
                  fecha_ultima_medicion,
                  unidad_peso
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
  * OBTENER PRODUCTO ASOCIADO
  */

$sqlProducto = "SELECT
                     id,
                     nombre,
                     categoria,
                     peso_actual,
                     peso_minimo,
                     tara
                 FROM productos
                 WHERE sensor_id = ?
                 AND usuario_id = ?
                 AND es_sensor = 1
                 LIMIT 1";

$stmtProducto = $conexion->prepare($sqlProducto);

if (!$stmtProducto) {
    die("Error al consultar el producto asociado: " . $conexion->error);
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

/*
 * OBTENER PRODUCTOS DISPONIBLES PARA ASOCIAR
 */

$sqlProductosDisponibles = "SELECT
                                id,
                                nombre,
                                categoria
                            FROM productos
                            WHERE usuario_id = ?
                            AND es_sensor = 0
                            AND sensor_id IS NULL
                            ORDER BY nombre ASC";

$stmtProductosDisponibles = $conexion->prepare($sqlProductosDisponibles);

if (!$stmtProductosDisponibles) {
    die("Error al consultar los productos disponibles: " . $conexion->error);
}

$stmtProductosDisponibles->bind_param(
    "i",
    $usuario_id
);

$stmtProductosDisponibles->execute();

$resultadoProductosDisponibles = $stmtProductosDisponibles->get_result();

$stmtProductosDisponibles->close();


include "includes/header.php";
include "includes/sidebar.php";
?>

<main class="pantry-main">

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Sensores
            </span>

            <h1>
                Configurar sensor
            </h1>

            <p class="text-secondary mb-0">
                Administrá la configuración de este sensor.
            </p>

        </div>

    </div>


    <div class="config-seccion activa">

        <!-- INFORMACIÓN -->

        <div class="config-titulo">

            <h2>Información</h2>

            <p>
                Información general de este sensor.
            </p>

        </div>


        <div class="config-opcion">

            <div>

                <h3>Nombre del sensor</h3>

                <p>
                    <?= htmlspecialchars($sensor["nombre"]) ?>
                </p>

                <button
                    type="button"
                    class="config-button-secondary mt-2"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditarNombreSensor">
                    Editar nombre
                </button>

            </div>

        </div>


        <div class="config-opcion">

            <div>

                <h3>Identificador</h3>

                <p>
                    <?= htmlspecialchars($sensor["identificador"]) ?>
                </p>

            </div>

        </div>

        <div class="config-opcion sensor-ultima-comunicacion">

            <div>

                <h3>Última comunicación</h3>

                <p>

                    <?php if ($sensor["fecha_ultima_medicion"] !== null): ?>

                        <?= date(
                            "d/m/Y H:i",
                            strtotime($sensor["fecha_ultima_medicion"])
                        ) ?>

                    <?php else: ?>

                        Sin comunicación registrada

                    <?php endif; ?>

                </p>

            </div>

        </div>


        <!-- PRODUCTO ASOCIADO -->

        <div class="config-titulo">

            <h2>Producto asociado</h2>

            <p>
                Producto que utiliza este sensor.
            </p>

        </div>


        <?php if ($producto): ?>

            <div class="config-opcion">

                <div>

                    <h3>Producto</h3>

                    <p>
                        <?= htmlspecialchars($producto["nombre"]) ?>
                    </p>

                </div>

            </div>


            <div class="config-opcion">

                <div>

                    <h3>Categoría</h3>

                    <p>
                        <?= htmlspecialchars($producto["categoria"]) ?>
                    </p>

                </div>

            </div>

            <div class="config-opcion">

                <div>

                    <h3>Tara del recipiente</h3>

                    <p>
                        <?= number_format(
                            (float)($producto["tara"] ?? 0),
                            0,
                            ",",
                            "."
                        ) ?> g
                    </p>

                </div>

            </div>

            <div class="config-opcion sensor-ultima-opcion-producto">

                <div>

                    <h3>Acciones</h3>

                    <div class="d-flex gap-2 mt-2">

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCambiarProducto">
                            Cambiar producto
                        </button>

                        <form
                            action="desvincular_producto_sensor.php"
                            method="POST"
                            class="d-inline">

                            <input
                                type="hidden"
                                name="sensor_id"
                                value="<?= $sensor["id"] ?>">

                            <button
                                type="submit"
                                class="config-button-secondary">

                                Desvincular producto

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php else: ?>

            <div class="config-opcion sensor-ultima-opcion-producto">

                <div>

                    <h3>Sin producto asociado</h3>

                    <p>
                        Este sensor todavía no está asociado a ningún producto.
                    </p>

                    <button
                        type="button"
                        class="config-button-secondary mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalAsociarProducto">
                        Asociar producto
                    </button>

                </div>

            </div>

        <?php endif; ?>


        <!-- CONTROL DE PESO -->

        <div class="config-titulo sensor-control-peso">

            <h2>Control de peso</h2>

            <p>
                Configurá cómo se mostrará y controlará el peso de este producto.
            </p>

        </div>


        <div class="config-opcion">

            <div>

                <h3>Peso actual</h3>

                <p>

                    <?php if ($producto && $producto["peso_actual"] !== null): ?>

                        <?php
                        $peso_actual = (float) $producto["peso_actual"];

                        if ($sensor["unidad_peso"] === "kg") {

                            $peso_mostrado = $peso_actual / 1000;

                            echo number_format(
                                $peso_mostrado,
                                2,
                                ",",
                                "."
                            ) . " kg";
                        } else {

                            echo number_format(
                                $peso_actual,
                                0,
                                ",",
                                "."
                            ) . " g";
                        }
                        ?>

                    <?php else: ?>

                        Sin medición

                    <?php endif; ?>

                </p>

            </div>

        </div>


        <div class="config-opcion">

            <div>

                <h3>Peso mínimo</h3>

                <p>
                    Peso a partir del cual Shelv considerará que el stock está bajo.
                </p>


                <form
                    action="guardar_peso_minimo.php"
                    method="POST"
                    class="mt-2">

                    <input
                        type="hidden"
                        name="sensor_id"
                        value="<?= $sensor["id"] ?>">

                    <?php

                    $peso_minimo_formulario = "";

                    if ($producto && $producto["peso_minimo"] !== null) {

                        $peso_minimo_actual = (float) $producto["peso_minimo"];

                        if ($sensor["unidad_peso"] === "kg") {

                            $peso_minimo_formulario =
                                $peso_minimo_actual / 1000;
                        } else {

                            $peso_minimo_formulario =
                                $peso_minimo_actual;
                        }
                    }

                    ?>

                    <input
                        type="number"
                        name="peso_minimo"
                        class="form-control"
                        value="<?= htmlspecialchars($peso_minimo_formulario) ?>"
                        min="0"
                        step="<?= $sensor["unidad_peso"] === "kg" ? "0.01" : "1" ?>"
                        placeholder="<?= $sensor["unidad_peso"] === "kg" ? "Ej: 0,50" : "Ej: 500" ?>"
                        style="max-width: 220px;">

                    <small class="text-secondary d-block mt-1">

                        <?= $sensor["unidad_peso"] === "kg"
                            ? "Ingresá el peso mínimo en kilogramos."
                            : "Ingresá el peso mínimo en gramos." ?>

                    </small>


                    <button
                        type="submit"
                        class="config-button-secondary mt-2">

                        Guardar peso mínimo

                    </button>

                </form>

            </div>

        </div>


        <div class="config-opcion">

            <div>

                <h3>Unidad de peso</h3>

                <p>
                    Elegí cómo querés visualizar los pesos.
                </p>

                <form
                    action="guardar_configuracion_sensor.php"
                    method="POST"
                    class="mt-2">

                    <input
                        type="hidden"
                        name="sensor_id"
                        value="<?= $sensor["id"] ?>">

                    <select
                        name="unidad_peso"
                        class="form-select"
                        style="max-width: 220px;">

                        <option
                            value="g"
                            <?= $sensor["unidad_peso"] === "g" ? "selected" : "" ?>>
                            Gramos (g)
                        </option>

                        <option
                            value="kg"
                            <?= $sensor["unidad_peso"] === "kg" ? "selected" : "" ?>>
                            Kilogramos (kg)
                        </option>

                    </select>

                    <button
                        type="submit"
                        class="config-button-secondary mt-2">
                        Guardar unidad
                    </button>

                </form>

            </div>

        </div>

    </div>

    <!-- MODAL ASOCIAR PRODUCTO -->

    <div
        class="modal fade"
        id="modalAsociarProducto"
        tabindex="-1"
        aria-labelledby="modalAsociarProductoLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <div>
                        <h5
                            class="modal-title"
                            id="modalAsociarProductoLabel">
                            Asociar producto
                        </h5>

                        <p class="text-secondary mb-0 mt-1">
                            Seleccioná el producto que querés vincular con este sensor.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                    </button>

                </div>

                <form
                    action="guardar_asociacion_sensor.php"
                    method="POST">

                    <div class="modal-body">

                        <input
                            type="hidden"
                            name="sensor_id"
                            value="<?= $sensor["id"] ?>">

                        <?php if ($resultadoProductosDisponibles->num_rows > 0): ?>

                            <label
                                for="producto_id"
                                class="form-label">
                                Producto
                            </label>

                            <select
                                name="producto_id"
                                id="producto_id"
                                class="form-select"
                                required>

                                <option value="" selected disabled>
                                    Seleccioná un producto
                                </option>

                                <?php while ($productoDisponible = $resultadoProductosDisponibles->fetch_assoc()): ?>

                                    <option
                                        value="<?= $productoDisponible["id"] ?>">

                                        <?= htmlspecialchars($productoDisponible["nombre"]) ?>
                                        —
                                        <?= htmlspecialchars(ucfirst($productoDisponible["categoria"])) ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                            <small class="text-secondary d-block mt-2">
                                Al asociarlo, este producto comenzará a utilizar el peso medido por el sensor.
                            </small>

                        <?php else: ?>

                            <div class="text-secondary">
                                No hay productos disponibles para asociar a este sensor.
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <?php if ($resultadoProductosDisponibles->num_rows > 0): ?>

                            <button
                                type="submit"
                                class="config-button-secondary">
                                Asociar producto
                            </button>

                        <?php endif; ?>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- MODAL CAMBIAR PRODUCTO -->

    <div
        class="modal fade"
        id="modalCambiarProducto"
        tabindex="-1"
        aria-labelledby="modalCambiarProductoLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <div>
                        <h5
                            class="modal-title"
                            id="modalCambiarProductoLabel">
                            Cambiar producto
                        </h5>

                        <p class="text-secondary mb-0 mt-1">
                            Seleccioná el nuevo producto que querés vincular con este sensor.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                    </button>

                </div>

                <form
                    action="cambiar_producto_sensor.php"
                    method="POST">

                    <div class="modal-body">

                        <input
                            type="hidden"
                            name="sensor_id"
                            value="<?= $sensor["id"] ?>">

                        <input
                            type="hidden"
                            name="producto_actual_id"
                            value="<?= $producto["id"] ?>">

                        <label
                            for="nuevo_producto_id"
                            class="form-label">
                            Nuevo producto
                        </label>

                        <select
                            name="nuevo_producto_id"
                            id="nuevo_producto_id"
                            class="form-select"
                            required>

                            <option value="" selected disabled>
                                Seleccioná un producto
                            </option>

                            <?php
                            /*
                         * OBTENER PRODUCTOS DISPONIBLES
                         */

                            $sqlProductosCambio = "SELECT
                                                    id,
                                                    nombre,
                                                    categoria
                                                FROM productos
                                                WHERE usuario_id = ?
                                                AND es_sensor = 0
                                                AND sensor_id IS NULL
                                                AND id != ?
                                                ORDER BY nombre ASC";

                            $stmtProductosCambio = $conexion->prepare($sqlProductosCambio);

                            if (!$stmtProductosCambio) {
                                die("Error al consultar los productos: " . $conexion->error);
                            }

                            $stmtProductosCambio->bind_param(
                                "ii",
                                $usuario_id,
                                $producto["id"]
                            );

                            $stmtProductosCambio->execute();

                            $resultadoProductosCambio = $stmtProductosCambio->get_result();

                            while ($productoCambio = $resultadoProductosCambio->fetch_assoc()):
                            ?>

                                <option
                                    value="<?= $productoCambio["id"] ?>">

                                    <?= htmlspecialchars($productoCambio["nombre"]) ?>
                                    —
                                    <?= htmlspecialchars(ucfirst($productoCambio["categoria"])) ?>

                                </option>

                            <?php endwhile;

                            $stmtProductosCambio->close();
                            ?>

                        </select>

                        <small class="text-secondary d-block mt-2">
                            Los sensores de peso solo pueden utilizarse con productos sólidos.
                        </small>

                        <small class="text-secondary d-block mt-1">
                            El producto actual dejará de utilizar este sensor.
                        </small>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="config-button-secondary">
                            Cambiar producto
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- MODAL EDITAR NOMBRE DEL SENSOR -->

    <div
        class="modal fade"
        id="modalEditarNombreSensor"
        tabindex="-1"
        aria-labelledby="modalEditarNombreSensorLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <div>

                        <h5
                            class="modal-title"
                            id="modalEditarNombreSensorLabel">
                            Cambiar nombre del sensor
                        </h5>

                        <p class="text-secondary mb-0 mt-1">
                            Elegí un nombre para identificar fácilmente este sensor.
                        </p>

                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                    </button>

                </div>

                <form
                    action="guardar_nombre_sensor.php"
                    method="POST">

                    <div class="modal-body">

                        <input
                            type="hidden"
                            name="sensor_id"
                            value="<?= $sensor["id"] ?>">

                        <label
                            for="nombre_sensor"
                            class="form-label">
                            Nombre del sensor
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            id="nombre_sensor"
                            class="form-control"
                            value="<?= htmlspecialchars($sensor["nombre"]) ?>"
                            maxlength="100"
                            required>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="config-button-secondary">
                            Guardar nombre
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</main>

<?php
include "includes/footer.php";
?>