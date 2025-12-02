<?php
session_start();
require 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$usuario_id = $_SESSION['user_id'];

$sql = "SELECT id, titulo, contenido, COALESCE(favorita, 0) as favorita, DATE_FORMAT(fecha, '%d/%m/%Y %H:%i') as fecha FROM recetas WHERE usuario_id = ? ORDER BY fecha DESC";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$recetas = [];
while ($row = $result->fetch_assoc()) {
    $recetas[] = $row;
}

echo json_encode($recetas);

$stmt->close();
$con->close();
?>