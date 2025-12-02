<?php
// Incluir archivo de conexión
require 'conexion.php';

// Obtener datos del formulario
$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

// Buscar usuario por email
$sql = "SELECT id, nombre, email, contrasena FROM usuarios WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inicio de sesión</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .mensaje {
        padding: 15px 20px;
        border-radius: 8px;
        font-size: 16px;
        width: 350px;
        text-align: center;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        margin: 10px;
    }
    .error {
        background-color: #ffe5e5;
        color: #b30000;
        border: 1px solid #ffcccc;
    }
    .info {
        background-color: #e6f0ff;
        color: #004080;
        border: 1px solid #b3d1ff;
    }
    a {
        color: #0077cc;
        text-decoration: none;
        font-weight: bold;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<?php

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Verificar contraseña
    if (password_verify($contrasena, $user['contrasena'])) {
        // Iniciar sesión
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['email'] = $user['email'];
        
        // Redirigir a recetas
        header("Location: recetas.php");
        exit();
    } else {
        echo "<div class='mensaje error'>Contraseña incorrecta. <br><a href='login.html'>Intentar de nuevo</a></div>";
    }
} else {
    echo "<div class='mensaje info'>No existe una cuenta con ese correo electrónico.<br><a href='registro.html'>Crear cuenta</a></div>";
}

$stmt->close();
$con->close();
?>

</body>
</html>