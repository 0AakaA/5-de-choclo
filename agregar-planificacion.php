<?php
session_start();
require 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$usuario_id = $_SESSION['user_id'];
$fecha = $_POST['fecha'];
$comida = $_POST['comida'];
$receta_id = $_POST['receta_id'];

$sql = "INSERT INTO planificacion (usuario_id, receta_id, fecha, comida) VALUES (?, ?, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("iiss", $usuario_id, $receta_id, $fecha, $comida);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}

$stmt->close();
$con->close();
?>