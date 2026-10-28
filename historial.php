<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Historial";

require_once "config/conexion.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$usuario_id = $_SESSION["usuario_id"];

// =========================================================
// OBTENER HISTORIAL
// =========================================================

$sql = "SELECT *
        FROM historial
        WHERE usuario_id = ?
        ORDER BY fecha_agotado DESC, id DESC";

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
                Shelv · Historial
            </span>

            <h1>Historial</h1>

            <p class="text-secondary mb-0">
                Productos que se han agotado de tu inventario.
            </p>

        </div>

    </div>

    <?php if ($resultado->num_rows === 0): ?>

        <!-- ESTADO VACÍO -->

        <div class="pantry-card p-5 text-center">

            <div
                class="mb-3"
                style="font-size: 3rem;">

                📦

            </div>

            <h4 class="fw-semibold">
                No hay productos en el historial
            </h4>

            <p class="text-muted mb-0">
                Cuando un producto llegue a cero unidades,
                aparecerá aquí automáticamente.
            </p>

        </div>


    <?php else: ?>

        <!-- LISTA DE HISTORIAL -->

        <div class="row g-4">

            <?php while ($producto = $resultado->fetch_assoc()): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="pantry-card producto-card p-4 h-100 history-card">


                        <!-- CATEGORÍA + ESTADO -->

                        <div class="d-flex justify-content-between align-items-start mb-3">

                            <span class="producto-category">
                                <?= htmlspecialchars($producto["categoria"]) ?>
                            </span>

                            <span class="badge bg-danger">
                                Agotado
                            </span>

                        </div>


                        <!-- NOMBRE DEL PRODUCTO -->

                        <h2 class="producto-name">
                            <?= htmlspecialchars($producto["nombre_producto"]) ?>
                        </h2>


                        <!-- FECHA + RESTAURAR -->

                        <div class="history-card-bottom">

                            <div class="history-date">

                                <strong>
                                    Fecha de agotamiento:
                                </strong>

                                <?= date(
                                    "d/m/Y",
                                    strtotime($producto["fecha_agotado"])
                                ) ?>

                            </div>


                            <form
                                action="productos.php"
                                method="GET"
                                class="history-restore-form">

                                <input
                                    type="hidden"
                                    name="restaurar"
                                    value="<?= (int) $producto["id"] ?>">

                                <button
                                    type="submit"
                                    class="btn-pantry"

                                    <i class="bi bi-arrow-counterclockwise me-1"></i>

                                    Restaurar

                                </button>

                            </form>

                        </div>


                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>


</main>

<?php

require_once "includes/footer.php";

?>