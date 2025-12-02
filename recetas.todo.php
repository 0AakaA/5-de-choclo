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
  <link rel="stylesheet" href="css/calendario.css">
  <style>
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
      background: rgba(103, 57, 0, 0.591) ;
      transform: scale(1.05) ;
    }

    /* Volver al inicio */
.volver-container {
  display: flex;
  justify-content: center;
  margin-top: 30px;
  margin-bottom: -10px;
}

.volver {
  padding: 12px 25px;
  background-color: #ae7b2dff;
  color: white;
  font-weight: bold;
  text-decoration: none;
  border-radius: 8px;
  transition: background-color 0.3s ease, transform 0.2s ease;
  margin-top: 10px;
}

.volver:hover {
  background-color: #E3A64D;
  transform: scale(1.05);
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

  <div class="volver-container">
    <a class="volver" href="recetas.php">VOLVER AL ASISTENTE VIRTUAL</a>
  </div>

  <div class="recetas-box">
  <p class="recetas-descripcion">
  En esta sección vas a encontrar todas tus recetas guardadas, junto con las opciones para editarlas, eliminarlas y marcarlas como favoritas. Además, 
  al final de esta página vas a encontrar un <strong><a href="#calendario">calendario interactivo</a></strong> que funciona como un planificador semanal, donde podés 
  organizar tus comidas del día de una manera rápida y visual. En este calendario podrás seleccionar una fecha, elegir el momento del día 
  (desayuno, almuerzo, merienda o cena) y asignarle cualquiera de tus recetas guardadas. De esta forma podés planificar tus comidas con anticipación y administrar tu menú de forma cómoda.
</p>
</div>

    <!-- Estadísticas -->
  <div class="estadisticas">
    <div class="stat-card">
      <h3 id="total-recetas">0</h3>
      <p>Recetas totales</p>
    </div>
    <div class="stat-card">
      <h3 id="total-favoritas">0</h3>
      <p>Favoritas</p>
    </div>
  </div>

   <!-- Formulario agregar receta -->
  <form action="agregar-receta.php" method="POST">
    <input type="text" name="titulo" placeholder="Título de la receta" required>
    <textarea name="contenido" placeholder="Escribí tu receta..." required></textarea>
    <button class="btn-recetastodo" type="submit">Guardar receta</button>
  </form>

  <!-- Buscador -->
  <div class="buscador">
    <input type="text" id="buscar" placeholder="🔍 Buscar recetas...">
  </div>

  <!-- Filtros -->
  <div class="filtros">
    <button class="filtro-btn activo" onclick="filtrarRecetas('recientes', this)">🕒 Recientes</button>
<button class="filtro-btn" onclick="filtrarRecetas('todas', this)">Todas</button>
<button class="filtro-btn" onclick="filtrarRecetas('favoritas', this)">⭐ Favoritas</button>
  </div>

  <h2 class="h2-guardadas">Recetas guardadas</h2>
  <div id="lista-recetas"></div>

  <!-- Modal para editar -->
  <div id="modal-editar" class="modal">
    <div class="modal-contenido">
      <div class="modal-header">
        <h2>Editar Receta</h2>
        <button class="cerrar-modal" onclick="cerrarModal()">&times;</button>
      </div>
      <form id="form-editar">
        <input type="hidden" id="editar-id">
        <input type="text" id="editar-titulo" placeholder="Título de la receta" required>
        <textarea id="editar-contenido" placeholder="Escribí tu receta..." required></textarea>
        <button type="submit" class="btn" style="background: #007bff; color: white; width: 100%; margin-top: 10px;">Guardar cambios</button>
      </form>
    </div>
  </div>

  <!-- CALENDARIO -->
  <div id="calendario" class="calendario-container">
    <div class="calendario-header">
      <h2 class="h2-calendario">📅 Planificador Semanal</h2>
      <div class="calendario-nav">
        <button class="btn-nav" onclick="cambiarMes(-1)">◀ Anterior</button>
        <span class="mes-actual" id="mes-actual"></span>
        <button class="btn-nav" onclick="cambiarMes(1)">Siguiente ▶</button>
      </div>
    </div>
    <div class="calendario-grid" id="calendario-grid"></div>
  </div>



  <!-- Modal para planificar -->
  <div id="modal-planificar" class="modal-planificar">
    <div class="modal-planificar-contenido">
      <div class="modal-header">
        <h2>Planificar Receta</h2>
        <button class="cerrar-modal" onclick="cerrarModalPlanificar()">&times;</button>
      </div>
      <p><strong>Fecha:</strong> <span id="fecha-seleccionada"></span></p>
      
      <form id="form-planificar">
        <input type="hidden" id="fecha-plan">
        <div class="form-group">
          <label>Momento del día:</label>
          <select id="comida-plan" required>
            <option value="desayuno">🌅 Desayuno</option>
            <option value="almuerzo">☀️ Almuerzo</option>
            <option value="merienda">🍰 Merienda</option>
            <option value="cena">🌙 Cena</option>
          </select>
        </div>
        <div class="form-group">
          <label>Receta:</label>
          <select id="receta-plan" required>
            <option value="">Seleccionar receta...</option>
          </select>
        </div>
        <button type="submit" class="btn" style="background: #28a745; color: white; width: 100%;">Agregar al calendario</button>
      </form>

      <div class="recetas-del-dia" id="recetas-del-dia"></div>
    </div>
  </div>
  </div>

      <script>
    let todasLasRecetas = [];
    let filtroActual = 'todas';
    let mesActual = new Date().getMonth();
    let anioActual = new Date().getFullYear();
    let planificacion = [];

    // Cargar recetas
function cargarRecetas() {
  fetch('mis-recetas.php')
    .then(res => res.json())
    .then(recetas => {
      todasLasRecetas = recetas;

      filtrarRecetas('recientes');

      actualizarEstadisticas(recetas);
      actualizarSelectRecetas();
    });
}


    // Cargar planificación
    function cargarPlanificacion() {
      fetch('obtener-planificacion.php')
        .then(res => res.json())
        .then(data => {
          planificacion = data;
          renderizarCalendario();
        });
    }

    // Actualizar select de recetas
    function actualizarSelectRecetas() {
      const select = document.getElementById('receta-plan');
      select.innerHTML = '<option value="">Seleccionar receta...</option>';
      todasLasRecetas.forEach(r => {
        select.innerHTML += `<option value="${r.id}">${r.titulo}</option>`;
      });
    }

    // Mostrar recetas
    function mostrarRecetas(recetas) {
      const contenedor = document.getElementById('lista-recetas');
      if (recetas.length === 0) {
        contenedor.innerHTML = '<p>No tenés recetas guardadas.</p>';
      } else {
        contenedor.innerHTML = '';
        recetas.forEach(r => {
          const esFavorita = r.favorita == 1;
          contenedor.innerHTML += `
            <div class="receta">
              ${esFavorita ? '<span class="favorito-star">⭐</span>' : ''}
              <h3>${r.titulo}</h3>
              <p>${r.contenido}</p>
              <small>${r.fecha}</small>
              <div class="receta-acciones">
                <button class="btn btn-editar" onclick="abrirEditar(${r.id}, '${r.titulo.replace(/'/g, "\\'")}', '${r.contenido.replace(/'/g, "\\'")}')">✏️ Editar</button>
                <button class="btn btn-eliminar" onclick="eliminarReceta(${r.id})">🗑️ Eliminar</button>
                <button class="btn btn-favorito" onclick="toggleFavorito(${r.id}, ${esFavorita ? 1 : 0})">
                  ${esFavorita ? '❌ Quitar favorito' : '⭐ Marcar favorita'}
                </button>
              </div>
            </div>
          `;
        });
      }
    }

    // Actualizar estadísticas
    function actualizarEstadisticas(recetas) {
      document.getElementById('total-recetas').textContent = recetas.length;
      const favoritas = recetas.filter(r => r.favorita == 1).length;
      document.getElementById('total-favoritas').textContent = favoritas;
    }

    // Renderizar calendario
    function renderizarCalendario() {
      const grid = document.getElementById('calendario-grid');
      const primerDia = new Date(anioActual, mesActual, 1);
      const ultimoDia = new Date(anioActual, mesActual + 1, 0);
      const diasMesAnterior = new Date(anioActual, mesActual, 0).getDate();
      const primerDiaSemana = primerDia.getDay();
      
      const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                     'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
      document.getElementById('mes-actual').textContent = `${meses[mesActual]} ${anioActual}`;

      let html = '';
      const diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
      diasSemana.forEach(dia => {
        html += `<div class="dia-semana">${dia}</div>`;
      });

      // Días del mes anterior
      for (let i = primerDiaSemana - 1; i >= 0; i--) {
        const dia = diasMesAnterior - i;
        html += `<div class="dia otro-mes"><div class="numero-dia">${dia}</div></div>`;
      }

      // Días del mes actual
      const hoy = new Date();
      for (let dia = 1; dia <= ultimoDia.getDate(); dia++) {
        const fecha = `${anioActual}-${String(mesActual + 1).padStart(2, '0')}-${String(dia).padStart(2, '0')}`;
        const esHoy = dia === hoy.getDate() && mesActual === hoy.getMonth() && anioActual === hoy.getFullYear();
        const recetasDia = planificacion.filter(p => p.fecha === fecha);
        
        html += `<div class="dia ${esHoy ? 'hoy' : ''}" onclick="abrirPlanificar('${fecha}')">
          <div class="numero-dia">${dia}</div>`;
        
        recetasDia.forEach(p => {
          html += `<div class="receta-planificada ${p.comida}">${p.titulo}</div>`;
        });
        
        html += `</div>`;
      }

      // Días del siguiente mes
      const diasRestantes = 42 - (primerDiaSemana + ultimoDia.getDate());
      for (let dia = 1; dia <= diasRestantes; dia++) {
        html += `<div class="dia otro-mes"><div class="numero-dia">${dia}</div></div>`;
      }

      grid.innerHTML = html;
    }

    // Cambiar mes
    function cambiarMes(direccion) {
      mesActual += direccion;
      if (mesActual > 11) {
        mesActual = 0;
        anioActual++;
      } else if (mesActual < 0) {
        mesActual = 11;
        anioActual--;
      }
      renderizarCalendario();
    }

    // Abrir modal planificar
    function abrirPlanificar(fecha) {
      document.getElementById('fecha-plan').value = fecha;
      document.getElementById('fecha-seleccionada').textContent = new Date(fecha + 'T00:00:00').toLocaleDateString('es-AR');
      document.getElementById('modal-planificar').classList.add('activo');
      mostrarRecetasDia(fecha);
    }

    // Cerrar modal planificar
    function cerrarModalPlanificar() {
      document.getElementById('modal-planificar').classList.remove('activo');
    }

    // Mostrar recetas del día
    function mostrarRecetasDia(fecha) {
      const recetasDia = planificacion.filter(p => p.fecha === fecha);
      const contenedor = document.getElementById('recetas-del-dia');
      
      if (recetasDia.length === 0) {
        contenedor.innerHTML = '<p style="margin-top: 20px; color: #999;">No hay recetas planificadas para este día</p>';
      } else {
        contenedor.innerHTML = '<h3 style="margin-top: 20px;">Recetas del día:</h3>';
        recetasDia.forEach(p => {
          const iconos = {desayuno: '🌅', almuerzo: '☀️', merienda: '🍰', cena: '🌙'};
          contenedor.innerHTML += `
            <div class="receta-item ${p.comida}">
              <span>${iconos[p.comida]} ${p.titulo} - ${p.comida}</span>
              <button class="btn-eliminar-plan" onclick="eliminarPlanificacion(${p.id})">Eliminar</button>
            </div>
          `;
        });
      }
    }

    // Guardar planificación
    document.getElementById('form-planificar').addEventListener('submit', function(e) {
      e.preventDefault();
      const fecha = document.getElementById('fecha-plan').value;
      const comida = document.getElementById('comida-plan').value;
      const recetaId = document.getElementById('receta-plan').value;

      fetch('agregar-planificacion.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `fecha=${fecha}&comida=${comida}&receta_id=${recetaId}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cargarPlanificacion();
          document.getElementById('form-planificar').reset();
          mostrarRecetasDia(fecha);
        } else {
          alert('Error al planificar la receta');
        }
      });
    });

    // Eliminar planificación
    function eliminarPlanificacion(id) {
      if (confirm('¿Eliminar esta receta del calendario?')) {
        fetch('eliminar-planificacion.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `id=${id}`
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            cargarPlanificacion();
            const fecha = document.getElementById('fecha-plan').value;
            mostrarRecetasDia(fecha);
          }
        });
      }
    }

    // Abrir modal editar
    function abrirEditar(id, titulo, contenido) {
      document.getElementById('editar-id').value = id;
      document.getElementById('editar-titulo').value = titulo;
      document.getElementById('editar-contenido').value = contenido;
      document.getElementById('modal-editar').classList.add('activo');
    }

    // Cerrar modal
    function cerrarModal() {
      document.getElementById('modal-editar').classList.remove('activo');
    }

    // Guardar edición
    document.getElementById('form-editar').addEventListener('submit', function(e) {
      e.preventDefault();
      const id = document.getElementById('editar-id').value;
      const titulo = document.getElementById('editar-titulo').value;
      const contenido = document.getElementById('editar-contenido').value;

      fetch('editar-receta.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&titulo=${encodeURIComponent(titulo)}&contenido=${encodeURIComponent(contenido)}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cerrarModal();
          cargarRecetas();
        } else {
          alert('Error al editar la receta');
        }
      });
    });

    // Eliminar receta
    function eliminarReceta(id) {
      if (confirm('¿Estás seguro de eliminar esta receta?')) {
        fetch('eliminar-receta.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `id=${id}`
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            cargarRecetas();
          } else {
            alert('Error al eliminar la receta');
          }
        });
      }
    }

    // Toggle favorito
    function toggleFavorito(id, actual) {
      fetch('favorito-receta.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&favorita=${actual == 1 ? 0 : 1}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          cargarRecetas();
        }
      });
    }

    // Buscador
    document.getElementById('buscar').addEventListener('input', function(e) {
      const termino = e.target.value.toLowerCase();
      const filtradas = todasLasRecetas.filter(r => 
        r.titulo.toLowerCase().includes(termino) || 
        r.contenido.toLowerCase().includes(termino)
      );
      mostrarRecetas(filtradas);
    });

//filtro
function filtrarRecetas(tipo, btn = null) {
  filtroActual = tipo;

  // Marcar botón activo solo si viene de un click
  document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('activo'));
  if (btn) btn.classList.add('activo');

  let recetasFiltradas = todasLasRecetas;

  if (tipo === 'favoritas') {
    recetasFiltradas = todasLasRecetas.filter(r => r.favorita == 1);
  } else if (tipo === 'recientes') {
    recetasFiltradas = [...todasLasRecetas].slice(0, 6);
  }

  mostrarRecetas(recetasFiltradas);
}


    // Cargar al inicio
    cargarRecetas();
    cargarPlanificacion();
  </script>
</body>
</html>