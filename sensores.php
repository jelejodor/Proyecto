<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Sensores";

require_once "config/conexion.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$usuario_id = $_SESSION["usuario_id"];

$sql = "SELECT 
            s.*,
            p.nombre AS producto_asociado
        FROM sensores s
        LEFT JOIN productos p
            ON p.sensor_id = s.id
            AND p.es_sensor = 1
            AND p.usuario_id = s.usuario_id
        WHERE s.usuario_id = ?
        ORDER BY s.id DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

?>

<main class="pantry-main">

    <!-- ENCABEZADO -->

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Sensores
            </span>

            <h1>Sensores</h1>

            <p class="text-secondary mb-0">
                Administrá y supervisá los sensores conectados a Shelv.
            </p>

        </div>

    </div>


    <div class="row g-4">

        <?php if ($resultado->num_rows === 0): ?>

            <div class="col-12">

                <div class="card border-0 shadow-sm p-4">

                    <h5 class="mb-2">
                        No hay sensores registrados
                    </h5>

                    <p class="text-secondary mb-0">
                        Cuando agregues un sensor, aparecerá aquí.
                    </p>

                </div>

            </div>

        <?php else: ?>

            <?php while ($sensor = $resultado->fetch_assoc()): ?>

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="pantry-card sensor-card h-100 p-4">

                        <!-- ENCABEZADO -->

                        <div class="sensor-card-header">

                            <div>

                                <span class="sensor-icon">
                                    <i class="bi bi-speedometer2"></i>
                                </span>

                                <h2 class="sensor-name">
                                    <?= htmlspecialchars($sensor["nombre"]) ?>
                                </h2>

                                <span class="sensor-id">
                                    <?= htmlspecialchars($sensor["identificador"]) ?>
                                </span>

                            </div>

                        </div>


                        <!-- PRODUCTO ASOCIADO -->

                        <div class="sensor-info">

                            <span class="sensor-label">
                                Producto asociado
                            </span>

                            <strong class="sensor-value">

                                <?php if (!empty($sensor["producto_asociado"])): ?>

                                    <?= htmlspecialchars($sensor["producto_asociado"]) ?>

                                <?php else: ?>

                                    Sin producto asignado

                                <?php endif; ?>

                            </strong>

                        </div>


                        <!-- ÚLTIMA MEDICIÓN -->

                        <div class="sensor-info">

                            <span class="sensor-label">
                                Última medición
                            </span>

                            <strong class="sensor-measurement">

                                <?php if ($sensor["ultima_medicion"] !== null): ?>

                                    <?= htmlspecialchars($sensor["ultima_medicion"]) ?> g

                                <?php else: ?>

                                    Sin medición

                                <?php endif; ?>

                            </strong>

                        </div>


                        <!-- ÚLTIMA COMUNICACIÓN -->

                        <div class="sensor-info">

                            <span class="sensor-label">
                                Última comunicación
                            </span>

                            <span class="sensor-value">

                                <?php if ($sensor["fecha_ultima_medicion"] !== null): ?>

                                    <?= htmlspecialchars($sensor["fecha_ultima_medicion"]) ?>

                                <?php else: ?>

                                    Nunca

                                <?php endif; ?>

                            </span>

                        </div>


                        <!-- ACCIONES -->

                        <div class="sensor-actions">

                            <a
                                href="configuracion.php#sensores"
                                class="btn-pantry sensor-config-btn">
                                <i class="bi bi-gear me-1"></i>
                                Configurar
                            </a>

                            <form
                                action="eliminar_sensor.php"
                                method="POST"
                                onsubmit="return confirm('¿Estás segura de que querés eliminar este sensor?');">

                                <input
                                    type="hidden"
                                    name="sensor_id"
                                    value="<?= htmlspecialchars($sensor["id"]) ?>">

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger sensor-delete-btn">
                                    <i class="bi bi-trash me-1"></i>
                                    Eliminar
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php endif; ?>

    </div>

    </div>

</main>

<?php

$stmt->close();

$conexion->close();

?>

<?php require_once "includes/footer.php"; ?>