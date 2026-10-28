<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Productos";

require_once "config/conexion.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$usuario_id = $_SESSION["usuario_id"];

$usuario_id = $_SESSION["usuario_id"];

// Obtener los sensores disponibles del usuario.
// Un sensor que ya está asignado a otro producto no aparece.
$sqlSensores = "SELECT s.id, s.nombre
                FROM sensores s
                WHERE s.usuario_id = ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM productos p
                    WHERE p.sensor_id = s.id
                      AND p.usuario_id = ?
                )
                ORDER BY s.id DESC";

$stmtSensores = $conexion->prepare($sqlSensores);

if (!$stmtSensores) {
    die("Error al preparar la consulta de sensores: " . $conexion->error);
}

$stmtSensores->bind_param(
    "ii",
    $usuario_id,
    $usuario_id
);

$stmtSensores->execute();

$resultadoSensores = $stmtSensores->get_result();

$sensoresDisponibles = [];

while ($sensor = $resultadoSensores->fetch_assoc()) {
    $sensoresDisponibles[] = $sensor;
}

$stmtSensores->close();


$historial_id = (int) ($_GET["restaurar"] ?? 0);

$productoRestaurar = null;

if ($historial_id > 0) {

    $sqlRestaurar = "SELECT *
                     FROM historial
                     WHERE id = ?
                     AND usuario_id = ?";

    $stmtRestaurar = $conexion->prepare($sqlRestaurar);
    $stmtRestaurar->bind_param(
        "ii",
        $historial_id,
        $usuario_id
    );

    $stmtRestaurar->execute();

    $productoRestaurar =
        $stmtRestaurar->get_result()->fetch_assoc();
}

$sql = "SELECT productos.*,
               sensores.unidad_peso
        FROM productos
        LEFT JOIN sensores
            ON productos.sensor_id = sensores.id
        WHERE productos.usuario_id = ?
        ORDER BY productos.fecha_creacion DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

