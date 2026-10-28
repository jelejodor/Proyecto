<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = 'Inicio';

require_once 'config/conexion.php';

$usuario_id = $_SESSION["usuario_id"];

$sqlCategorias = "SELECT categoria, COUNT(*) AS total
                  FROM productos
                  WHERE usuario_id = ?
                  GROUP BY categoria";

$stmtCategorias = $conexion->prepare($sqlCategorias);
$stmtCategorias->bind_param("i", $usuario_id);
$stmtCategorias->execute();

$resultadoCategorias = $stmtCategorias->get_result();

$categorias = [
    "alimentos" => 0,
    "limpieza" => 0,
    "higiene" => 0
];

while ($fila = $resultadoCategorias->fetch_assoc()) {
    $categorias[$fila["categoria"]] = (int) $fila["total"];
}


$sqlNotas = "SELECT COUNT(*) AS total
             FROM notas
             WHERE usuario_id = ?";

$stmtNotas = $conexion->prepare($sqlNotas);
$stmtNotas->bind_param("i", $usuario_id);
$stmtNotas->execute();

$resultadoNotas = $stmtNotas->get_result();

$totalNotas = (int) $resultadoNotas->fetch_assoc()["total"];


/*
 * ÚLTIMO SENSOR
 */

$sqlSensor = "SELECT
                  nombre,
                  ultima_medicion,
                  fecha_ultima_medicion,
                  unidad_peso
              FROM sensores
              WHERE usuario_id = ?
              ORDER BY
                  fecha_ultima_medicion IS NULL,
                  fecha_ultima_medicion DESC
              LIMIT 1";

$stmtSensor = $conexion->prepare($sqlSensor);

$stmtSensor->bind_param(
    "i",
    $usuario_id
);

$stmtSensor->execute();

$resultadoSensor = $stmtSensor->get_result();

$sensorDashboard = $resultadoSensor->fetch_assoc();



$stmtSensor->close();


/*
 * ALERTAS
 */

$alertasVencidos = 0;
$alertasProximos = 0;
$alertasStock = 0;


$sqlAlertas = "SELECT *
               FROM productos
               WHERE usuario_id = ?";

$stmtAlertas = $conexion->prepare($sqlAlertas);

$stmtAlertas->bind_param(
    "i",
    $usuario_id
);

$stmtAlertas->execute();

$resultadoAlertas = $stmtAlertas->get_result();

$hoy = new DateTime();


while ($producto = $resultadoAlertas->fetch_assoc()) {

    /* ALERTAS DE VENCIMIENTO */

    if (!empty($producto["fecha_vencimiento"])) {

        $fechaVencimiento = new DateTime(
            $producto["fecha_vencimiento"]
        );

        $diferencia = (int) $hoy
            ->diff($fechaVencimiento)
            ->format("%r%a");

        if ($diferencia <= 0) {

            $alertasVencidos++;
        } elseif ($diferencia <= 7) {

            $alertasProximos++;
        }
    }


    /* ALERTA DE STOCK BAJO */

    if ($producto["es_sensor"]) {

        if (
            $producto["peso_actual"] !== null &&
            $producto["peso_minimo"] !== null &&
            $producto["peso_actual"] <= $producto["peso_minimo"]
        ) {

            $alertasStock++;
        }
    } else {

        if (
            $producto["cantidad"] !== null &&
            $producto["cantidad"] <= 1
        ) {

            $alertasStock++;
        }
    }
}


require_once 'includes/header.php';
require_once 'includes/sidebar.php';

?>

