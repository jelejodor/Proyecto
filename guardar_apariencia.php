<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];


/*
 * OBTENER DATOS
 */

$paleta = $_POST["paleta"] ?? "";
$tema = $_POST["tema"] ?? "";


/*
 * PALETAS PERMITIDAS
 */

$paletas_validas = [
    "verde",
    "lavanda",
    "celeste",
    "durazno",
    "amarillo",
    "rosa"
];


/*
 * TEMAS PERMITIDOS
 */

$temas_validos = [
    "claro",
    "oscuro"
];


/*
 * VERIFICAR PALETA
 */

if ($paleta !== "" && !in_array($paleta, $paletas_validas, true)) {
    die("Paleta no válida.");
}


/*
 * VERIFICAR TEMA
 */

if ($tema !== "" && !in_array($tema, $temas_validos, true)) {
    die("Tema no válido.");
}


/*
 * ACTUALIZAR PALETA
 */

if ($paleta !== "") {

    $sql = "UPDATE usuarios
            SET paleta = ?
            WHERE id = ?";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error al guardar la paleta: " . $conexion->error);
    }

    $stmt->bind_param(
        "si",
        $paleta,
        $usuario_id
    );

    $stmt->execute();

    $stmt->close();
}


/*
 * ACTUALIZAR TEMA
 */

if ($tema !== "") {

    $sql = "UPDATE usuarios
            SET tema = ?
            WHERE id = ?";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error al guardar el tema: " . $conexion->error);
    }

    $stmt->bind_param(
        "si",
        $tema,
        $usuario_id
    );

    $stmt->execute();

    $stmt->close();
}


$conexion->close();


/*
 * VOLVER A CONFIGURACIÓN
 */

header("Location: configuracion.php");
exit;