// =========================================================
// ACCIONES DE PRODUCTOS
// =========================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $accion = $_POST["accion"] ?? "";
    $producto_id = (int) ($_POST["producto_id"] ?? 0);

    // -----------------------------------------------------
    // EDITAR PRODUCTO
    // -----------------------------------------------------

    if ($accion === "editar" && $producto_id > 0) {

        $nombreEditar = trim($_POST["nombre"] ?? "");
        $categoriaEditar = $_POST["categoria"] ?? "";

        $fechaAdquisicionEditar =
            $_POST["fecha_adquisicion"] ?? "";

        $fechaVencimientoEditar =
            $_POST["fecha_vencimiento"] ?? "";

        $notasEditar =
            trim($_POST["notas"] ?? "");

        $taraEditar = $_POST["tara"] ?? null;
        $sqlTipoProducto = "SELECT es_sensor
                    FROM productos
                    WHERE id = ?
                    AND usuario_id = ?";

        $stmtTipoProducto = $conexion->prepare($sqlTipoProducto);

        if (!$stmtTipoProducto) {
            die("Error al consultar el producto: " . $conexion->error);
        }

        $stmtTipoProducto->bind_param(
            "ii",
            $producto_id,
            $usuario_id
        );

        $stmtTipoProducto->execute();

        $resultadoTipoProducto = $stmtTipoProducto->get_result();

        if ($resultadoTipoProducto->num_rows === 0) {
            $stmtTipoProducto->close();
            die("Producto no encontrado.");
        }

        $productoExistente = $resultadoTipoProducto->fetch_assoc();

        $stmtTipoProducto->close();

        $esSensorEditar = (int) $productoExistente["es_sensor"];

        if ($esSensorEditar === 1) {

            if ($taraEditar === "" || $taraEditar === null) {
                $taraEditar = 0;
            }

            $taraEditar = (float) $taraEditar;
        } else {

            $taraEditar = null;
        }


        if ($fechaVencimientoEditar === "") {
            $fechaVencimientoEditar = null;
        }

        $categoriasValidas = [
            "alimentos",
            "limpieza",
            "higiene"
        ];

        if ($nombreEditar === "") {
            die("El nombre del producto es obligatorio.");
        }

        if (!in_array($categoriaEditar, $categoriasValidas, true)) {
            die("Categoría no válida.");
        }

        $sqlEditar = "UPDATE productos
            SET nombre = ?,
                categoria = ?,
                fecha_adquisicion = ?,
                fecha_vencimiento = ?,
                notas = ?,
                tara = ?
            WHERE id = ?
            AND usuario_id = ?";

        $stmtEditar = $conexion->prepare($sqlEditar);

        if (!$stmtEditar) {
            die("Error al preparar la edición: " . $conexion->error);
        }

        $stmtEditar->bind_param(
            "sssssdii",
            $nombreEditar,
            $categoriaEditar,
            $fechaAdquisicionEditar,
            $fechaVencimientoEditar,
            $notasEditar,
            $taraEditar,
            $producto_id,
            $usuario_id
        );

        $stmtEditar->execute();

        $stmtEditar->close();

        header("Location: productos.php");
        exit;
    }

    // -----------------------------------------------------
    // ELIMINAR PRODUCTO
    // -----------------------------------------------------

    if ($accion === "eliminar" && $producto_id > 0) {

        $sqlEliminar = "DELETE FROM productos
                        WHERE id = ?
                        AND usuario_id = ?";

        $stmtEliminar = $conexion->prepare($sqlEliminar);
        $stmtEliminar->bind_param("ii", $producto_id, $usuario_id);
        $stmtEliminar->execute();

        header("Location: productos.php");
        exit;
    }


    // -----------------------------------------------------
    // MODIFICAR STOCK
    // -----------------------------------------------------

    if ($accion === "sumar" || $accion === "restar") {

        $sqlProducto = "SELECT *
                        FROM productos
                        WHERE id = ?
                        AND usuario_id = ?";

        $stmtProducto = $conexion->prepare($sqlProducto);
        $stmtProducto->bind_param("ii", $producto_id, $usuario_id);
        $stmtProducto->execute();

        $productoActual = $stmtProducto->get_result()->fetch_assoc();


        if ($productoActual && !$productoActual["es_sensor"]) {

            $cantidadActual = (int) $productoActual["cantidad"];


            // SUMAR STOCK

            if ($accion === "sumar") {

                $nuevaCantidad = $cantidadActual + 1;

                $sqlActualizar = "UPDATE productos
                                  SET cantidad = ?
                                  WHERE id = ?
                                  AND usuario_id = ?";

                $stmtActualizar = $conexion->prepare($sqlActualizar);
                $stmtActualizar->bind_param(
                    "iii",
                    $nuevaCantidad,
                    $producto_id,
                    $usuario_id
                );

                $stmtActualizar->execute();
            }


            // RESTAR STOCK

            if ($accion === "restar") {

                if ($cantidadActual > 1) {

                    $nuevaCantidad = $cantidadActual - 1;

                    $sqlActualizar = "UPDATE productos
                                      SET cantidad = ?
                                      WHERE id = ?
                                      AND usuario_id = ?";

                    $stmtActualizar = $conexion->prepare($sqlActualizar);
                    $stmtActualizar->bind_param(
                        "iii",
                        $nuevaCantidad,
                        $producto_id,
                        $usuario_id
                    );

                    $stmtActualizar->execute();
                } elseif ($cantidadActual === 1) {

                    // -------------------------------------------------
                    // STOCK AGOTADO → HISTORIAL
                    // -------------------------------------------------

                    $conexion->begin_transaction();

                    try {

                        $sqlHistorial = "INSERT INTO historial
                                        (
                                            usuario_id,
                                            nombre_producto,
                                            categoria,
                                            motivo,
                                            fecha_agotado
                                        )
                                        VALUES (?, ?, ?, 'agotado', CURDATE())";

                        $stmtHistorial = $conexion->prepare($sqlHistorial);

                        $stmtHistorial->bind_param(
                            "iss",
                            $usuario_id,
                            $productoActual["nombre"],
                            $productoActual["categoria"]
                        );

                        $stmtHistorial->execute();


                        $sqlEliminar = "DELETE FROM productos
                                        WHERE id = ?
                                        AND usuario_id = ?";

                        $stmtEliminar = $conexion->prepare($sqlEliminar);

                        $stmtEliminar->bind_param(
                            "ii",
                            $producto_id,
                            $usuario_id
                        );

                        $stmtEliminar->execute();


                        $conexion->commit();
                    } catch (Exception $e) {

                        $conexion->rollback();
                    }
                }
            }
        }

        header("Location: productos.php");
        exit;
    }
}

