<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Recetas</title>
  <link rel="stylesheet" href="css/recetas.css">
  <style>
    .bienvenido {
      font-size: 1.5em;
      margin-top: 50px;
      color: #333;
    }

    /*header*/
        header {
      background: #E3A64D;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo-container img {
      height: 70px;
      width: auto;
    }

    .logo-container h1 {
      color: white ;
      margin: 0 ;
      font-size: 1.8em ;
      font-weight: bold ;
    }

    .cerrarses {
      color: white;
      text-decoration: none;
      background: rgba(124, 66, 0, 0.591);
      padding: 10px 20px;
      border-radius: 8px;
      transition: background-color 0.3s, transform 0.2s;
      font-weight: bold;
      display: inline-block;
    }

    .cerrarses:hover {
      background: rgba(103, 57, 0, 0.591);
      transform: scale(1.2) ;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo-container">
      <img src="img/5 de choclo logo .png" alt="Logo 5 de Choclo">
      <h1>5 de Choclo</h1>
    </div>
    <nav>
      <a class="cerrarses" href="logout.php">Cerrar sesión</a>
    </nav>
  </header>

  <p class="bienvenido">Bienvenido/a <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong> disfruta de todas las funciones de <strong>5 de choclo</strong>!</p>

<div class="recetas-contenedor">
  <div class="recetas-box">
    <p class="recetas-descripcion">
      Explora, crea y guarda tus recetas favoritas. Al hacer clic en el botón, accederás a tu colección personal de recetas para editarlas, eliminarlas o asignarles una fecha en tu calendario.
    </p>
    <a class="btn-recetas" href="recetas.todo.php">IR A MIS RECETAS</a>
  </div>

  <div class="recetas-box">
    <p class="recetas-descripcion">
      En esta pagina encontraras un asistente virtual que te ayudara a encontrar ideas y generar recetas personalizadas según tus ingredientes. </p>
    <p><strong>¡Interactúa con él justo debajo!</strong></p>
    </div>
</div>

  <h2 class="h2-asist">Asistente de Recetas 🤖</h2>
  <div class="chat-container">
    <iframe
      src="https://www.chatbase.co/chatbot-iframe/b1di_eT50LgTJfryEk4wf"
      width="100%"
      style="height: 700px; min-height: 700px"
      frameborder="0"
    ></iframe>
  </div>

</body>
</html>