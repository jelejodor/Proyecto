<?php

$tema_actual = "claro";
$paleta_actual = "verde";

$pagina_actual = basename($_SERVER["PHP_SELF"]);

$paginas_publicas = [
    "index.php",
    "login.php",
    "registro.php"
];

if (
    isset($_SESSION["usuario_id"]) &&
    !in_array($pagina_actual, $paginas_publicas, true)
) {

    $usuario_id_header = $_SESSION["usuario_id"];

    $sqlApariencia = "SELECT tema, paleta
                      FROM usuarios
                      WHERE id = ?";

    $stmtApariencia = $conexion->prepare($sqlApariencia);

    if ($stmtApariencia) {

        $stmtApariencia->bind_param(
            "i",
            $usuario_id_header
        );

        $stmtApariencia->execute();

        $resultadoApariencia = $stmtApariencia->get_result();

        $apariencia = $resultadoApariencia->fetch_assoc();

        if ($apariencia) {

            $tema_actual = $apariencia["tema"] ?? "claro";
            $paleta_actual = $apariencia["paleta"] ?? "verde";
        }

        $stmtApariencia->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shelv</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="/PANTRY/css/style.css?v=6">

</head>

<body
    class="paleta-<?= htmlspecialchars($paleta_actual) ?>
    tema-<?= htmlspecialchars($tema_actual) ?>">