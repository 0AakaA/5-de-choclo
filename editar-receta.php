<?php
session_start();
require 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'No hay sesión']);
    exit();
}

$usuario_id = $_SESSION['user_id'];
$id = $_POST['id'] ?? null;
$titulo = $_POST['titulo'] ?? '';
$contenido = $_POST['contenido'] ?? '';

if (!$id || empty($titulo) || empty($contenido)) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit();
}

$sql = "UPDATE recetas SET titulo = ?, contenido = ? WHERE id = ? AND usuario_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ssii", $titulo, $contenido, $id, $usuario_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$con->close();
?>
