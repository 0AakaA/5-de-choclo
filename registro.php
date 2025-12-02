<?php
// Incluir archivo de conexión
require 'conexion.php';

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$contrasena = $_POST['contrasena'];

// Verificar si el email ya existe
$sql = "SELECT id FROM usuarios WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>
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
    .exito {
        background-color: #e6ffe6;
        color: #006600;
        border: 1px solid #b3ffb3;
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
    echo "<div class='mensaje error'>El correo electrónico ya está registrado.</div>";
} else {
    // Insertar nuevo usuario en la base de datos
    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nombre, email, contrasena) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $hashed_password);
    
    if ($stmt->execute()) {
        echo "<div class='mensaje exito'>Registro exitoso <br>Ahora podés <a href='login.html'>iniciar sesión</a>.</div>";
    } else {
        echo "<div class='mensaje error'>Error al registrar: " . $con->error . "</div>";
    }
}

$stmt->close();
$con->close();
?>

</body>
</html>