?>

<main class="pantry-main">

    <!-- ENCABEZADO -->

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Productos
            </span>

            <h1>Productos</h1>

            <p class="text-secondary mb-0">
                Administrá los productos de tu hogar.
            </p>

        </div>

        <div>
            <button
                type="button"
                class="btn-pantry"
                data-bs-toggle="modal"
                data-bs-target="#modalAgregarProducto">

                <i class="bi bi-plus-lg me-1"></i>
                Agregar producto

            </button>
        </div>

    </div>


    <!-- FILTROS -->

    <div class="pantry-card p-3 mb-4">

        <div class="row g-3">

            <div class="col-md-6">

                <label
                    for="buscarProducto"
                    class="form-label">

                    Buscar producto

                </label>

                <input
                    type="text"
                    id="buscarProducto"
                    class="form-control"
                    placeholder="Ej. arroz, jabón, aceite...">

            </div>


            <div class="col-md-3">

                <label
                    for="filtroCategoria"
                    class="form-label">

                    Categoría

                </label>

                <select
                    id="filtroCategoria"
                    class="form-select">

                    <option value="">
                        Todas
                    </option>

                    <option value="alimentos">
                        Alimentos
                    </option>

                    <option value="limpieza">
                        Limpieza
                    </option>

                    <option value="higiene">
                        Higiene
                    </option>

                </select>

            </div>


            <div class="col-md-3">

                <label
                    for="filtroEstado"
                    class="form-label">

                    Estado

                </label>

                <select
                    id="filtroEstado"
                    class="form-select">

                    <option value="">
                        Todos
                    </option>

                    <option value="stock_normal">
                        Stock normal
                    </option>

                    <option value="stock_bajo">
                        Stock bajo
                    </option>

                    <option value="vencimiento_normal">
                        Vencimiento normal
                    </option>

                    <option value="proximo">
                        Próximo a vencer
                    </option>

                    <option value="vencido">
                        Vencido
                    </option>

                    <option value="sin_fecha">
                        Sin fecha de vencimiento
                    </option>

                </select>

            </div>

        </div>

    </div>


    <!-- PRODUCTOS -->

    <section>

        <div
            id="listaProductos"
            class="row g-4">

            <?php if ($resultado->num_rows > 0): ?>

                <?php while ($producto = $resultado->fetch_assoc()): ?>

                    <?php

                    if ($producto["es_sensor"]) {

                        if (
                            $producto["peso_actual"] !== null &&
                            $producto["peso_actual"] <= $producto["peso_minimo"]
                        ) {

                            $estado = "bajo";
                        } else {

                            $estado = "normal";
                        }
                    } else {

                        if ($producto["cantidad"] <= 1) {

                            $estado = "bajo";
                        } else {

                            $estado = "normal";
                        }
                    }

                    ?>


                    <?php

                    $estado_vencimiento = "sin_fecha";

                    if (!empty($producto["fecha_vencimiento"])) {

                        $hoy = new DateTime("today");
                        $vencimiento = new DateTime($producto["fecha_vencimiento"]);

                        if ($vencimiento <= $hoy) {

                            $estado_vencimiento = "vencido";
                        } else {

                            $diferencia = $hoy->diff($vencimiento);
                            $dias_restantes = (int) $diferencia->format("%r%a");

                            if ($dias_restantes <= 7) {

                                $estado_vencimiento = "proximo";
                            } else {

                                $estado_vencimiento = "normal";
                            }
                        }
                    }

                    ?>


                    <div
                        class="col-md-6 col-lg-4 producto-item"
                        data-nombre="<?= htmlspecialchars(strtolower($producto["nombre"])) ?>"
                        data-categoria="<?= htmlspecialchars($producto["categoria"]) ?>"
                        data-stock="<?= htmlspecialchars($estado) ?>"
                        data-vencimiento="<?= htmlspecialchars($estado_vencimiento) ?>">

                        <div class="pantry-card producto-card p-4 h-100 d-flex flex-column">


                            <!-- ENCABEZADO DE LA TARJETA -->

                            <div class="producto-encabezado">

                                <!-- INFORMACIÓN PRINCIPAL -->

                                <div class="producto-identificacion">

                                    <span class="producto-category">
                                        <?= htmlspecialchars($producto["categoria"]) ?>
                                    </span>

                                    <h2 class="producto-name">
                                        <?= htmlspecialchars($producto["nombre"]) ?>
                                    </h2>

                                </div>


                                <!-- ESTADOS -->

                                <div class="producto-estados">

                                    <?php if ($producto["es_sensor"]): ?>

                                        <span class="badge bg-success">
                                            Sensor
                                        </span>

                                    <?php endif; ?>


                                    <?php if ($estado === "bajo"): ?>

                                        <span class="badge bg-warning text-dark">
                                            Stock bajo
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">
                                            Stock normal
                                        </span>

                                    <?php endif; ?>


                                    <?php if ($estado_vencimiento === "vencido"): ?>

                                        <span class="badge bg-danger">
                                            Vencido
                                        </span>

                                    <?php elseif ($estado_vencimiento === "proximo"): ?>

                                        <span class="badge bg-warning text-dark">
                                            Próximo a vencer
                                        </span>

                                    <?php elseif ($estado_vencimiento === "normal"): ?>

                                        <span class="badge bg-success">
                                            Vencimiento normal
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                            <!-- INFORMACIÓN DEL PRODUCTO -->

                            <div class="producto-datos">

                                <?php if ($producto["es_sensor"]): ?>

                                    <?php if ($producto["peso_actual"] !== null): ?>

                                        <?php
                                        $pesoActual = (float) $producto["peso_actual"];

                                        if ($producto["unidad_peso"] === "kg") {
                                            $pesoActual = $pesoActual / 1000;

                                            $pesoActualMostrar = number_format(
                                                $pesoActual,
                                                2,
                                                ",",
                                                "."
                                            ) . " kg";
                                        } else {
                                            $pesoActualMostrar = number_format(
                                                $pesoActual,
                                                0,
                                                ",",
                                                "."
                                            ) . " g";
                                        }
                                        ?>

                                        <p class="mb-2">
                                            <strong>Peso actual:</strong>
                                            <?= $pesoActualMostrar ?>
                                        </p>

                                    <?php else: ?>

                                        <p class="mb-2">
                                            <strong>Peso actual:</strong>
                                            Sin medición
                                        </p>

                                    <?php endif; ?>


                                    <?php if ($producto["peso_minimo"] !== null): ?>

                                        <?php
                                        $pesoMinimo = (float) $producto["peso_minimo"];

                                        if ($producto["unidad_peso"] === "kg") {
                                            $pesoMinimo = $pesoMinimo / 1000;

                                            $pesoMinimoMostrar = number_format(
                                                $pesoMinimo,
                                                2,
                                                ",",
                                                "."
                                            ) . " kg";
                                        } else {
                                            $pesoMinimoMostrar = number_format(
                                                $pesoMinimo,
                                                0,
                                                ",",
                                                "."
                                            ) . " g";
                                        }
                                        ?>

                                        <p class="mb-2">
                                            <strong>Mínimo:</strong>
                                            <?= $pesoMinimoMostrar ?>
                                        </p>

                                    <?php else: ?>

                                        <p class="mb-2">
                                            <strong>Mínimo:</strong>
                                            -
                                        </p>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <p class="mb-2">
                                        <strong>Cantidad:</strong>
                                        <?= htmlspecialchars($producto["cantidad"]) ?> unidad(es)
                                    </p>

                                <?php endif; ?>

                                <?php if (!empty($producto["fecha_adquisicion"])): ?>

                                    <p class="mb-2">
                                        <strong>Adquirido:</strong>
                                        <?= date("d/m/Y", strtotime($producto["fecha_adquisicion"])) ?>
                                    </p>

                                <?php endif; ?>


                                <?php if (!empty($producto["fecha_vencimiento"])): ?>

                                    <p class="mb-2">
                                        <strong>Vencimiento:</strong>
                                        <?= date("d/m/Y", strtotime($producto["fecha_vencimiento"])) ?>
                                    </p>

                                <?php else: ?>

                                    <p class="mb-2 producto-dato-vacio">
                                        <strong>Vencimiento:</strong>

                                    </p>

                                <?php endif; ?>


                                <?php if (!empty($producto["notas"])): ?>

                                    <p class="mb-2">
                                        <strong>Nota:</strong>
                                        <?= htmlspecialchars($producto["notas"]) ?>
                                    </p>

                                <?php else: ?>

                                    <p class="mb-2 producto-dato-vacio">
                                        <strong>Nota:</strong>

                                    </p>

                                <?php endif; ?>

                            </div>


                            <!-- ACCIONES -->

                            <div class="producto-acciones d-flex align-items-center justify-content-between mt-4">

                                <!-- CANTIDAD: SOLO PRODUCTOS SIN SENSOR -->

                                <?php if (!$producto["es_sensor"]): ?>

                                    <div class="d-flex align-items-center gap-2">

                                        <span class="text-secondary me-1">
                                            Cantidad:
                                        </span>

                                        <!-- RESTAR -->

                                        <form
                                            method="POST"
                                            class="m-0">

                                            <input
                                                type="hidden"
                                                name="accion"
                                                value="restar">

                                            <input
                                                type="hidden"
                                                name="producto_id"
                                                value="<?= $producto["id"] ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-secondary rounded-2 px-2"
                                                aria-label="Restar una unidad">

                                                −

                                            </button>

                                        </form>


                                        <!-- CANTIDAD ACTUAL -->

                                        <span class="fw-semibold">

                                            <?= htmlspecialchars($producto["cantidad"]) ?>

                                        </span>


                                        <!-- SUMAR -->

                                        <form
                                            method="POST"
                                            class="m-0">

                                            <input
                                                type="hidden"
                                                name="accion"
                                                value="sumar">

                                            <input
                                                type="hidden"
                                                name="producto_id"
                                                value="<?= $producto["id"] ?>">

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-secondary rounded-2 px-2"
                                                aria-label="Agregar una unidad">

                                                +

                                            </button>

                                        </form>

                                    </div>

                                <?php else: ?>

                                    <div></div>

                                <?php endif; ?>


                                <!-- EDITAR Y ELIMINAR -->

                                <div class="d-flex flex-column gap-2">

                                    <!-- EDITAR -->

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditarProducto"
                                        data-producto-id="<?= $producto["id"] ?>"
                                        data-producto-nombre="<?= htmlspecialchars($producto["nombre"], ENT_QUOTES) ?>"
                                        data-producto-categoria="<?= htmlspecialchars($producto["categoria"], ENT_QUOTES) ?>"
                                        data-producto-fecha-adquisicion="<?= htmlspecialchars($producto["fecha_adquisicion"] ?? "", ENT_QUOTES) ?>"
                                        data-producto-fecha-vencimiento="<?= htmlspecialchars($producto["fecha_vencimiento"] ?? "", ENT_QUOTES) ?>"
                                        data-producto-notas="<?= htmlspecialchars($producto["notas"] ?? "", ENT_QUOTES) ?>"
                                        data-producto-es-sensor="<?= $producto["es_sensor"] ?>"
                                        data-producto-tara="<?= htmlspecialchars($producto["tara"] ?? "0", ENT_QUOTES) ?>"
                                        <i class="bi bi-pencil me-1"></i>
                                        Editar

                                    </button>


                                    <!-- ELIMINAR -->

                                    <form
                                        method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('¿Querés eliminar este producto? Esta acción no lo enviará al historial.');">

                                        <input
                                            type="hidden"
                                            name="accion"
                                            value="eliminar">

                                        <input
                                            type="hidden"
                                            name="producto_id"
                                            value="<?= $producto["id"] ?>">

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-2">

                                            <i class="bi bi-trash me-1"></i>
                                            Eliminar

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="pantry-card p-5 text-center">

                        <i class="bi bi-box-seam fs-1 text-secondary"></i>

                        <h2 class="h5 mt-3">
                            Todavía no hay productos
                        </h2>

                        <p class="text-secondary mb-0">
                            Agregá tu primer producto para comenzar.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<!-- =========================================================
     MODAL — EDITAR PRODUCTO
     ========================================================= -->

