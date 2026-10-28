<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: configuracion.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];
$nombre = trim($_POST["nombre"] ?? "");

if ($nombre === "") {
    header("Location: configuracion.php");
    exit;
}

$sql = "UPDATE usuarios SET nombre = ? WHERE id = ?";
$stmt = $conexion->prepare($sql);

$stmt->bind_param("si", $nombre, $usuario_id);

if ($stmt->execute()) {
    $_SESSION["usuario_nombre"] = $nombre;
}

$stmt->close();

header("Location: configuracion.php");
exit;