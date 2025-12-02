<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['user_id'];
$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];

$sql = "INSERT INTO recetas (usuario_id, titulo, contenido) VALUES (?, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("iss", $usuario_id, $titulo, $contenido);

if ($stmt->execute()) {
    header("Location: recetas.todo.php");
} else {
    echo "Error al guardar la receta: " . $con->error;
}

$stmt->close();
$con->close();
?>