<div
    class="modal fade"
    id="modalEditarProducto"
    tabindex="-1"
    aria-labelledby="modalEditarProductoLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0">

            <div class="modal-header">

                <div>

                    <span class="pantry-eyebrow">
                        Editar registro
                    </span>

                    <h2
                        class="modal-title h4"
                        id="modalEditarProductoLabel">

                        Editar producto

                    </h2>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>


            <form method="POST">

                <input
                    type="hidden"
                    name="accion"
                    value="editar">

                <input
                    type="hidden"
                    id="editarProductoId"
                    name="producto_id">


                <div class="modal-body">

                    <!-- NOMBRE -->

                    <div class="mb-3">

                        <label
                            for="editarProductoNombre"
                            class="form-label">

                            Nombre del producto

                        </label>

                        <input
                            type="text"
                            id="editarProductoNombre"
                            name="nombre"
                            class="form-control"
                            required>

                    </div>


                    <!-- CATEGORÍA -->

                    <div class="mb-3">

                        <label
                            for="editarProductoCategoria"
                            class="form-label">

                            Categoría

                        </label>

                        <select
                            id="editarProductoCategoria"
                            name="categoria"
                            class="form-select"
                            required>

                            <option value="alimentos">
                                Alimentos
                            </option>

                            <option value="limpieza">
                                Limpieza
                            </option>

                            <option value="higiene">
                                Higiene
                            </option>

                        </select>

                    </div>

                    <!-- FECHA DE ADQUISICIÓN -->

                    <div class="mb-3">

                        <label
                            for="editarProductoFechaAdquisicion"
                            class="form-label">

                            Fecha de adquisición

                        </label>

                        <input
                            type="date"
                            id="editarProductoFechaAdquisicion"
                            name="fecha_adquisicion"
                            class="form-control"
                            required>

                    </div>


                    <!-- FECHA DE VENCIMIENTO -->

                    <div class="mb-2">

                        <label
                            for="editarProductoFechaVencimiento"
                            class="form-label mb-1">

                            Fecha de vencimiento

                        </label>

                        <input
                            type="date"
                            id="editarProductoFechaVencimiento"
                            name="fecha_vencimiento"
                            class="form-control">

                    </div>

                    <!-- TARA -->

                    <div
                        class="mb-3 d-none"
                        id="bloqueEditarTara">

                        <label
                            for="editarProductoTara"
                            class="form-label">

                            Tara del recipiente (g)

                        </label>

                        <input
                            type="number"
                            id="editarProductoTara"
                            name="tara"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="0">

                        <div class="form-text">
                            Peso del recipiente vacío.
                        </div>

                    </div>

                    <!-- NOTAS -->

                    <div class="mb-0">

                        <label
                            for="editarProductoNotas"
                            class="form-label mb-1">

                            Notas
                            <span class="fw-normal">(opcional)</span>

                        </label>

                        <textarea
                            id="editarProductoNotas"
                            name="notas"
                            class="form-control"
                            rows="2"
                            placeholder="Información adicional..."></textarea>

                    </div>


                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-pantry-outline"
                        data-bs-dismiss="modal">

                        Cancelar

                    </button>

                    <button
                        type="submit"
                        class="btn-pantry">

                        Guardar cambios

                    </button>

                </div>

            </form>


        </div>

    </div>

