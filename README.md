README – Guía de instalación y uso del Sistema de Recetas

# Introducción

Gracias por adquirir nuestro Sistema de Organización de Recetas.
Este software fue diseñado para permitirle guardar recetas, planificar comidas mediante un calendario integrado y recibir sugerencias de un asistente virtual.

Este documento lo guiará paso a paso para instalar el sistema en su computadora y comenzar a utilizarlo sin complicaciones.

---

#Requisitos del sistema

Para garantizar el correcto funcionamiento, asegúrese de contar con:

#Software necesario

* Google Chrome, Firefox o Microsoft Edge (navegador actualizado)
* Node.js versión 18 o superior (solo si utiliza la versión con servidor)
* MySQL o XAMPP (opcional si el sistema usa base de datos)
* Git (opcional, solo si desea actualizar desde GitHub)

#Hardware recomendado

* Procesador i3 o superior
* 4 GB de RAM (8 GB recomendado)
* 500 MB de espacio libre

---

# Contenido del proyecto

El proyecto incluye las siguientes carpetas y archivos:

* **/frontend** → Contiene la interfaz del usuario (HTML, CSS y JavaScript).
* **/backend** → Archivos del servidor, API y lógica interna.
* **/database** → Script SQL para crear las tablas necesarias.
* **README** → Este archivo, con toda la información necesaria.

---

 Instalación paso a paso
#Descargar los archivos

Puede obtener la carpeta completa desde:

* Un pendrive
* Un archivo ZIP proporcionado por el vendedor
* Un repositorio de GitHub

Descomprima el archivo en cualquier lugar de su computadora.

---

#Instalar Node.js (si no lo tiene)

1. Entrar a [https://nodejs.org](https://nodejs.org)
2. Descargar la versión recomendada (LTS).
3. Abrir el instalador y avanzar con “Siguiente” hasta finalizar.

Para verificar la instalación:

```bash
node -v
```

---

#Instalar las dependencias del sistema

Abra la carpeta principal del sistema.

Luego, abra una terminal dentro de dicha carpeta (Shift + clic derecho → "Abrir PowerShell aquí") y ejecute:

```bash
npm install
```

Esto instalará automáticamente todas las librerías necesarias.

---

# Configurar la base de datos (solo si el sistema lo requiere)

1. Abra **XAMPP** y active **Apache** y **MySQL**.
2. Ingrese a phpMyAdmin ([http://localhost/phpmyadmin](http://localhost/phpmyadmin)).
3. Cree una base de datos:

   * Nombre sugerido: **recetas_db**
4. Importe el archivo ubicado en `/database/recetas.sql`.

Edite el archivo `config.js` o `.env` con sus datos:

```env
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=recetas_db
```

---

#Iniciar el servidor

Ejecute en la terminal:

```bash
npm start
```

Si todo es correcto, verá un mensaje como:

```
Servidor iniciado en http://localhost:3000
```

Abra su navegador e ingrese a:

➡ **[http://localhost:3000](http://localhost:3000)**


#Cómo usar el sistema

#Primer ingreso

La página mostrará un formulario para registrarse o iniciar sesión.
Cada usuario tiene su propio espacio personal con sus recetas.

#Funcionalidades principales

* Agregar recetas con título, ingredientes y pasos.
* Editar o eliminar platos ya guardados.
* Calendario semanal para planificar comidas.
* Asistente virtual para sugerencias y ayuda.
* Favoritos, ordenamiento y buscador interno.

El sistema es intuitivo y está diseñado para ser sencillo para cualquier tipo de usuario.


# Resolución de problemas comunes

- No abre el servidor

* Verifique que instaló Node.js.
* Ejecute `npm install`.
* Asegúrese de estar dentro de la carpeta correcta.

-Error de conexión a la base de datos

* Abra XAMPP y active MySQL.
* Revise que los datos en `.env` sean correctos.
* Importe la base de datos desde `/database`.

- La página no carga estilos o imágenes
Compruebe que no se movieron carpetas del proyecto.
 Verifique rutas y nombres de archivos.

#Finalización

Con estos pasos, su sistema de recetas quedará completamente instalado y listo para usar.
Gracias por confiar en este proyecto. Disfrute de una experiencia práctica, organizada y moderna para gestionar todas sus comidas.

