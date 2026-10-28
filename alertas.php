<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Alertas";

require_once "config/conexion.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$usuario_id = $_SESSION["usuario_id"];

/*
  * PREFERENCIAS DE NOTIFICACIONES
  */

$sqlPreferencias = "SELECT
                        notificar_stock_bajo,
                        notificar_vencimiento
                    FROM usuarios
                    WHERE id = ?";

$stmtPreferencias = $conexion->prepare($sqlPreferencias);

if (!$stmtPreferencias) {
    die("Error al consultar las preferencias: " . $conexion->error);
}

$stmtPreferencias->bind_param(
    "i",
    $usuario_id
);

$stmtPreferencias->execute();

$resultadoPreferencias = $stmtPreferencias->get_result();

$preferencias = $resultadoPreferencias->fetch_assoc();

$notificar_stock_bajo =
    (bool) ($preferencias["notificar_stock_bajo"] ?? true);

$notificar_vencimiento =
    (bool) ($preferencias["notificar_vencimiento"] ?? true);

$stmtPreferencias->close();

/*
 * OBTENER PRODUCTOS DEL USUARIO
 */

$sqlProductos = "SELECT productos.*,
                        sensores.unidad_peso
                 FROM productos
                 LEFT JOIN sensores
                    ON productos.sensor_id = sensores.id
                 WHERE productos.usuario_id = ?
                 ORDER BY productos.fecha_vencimiento ASC";

$stmtProductos = $conexion->prepare($sqlProductos);
$stmtProductos->bind_param("i", $usuario_id);
$stmtProductos->execute();

$resultadoProductos = $stmtProductos->get_result();


/*
 * FECHA ACTUAL
 */

$hoy = new DateTime();
$alertas = [];

while ($producto = $resultadoProductos->fetch_assoc()) {

    /*
     * ALERTA DE VENCIMIENTO
     */

    if (
        $notificar_vencimiento &&
        !empty($producto["fecha_vencimiento"])
    ) {

        $fechaVencimiento = new DateTime(
            $producto["fecha_vencimiento"]
        );

        $diferencia = (int) $hoy->diff($fechaVencimiento)->format("%r%a");

        if ($diferencia <= 0) {

            $alertas[] = [
                "tipo" => "vencido",
                "producto" => $producto["nombre"],
                "mensaje" => "Producto vencido",
                "fecha" => $producto["fecha_vencimiento"]
            ];
        } elseif ($diferencia <= 7) {

            $alertas[] = [
                "tipo" => "proximo",
                "producto" => $producto["nombre"],
                "mensaje" => "Vence en " . $diferencia . " día(s)",
                "fecha" => $producto["fecha_vencimiento"]
            ];
        }
    }


    /*
     * ALERTA DE STOCK BAJO
     */

    if ($notificar_stock_bajo && $producto["es_sensor"]) {

        if (
            $producto["peso_actual"] !== null &&
            $producto["peso_minimo"] !== null &&
            $producto["peso_actual"] <= $producto["peso_minimo"]
        ) {

            $alertas[] = [
                "tipo" => "stock",
                "producto" => $producto["nombre"],
                "mensaje" => "Stock bajo",
                "es_sensor" => true,
                "valor_stock" => $producto["peso_actual"],
                "unidad_peso" => $producto["unidad_peso"]
            ];
        }
    } elseif ($notificar_stock_bajo) {

        if (
            $producto["cantidad"] !== null &&
            $producto["cantidad"] <= 1
        ) {

            $alertas[] = [
                "tipo" => "stock",
                "producto" => $producto["nombre"],
                "mensaje" => "Stock bajo",
                "es_sensor" => false,
                "valor_stock" => $producto["cantidad"]
            ];
        }
    }
}
?>

<main class="pantry-main">

    <!-- ENCABEZADO -->

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Alertas
            </span>

            <h1>Alertas</h1>

            <p class="text-secondary mb-0">
                Revisá productos próximos a vencer y niveles bajos de stock.
            </p>

        </div>

    </div>

    <!-- ALERTAS -->

    <?php if (empty($alertas)): ?>

        <div class="pantry-card p-5 text-center">

            <div
                class="mb-3"
                style="font-size: 2.5rem;">

                <i class="bi bi-check-circle"></i>

            </div>

            <h4 class="fw-semibold mb-2">
                Todo está en orden
            </h4>

            <p class="text-muted mb-0">
                No tienes productos vencidos,
                próximos a vencer ni con stock bajo.
            </p>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($alertas as $alerta): ?>

                <div class="col-md-6 col-xl-4">

                    <div class="pantry-card alert-card h-100 p-4">

                        <div class="d-flex align-items-start">

                            <?php if ($alerta["tipo"] === "vencido"): ?>

                                <div class="alert-card-icon alert-card-red">
                                    <span>⚠️</span>
                                </div>

                            <?php elseif ($alerta["tipo"] === "proximo"): ?>

                                <div class="alert-card-icon alert-card-yellow">
                                    <span>⏰</span>
                                </div>

                            <?php else: ?>

                                <div class="alert-card-icon alert-card-orange">
                                    <span>📦</span>
                                </div>

                            <?php endif; ?>


                            <div class="flex-grow-1">

                                <h5 class="fw-semibold mb-1">
                                    <?= htmlspecialchars($alerta["producto"]) ?>
                                </h5>

                                <p class="alert-card-message mb-0">
                                    <?= htmlspecialchars($alerta["mensaje"]) ?>
                                </p>

                            </div>

                        </div>


                        <?php if (!empty($alerta["fecha"])): ?>

                            <div class="alert-card-date mt-4">

                                <span>📅</span>

                                <?= date(
                                    "d/m/Y",
                                    strtotime($alerta["fecha"])
                                ) ?>

                            </div>

                        <?php elseif ($alerta["tipo"] === "stock"): ?>

                            <div class="alert-card-date mt-4">

                                <?php if ($alerta["es_sensor"]): ?>

                                    <?php
                                    $pesoActual = (float) $alerta["valor_stock"];

                                    if ($alerta["unidad_peso"] === "kg") {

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

                                    <span>
                                        ❗Quedan <?= $pesoActualMostrar ?>
                                    </span>

                                <?php else: ?>

                                    <span>
                                        ❗Queda <?= (int) $alerta["valor_stock"] ?>
                                        <?= $alerta["valor_stock"] == 1 ? "unidad" : "unidades" ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

</main>


<?php
require_once "includes/footer.php";
?>