<main class="pantry-main">

    <!-- =========================================================
       MOBILE HEADER
       ========================================================= -->

    <div class="pantry-topbar-mobile">

        <button
            type="button"
            id="btnOpenSidebar"
            aria-label="Abrir menú">

            <i class="bi bi-list fs-5"></i>

        </button>

        <span class="font-display fs-5">Pantry</span>

    </div>


    <!-- =========================================================
       PAGE HEADER
       ========================================================= -->

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Inicio
            </span>

            <h1>
                Buenos días, 👋
            </h1>

            <p class="text-secondary mb-0">
                Aquí tienes un resumen de tu hogar.
            </p>

        </div>

    </div>


    <!-- =========================================================
       STATISTICS
       ========================================================= -->

    <section class="mb-4">

        <div class="row g-4">

            <!-- ALIMENTOS -->

            <div class="col-md-4">

                <div class="pantry-card dashboard-category-card h-100 p-4">

                    <div class="dashboard-category-icon dashboard-category-green">

                        <span>🥫</span>

                    </div>

                    <div class="mt-3">

                        <span class="dashboard-category-label">
                            Alimentos
                        </span>

                        <div class="dashboard-category-number">
                            <?= $categorias["alimentos"] ?>
                        </div>

                        <p class="text-secondary small mb-0">
                            productos registrados
                        </p>

                    </div>

                </div>

            </div>


            <!-- LIMPIEZA -->

            <div class="col-md-4">

                <div class="pantry-card dashboard-category-card h-100 p-4">

                    <div class="dashboard-category-icon dashboard-category-blue">

                        <span>🧹</span>

                    </div>

                    <div class="mt-3">

                        <span class="dashboard-category-label">
                            Limpieza
                        </span>

                        <div class="dashboard-category-number">
                            <?= $categorias["limpieza"] ?>
                        </div>

                        <p class="text-secondary small mb-0">
                            productos registrados
                        </p>

                    </div>

                </div>

            </div>


            <!-- HIGIENE -->

            <div class="col-md-4">

                <div class="pantry-card dashboard-category-card h-100 p-4">

                    <div class="dashboard-category-icon dashboard-category-purple">

                        <span>🧴</span>

                    </div>

                    <div class="mt-3">

                        <span class="dashboard-category-label">
                            Higiene
                        </span>

                        <div class="dashboard-category-number">
                            <?= $categorias["higiene"] ?>
                        </div>

                        <p class="text-secondary small mb-0">
                            productos registrados
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- VER PRODUCTOS -->

        <div class="text-center mt-4">

            <a
                href="productos.php"
                class="btn-pantry-outline text-decoration-none mt-auto">

                <i class="bi bi-box-seam me-2"></i>

                Ver productos

            </a>

        </div>

    </section>


    <!-- =========================================================
       MAIN DASHBOARD
       ========================================================= -->

    <div class="row g-4">


        <!-- ALERTAS -->

        <div class="col-12">

            <div class="pantry-card p-4">

                <div class="d-flex justify-content-between align-items-start mb-4">

                    <div>

                        <span class="pantry-eyebrow">
                            Estado
                        </span>

                        <h2 class="h4 mb-1">
                            Alertas
                        </h2>

                        <p class="text-secondary small mb-0">
                            Revisa rápidamente si algo necesita atención.
                        </p>

                    </div>

                </div>


                <div class="row g-3">


                    <!-- VENCIDOS -->

                    <div class="col-md-4">

                        <div class="dashboard-alert-summary dashboard-alert-red">

                            <div class="dashboard-alert-icon">

                                <span>⚠️</span>

                            </div>

                            <div>

                                <div class="dashboard-alert-number">
                                    <?= $alertasVencidos ?>
                                </div>

                                <div class="dashboard-alert-label">
                                    Vencidos
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- PRÓXIMOS -->

                    <div class="col-md-4">

                        <div class="dashboard-alert-summary dashboard-alert-yellow">

                            <div class="dashboard-alert-icon">

                                <span>⏰</span>

                            </div>

                            <div>

                                <div class="dashboard-alert-number">
                                    <?= $alertasProximos ?>
                                </div>

                                <div class="dashboard-alert-label">
                                    Próximos a vencer
                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- STOCK -->

                    <div class="col-md-4">

                        <div class="dashboard-alert-summary dashboard-alert-orange">

                            <div class="dashboard-alert-icon">

                                <span>📦</span>

                            </div>

                            <div>

                                <div class="dashboard-alert-number">
                                    <?= $alertasStock ?>
                                </div>

                                <div class="dashboard-alert-label">
                                    Stock bajo
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="text-center mt-4">

                    <a
                        href="alertas.php"
                        class="btn-pantry-outline text-decoration-none mt-auto">

                        <i class="bi bi-bell me-2"></i>

                        Ver alertas

                    </a>

                </div>

            </div>

        </div>


        <!-- =========================================================
           NOTAS Y SENSOR
           ========================================================= -->

        <section class="mt-4">

            <div class="row g-4">


                <!-- NOTAS -->

                <div class="col-lg-6">

                    <div class="pantry-card dashboard-bottom-card h-100 p-4 d-flex flex-column">

                        <div class="dashboard-bottom-icon dashboard-notes-icon">

                            <span>📝</span>

                        </div>

                        <span class="pantry-eyebrow mt-3">
                            Organización
                        </span>

                        <h2 class="h4 mb-1">
                            Notas
                        </h2>

                        <p class="text-secondary mb-4">
                            Tienes <strong><?= $totalNotas ?> notas guardadas</strong>.
                        </p>

                        <a
                            href="notas.php"
                            class="btn-pantry-outline text-decoration-none mt-auto">

                            <i class="bi bi-sticky me-2"></i>

                            Ver notas

                        </a>

                    </div>

                </div>


                <!-- SENSOR -->

                <div class="col-lg-6">

                    <div class="pantry-card dashboard-bottom-card h-100 p-4 d-flex flex-column">

                        <div class="dashboard-bottom-icon dashboard-sensor-icon">

                            <span>⚖️</span>

                        </div>

                        <span class="pantry-eyebrow mt-3">
                            Última medición
                        </span>

                        <h5 class="mb-1">
                            <?= htmlspecialchars($sensorDashboard["nombre"] ?? "Sensor") ?>
                        </h5>


                        <p class="text-secondary mb-2">

                            Última comunicación:

                            <strong>

                                <?php if (
                                    $sensorDashboard &&
                                    $sensorDashboard["fecha_ultima_medicion"] !== null
                                ): ?>

                                    <?= htmlspecialchars(
                                        $sensorDashboard["fecha_ultima_medicion"]
                                    ) ?>

                                <?php else: ?>

                                    Nunca

                                <?php endif; ?>

                            </strong>

                        </p>


                        <p class="text-secondary mb-4">

                            Última medición:

                            <strong>

                                <?php if (
                                    $sensorDashboard &&
                                    $sensorDashboard["ultima_medicion"] !== null
                                ): ?>

                                    <?php
                                    $pesoActual = (float) $sensorDashboard["ultima_medicion"];

                                    if ($sensorDashboard["unidad_peso"] === "kg") {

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

                                    <?= $pesoActualMostrar ?>

                                <?php else: ?>

                                    Sin medición

                                <?php endif; ?>

                            </strong>

                        </p>


                        <a
                            href="sensores.php"
                            class="btn-pantry-outline text-decoration-none mt-auto">

                            <i class="bi bi-speedometer2 me-2"></i>

                            Ver sensores

                        </a>

                    </div>

                </div>

            </div>

        </section>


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

                <div
                    class="modal-content border-0"
                    style="border-radius: var(--radius-lg);">

                    <div class="modal-header">

                        <div>

                            <span class="pantry-eyebrow">
                                Nuevo registro
                            </span>

                            <h2
                                class="modal-title h4"
                                id="modalAgregarProductoLabel">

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


                    <form id="formAgregarProducto">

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
                                    class="form-control"
                                    id="productoNombre"
                                    placeholder="Ej. Arroz 1 kg"
                                    required>

                            </div>


                            <!-- CATEGORIA -->

                            <div class="mb-3">

                                <label
                                    for="productoCategoria"
                                    class="form-label">

                                    Categoría

                                </label>

                                <select
                                    class="form-select"
                                    id="productoCategoria"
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
                                    class="form-control"
                                    id="productoCantidad"
                                    min="1"
                                    value="1"
                                    required>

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
                                        class="form-control"
                                        id="productoFechaAdquisicion">

                                </div>


                                <div class="col-md-6">

                                    <label
                                        for="productoFechaVencimiento"
                                        class="form-label">

                                        Fecha de vencimiento

                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        id="productoFechaVencimiento">

                                </div>

                            </div>


                            <!-- SENSOR -->

                            <div class="form-check mb-3">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="productoUsaSensor">

                                <label
                                    class="form-check-label"
                                    for="productoUsaSensor">

                                    Este producto utiliza un sensor de peso

                                </label>

                            </div>


                            <!-- CONFIGURACION SENSOR -->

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
                                        class="form-select"
                                        id="productoSensorId">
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
                                        class="form-control"
                                        id="productoPesoMinimo"
                                        min="1"
                                        value="200">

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
                                    class="form-control"
                                    id="productoNotas"
                                    rows="3"
                                    placeholder="Información adicional...">
                                </textarea>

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

                                <i class="bi bi-check-lg me-1"></i>

                                Guardar producto

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>


        <?php
        require_once 'includes/footer.php';
        ?>