</div>

<!-- =========================================================
     MODAL — AGREGAR PRODUCTO
     ========================================================= -->

<div
    class="modal fade"
    id="modalAgregarProducto"
    tabindex="-1"
    aria-labelledby="modalAgregarProductoLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0">

            <div class="modal-header">

                <div>

                    <span class="pantry-eyebrow">
                        Nuevo registro
                    </span>

                    <h2
                        class="modal-title h4"
                        id="modalAgregarProductoLabel"
                        onclick="alert('EL MODAL RECIBE EL CLIC')">

                        Agregar producto

                    </h2>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>


            <form
                id="formAgregarProducto"
                action="/PANTRY/guardar_producto.php"
                method="POST">
                <input
                    type="hidden"
                    id="productoHistorialId"
                    name="historial_id"
                    value="<?= $historial_id ?>">

                <div class="modal-body">


                    <!-- NOMBRE -->

                    <div class="mb-3">

                        <label
                            for="productoNombre"
                            class="form-label">

                            Nombre del producto

                        </label>

                        <input
                            type="text"
                            id="productoNombre"
                            name="nombre"
                            class="form-control"
                            placeholder="Ej. Arroz 1 kg"
                            value="<?= htmlspecialchars($productoRestaurar["nombre_producto"] ?? "") ?>"
                            required>
                    </div>


                    <!-- CATEGORÍA -->

                    <div class="mb-3">

                        <label
                            for="productoCategoria"
                            class="form-label">

                            Categoría

                        </label>

                        <select
                            id="productoCategoria"
                            class="form-select"
                            name="categoria"
                            required>

                            <option
                                value="alimentos"
                                <?= (($productoRestaurar["categoria"] ?? "") === "alimentos") ? "selected" : "" ?>>
                                Alimentos
                            </option>

                            <option
                                value="limpieza"
                                <?= (($productoRestaurar["categoria"] ?? "") === "limpieza") ? "selected" : "" ?>>
                                Limpieza
                            </option>

                            <option
                                value="higiene"
                                <?= (($productoRestaurar["categoria"] ?? "") === "higiene") ? "selected" : "" ?>>
                                Higiene
                            </option>

                        </select>

                    </div>


                    <!-- CANTIDAD -->

                    <div
                        id="bloqueCantidad"
                        class="mb-3">

                        <label
                            for="productoCantidad"
                            class="form-label">

                            Cantidad

                        </label>

                        <input
                            type="number"
                            id="productoCantidad"
                            class="form-control"
                            name="cantidad"
                            min="1"
                            value="1"
                            required>

                        <div class="form-text">
                            Para productos normales, la cantidad se registra en unidades.
                        </div>

                    </div>


                    <!-- FECHAS -->

                    <div class="row g-3 mb-3">

                        <div class="col-md-6">

                            <label
                                for="productoFechaAdquisicion"
                                class="form-label">

                                Fecha de adquisición

                            </label>

                            <input
                                type="date"
                                id="productoFechaAdquisicion"
                                class="form-control"
                                name="fecha_adquisicion"
                                required
                                oninvalid="this.setCustomValidity('Para un mejor registro de los productos, ingresá una fecha de adquisición.')"
                                oninput="this.setCustomValidity('')">
                        </div>


                        <div class="col-md-6">

                            <label
                                for="productoFechaVencimiento"
                                class="form-label">

                                Fecha de vencimiento

                            </label>

                            <input
                                type="date"
                                id="productoFechaVencimiento"
                                class="form-control"
                                name="fecha_vencimiento">

                        </div>

                    </div>


                    <!-- SENSOR -->

                    <div class="form-check mb-3">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="productoUsaSensor"
                            name="es_sensor">

                        <label
                            class="form-check-label"
                            for="productoUsaSensor">

                            Este producto utiliza un sensor de peso

                        </label>

                    </div>



                    <small
                        id="mensajeSensorSolido"
                        class="text-secondary"
                        style="display: none; margin-top: -12px; margin-bottom: 15px;">

                        Los sensores de peso solo pueden utilizarse con productos sólidos.

                    </small>


                    <!-- CONFIGURACIÓN SENSOR -->

                    <div
                        id="bloqueSensor"
                        class="d-none p-3 rounded-3 mb-3"
                        style="background: var(--green-pale);">

                        <div class="mb-3">

                            <label
                                for="productoSensorId"
                                class="form-label">

                                Sensor

                            </label>

                            <select
                                id="productoSensorId"
                                name="sensor_id"
                                class="form-select">

                                <option value="">
                                    Seleccionar sensor
                                </option>

                            </select>



                        </div>


                        <div>

                            <label
                                for="productoPesoMinimo"
                                class="form-label">

                                Peso mínimo de alerta (g)

                            </label>

                            <input
                                type="number"
                                id="productoPesoMinimo"
                                class="form-control"
                                name="peso_minimo"
                                min="1"
                                value="200">

                            <div class="mb-3">

                                <label
                                    for="productoTara"
                                    class="form-label">

                                    Tara del recipiente (g)

                                </label>

                                <input
                                    type="number"
                                    id="productoTara"
                                    class="form-control"
                                    name="tara"
                                    min="0"
                                    step="0.01"
                                    value="0">

                                <div class="form-text">
                                    Ingresá el peso del recipiente vacío.
                                </div>

                            </div>
                        </div>

                    </div>


                    <!-- NOTAS -->

                    <div class="mb-2">

                        <label
                            for="productoNotas"
                            class="form-label">

                            Notas
                            <span class="fw-normal">
                                (opcional)
                            </span>

                        </label>

                        <textarea
                            id="productoNotas"
                            class="form-control"
                            name="notas"
                            rows="3"
                            placeholder="Información adicional..."></textarea>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-pantry-outline"
                        data-bs-dismiss="modal">

                        Cancelar

                    </button>

                    <button
                        type="submit"
                        class="btn-pantry">


                        Guardar producto

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
if ($historial_id > 0 && $productoRestaurar): ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const modalElemento =
                document.getElementById("modalAgregarProducto");

            if (modalElemento) {

                const modal =
                    new bootstrap.Modal(modalElemento);

                modal.show();

            }

        });
    </script>

