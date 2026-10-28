<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    http_response_code(401);
    echo json_encode([
        "error" => "No autorizado"
    ]);
    exit;
}

require_once "../config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$sql = "SELECT id, identificador, nombre, estado
        FROM sensores
        WHERE usuario_id = ?
        ORDER BY id DESC";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al preparar la consulta"
    ]);
    exit;
}

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

$sensores = [];

while ($sensor = $resultado->fetch_assoc()) {
    $sensores[] = $sensor;
}

header("Content-Type: application/json; charset=utf-8");

echo json_encode($sensores);

$stmt->close();
$conexion->close();
