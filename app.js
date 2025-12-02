const express = require('express');
const session = require('express-session');
const bcrypt = require('bcryptjs');
const mysql = require('mysql2');
const path = require('path');
const app = express();

app.use(express.urlencoded({ extended: true }));
app.use(session({ secret: 'clave-secreta', resave: false, saveUninitialized: true }));
app.use(express.static(path.join(__dirname, 'public')));

const db = mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'recetas_db'
});

// Registro
app.post('/registro', async (req, res) => {
  const { nombre, email, contraseña } = req.body;
  const hash = await bcrypt.hash(contraseña, 10);
  db.query('INSERT INTO usuarios (nombre, email, contraseña) VALUES (?, ?, ?)',
    [nombre, email, hash], (err) => {
      if (err) return res.send('Error al registrar: ' + err);
      res.redirect('/login.html');
    });
});

// Login
app.post('/login', (req, res) => {
  const { email, contraseña } = req.body;
  db.query('SELECT * FROM usuarios WHERE email=?', [email], async (err, results) => {
    if (results.length > 0 && await bcrypt.compare(contraseña, results[0].contraseña)) {
      req.session.usuarioId = results[0].id;
      res.redirect('/recetas.html');
    } else res.send('Usuario o contraseña incorrectos');
  });
});

// Agregar receta
app.post('/agregar-receta', (req, res) => {
  if (!req.session.usuarioId) return res.redirect('/login.html');
  const { titulo, contenido } = req.body;
  db.query('INSERT INTO recetas (usuario_id, titulo, contenido) VALUES (?, ?, ?)',
    [req.session.usuarioId, titulo, contenido],
    (err) => {
      if (err) res.send('Error al guardar');
      else res.redirect('/recetas.html');
    });
});

// Obtener recetas propias
app.get('/mis-recetas', (req, res) => {
  if (!req.session.usuarioId) return res.redirect('/login.html');
  db.query('SELECT * FROM recetas WHERE usuario_id=?', [req.session.usuarioId], (err, recetas) => {
    res.json(recetas);
  });
});

// Logout
app.get('/logout', (req, res) => {
  req.session.destroy();
  res.redirect('/login.html');
});

app.listen(3000, () => console.log('Servidor en http://localhost:3000'));