<?php endif; ?>

<script>
    window.sensoresDisponibles =
        <?= json_encode(
            $sensoresDisponibles,
            JSON_UNESCAPED_UNICODE
        ); ?>;
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const modalEditar =
            document.getElementById("modalEditarProducto");

        if (!modalEditar) {
            return;
        }

        modalEditar.addEventListener("show.bs.modal", function(event) {

            const boton =
                event.relatedTarget;

            const productoId =
                boton.getAttribute("data-producto-id");

            const productoNombre =
                boton.getAttribute("data-producto-nombre");

            const productoCategoria =
                boton.getAttribute("data-producto-categoria");

            const productoFechaAdquisicion =
                boton.getAttribute("data-producto-fecha-adquisicion");

            const productoFechaVencimiento =
                boton.getAttribute("data-producto-fecha-vencimiento");

            const productoNotas =
                boton.getAttribute("data-producto-notas");

            const productoEsSensor =
                boton.getAttribute("data-producto-es-sensor");

            const productoTara =
                boton.getAttribute("data-producto-tara");

            document.getElementById("editarProductoId").value =
                productoId;

            document.getElementById("editarProductoNombre").value =
                productoNombre;

            document.getElementById("editarProductoCategoria").value =
                productoCategoria;
            document.getElementById("editarProductoFechaAdquisicion").value =
                productoFechaAdquisicion;

            document.getElementById("editarProductoFechaVencimiento").value =
                productoFechaVencimiento;

            document.getElementById("editarProductoNotas").value =
                productoNotas;

            const bloqueEditarTara =
                document.getElementById("bloqueEditarTara");

            const editarProductoTara =
                document.getElementById("editarProductoTara");

            if (productoEsSensor === "1") {

                bloqueEditarTara.classList.remove("d-none");

                editarProductoTara.value =
                    productoTara || "0";

            } else {

                bloqueEditarTara.classList.add("d-none");

                editarProductoTara.value = "0";
            }

        });

    });
</script>

<?php
require_once "includes/footer.php";
