<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Notas";

require_once "config/conexion.php";
require_once "includes/header.php";
require_once "includes/sidebar.php";

$usuario_id = $_SESSION["usuario_id"];

?>

<main class="pantry-main notas-page">

    <!-- ENCABEZADO -->

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Notas
            </span>

            <h1>Notas</h1>

            <p class="text-secondary mb-0">
                Organizá tus recordatorios y notas del hogar.
            </p>

        </div>

        <div>

            <button
                type="button"
                class="btn-pantry"
                data-bs-toggle="modal"
                data-bs-target="#modalAgregarNota">

                <i class="bi bi-plus-lg me-1"></i>
                Agregar nota

            </button>

        </div>

    </div>

    <?php

    $sqlNotas = "SELECT *
                 FROM notas
                 WHERE usuario_id = ?
                 ORDER BY fecha_creacion DESC";

    $stmtNotas = $conexion->prepare($sqlNotas);
    $stmtNotas->bind_param("i", $usuario_id);
    $stmtNotas->execute();

    $resultadoNotas = $stmtNotas->get_result();

    ?>


    <!-- =========================================================
         LISTA DE NOTAS
    ========================================================= -->

    <div class="row g-4" id="notasLista">

        <?php if ($resultadoNotas->num_rows === 0): ?>

            <div class="col-12">

                <div class="pantry-card p-5 text-center">

                    <div class="mb-3" style="font-size: 2.5rem;">
                        📝
                    </div>

                    <h4 class="fw-semibold mb-2">
                        Todavía no tienes notas
                    </h4>

                    <p class="text-muted mb-0">
                        Crea una nota para guardar recordatorios,
                        información o cualquier dato importante.
                    </p>

                </div>

            </div>

        <?php else: ?>

            <?php while ($nota = $resultadoNotas->fetch_assoc()): ?>

                <div class="col-12">

                    <div class="pantry-card note-list-item">

                        <div class="note-paper-line"></div>

                        <div class="note-list-content">

                            <!-- ICONO -->
                            <div class="note-list-icon">
                                📝
                            </div>


                            <!-- INFORMACIÓN -->
                            <div class="note-list-info">

                                <h5 class="note-list-title">
                                    <?= htmlspecialchars($nota["titulo"]) ?>
                                </h5>

                                <div class="note-list-text">
                                    <?= nl2br(htmlspecialchars($nota["contenido"])) ?>
                                </div>

                                <div class="note-list-date">

                                    <span>📅</span>

                                    <?= date(
                                        "d/m/Y",
                                        strtotime($nota["fecha_creacion"])
                                    ) ?>

                                </div>

                            </div>


                            <!-- ELIMINAR -->
                            <form
                                action="eliminar_nota.php"
                                method="POST"
                                class="note-list-delete">

                                <input
                                    type="hidden"
                                    name="nota_id"
                                    value="<?= (int) $nota["id"] ?>">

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

            <?php endwhile; ?>

        <?php endif; ?>

    </div>


    <!-- =========================================================
         MODAL AGREGAR NOTA
    ========================================================= -->

    <div
        class="modal fade"
        id="modalAgregarNota"
        tabindex="-1"
        aria-labelledby="modalAgregarNotaLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0">

                <div class="modal-header">

                    <div>

                        <span class="pantry-eyebrow">
                            Nueva anotación
                        </span>

                        <h2
                            class="modal-title h4"
                            id="modalAgregarNotaLabel">

                            Nueva nota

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
                    id="formAgregarNota"
                    action="guardar_nota.php"
                    method="POST">

                    <div class="modal-body">

                        <!-- TÍTULO -->
                        <div class="mb-3">

                            <label
                                for="notaTitulo"
                                class="form-label">

                                Título

                            </label>

                            <input
                                type="text"
                                id="notaTitulo"
                                name="titulo"
                                class="form-control"
                                placeholder="Ej. Comprar detergente"
                                maxlength="150"
                                required>

                        </div>


                        <!-- CONTENIDO -->
                        <div class="mb-2">

                            <label
                                for="notaContenido"
                                class="form-label">

                                Nota

                            </label>

                            <textarea
                                id="notaContenido"
                                name="contenido"
                                class="form-control"
                                rows="5"
                                placeholder="Escribe aquí tu nota..."
                                required></textarea>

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



                            Guardar nota

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <?php
    require_once "includes/footer.php";
    ?>
    ```