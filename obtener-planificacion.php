<?php
session_start();
require 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$usuario_id = $_SESSION['user_id'];

$sql = "SELECT p.id, p.fecha, p.comida, r.titulo 
        FROM planificacion p 
        INNER JOIN recetas r ON p.receta_id = r.id 
        WHERE p.usuario_id = ? 
        ORDER BY p.fecha, 
        FIELD(p.comida, 'desayuno', 'almuerzo', 'merienda', 'cena')";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$planificacion = [];
while ($row = $result->fetch_assoc()) {
    $planificacion[] = $row;
}

echo json_encode($planificacion);

$stmt->close();
$con->close();
?>