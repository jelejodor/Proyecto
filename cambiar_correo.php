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
$email = trim($_POST["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: configuracion.php");
    exit;
}

/* Verificar que otro usuario no tenga ese correo */
$sql = "SELECT id FROM usuarios WHERE email = ? AND id != ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $email, $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    header("Location: configuracion.php");
    exit;
}

$stmt->close();

/* Actualizar correo */
$sql = "UPDATE usuarios SET email = ? WHERE id = ?";
$stmt = $conexion->prepare($sql);

$stmt->bind_param("si", $email, $usuario_id);

if ($stmt->execute()) {
    $_SESSION["usuario_email"] = $email;
}

$stmt->close();

header("Location: configuracion.php");
exit;