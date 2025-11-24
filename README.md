# Descripción del Proyecto

Este proyecto trata de crear un sitio web donde este la infromacion personal (basica) del usuario, que en este caso somos nosotros, y tambien el uso de bases de datos almacenados cuando enviamos un comentario en el formulario de contacto formulario de contacto funcional.

La actividad ha permitido conocer varios lengujaes de programcion de los cuales desconocia comoelque fue PHP y una base de datos usando MyPhP Admin.

El sitio consta de dos páginas principales:
1 Inicio (`index.php`):Aqui se encuentra la infromacion basica del usuario y sus hobbies.
2 Contacto (`formulario.php`):Contiene un formulario para capturar Nombre, Correo y Mensaje.

## Funcionalidades Clave

Estructura: Uso de 2 páginas (`index.php` y `formulario.php`) y etiquetas HTML5 semánticas.
Diseño:Aplicación de estilos CSS para una presentación clara y agradable.
Formulario:Validación básica en cliente (HTML5) y en servidor (PHP).
Persistencia de Datos:Los mensajes enviados se guardan en una base de datos MySQL.
Feedback:Se muestra un mensaje de confirmación/error tras el envío del formulario.

## Estructura del Código

El proyecto está organizado de la siguiente manera:
deber_paginaweb/ ├── css/ │ └── estilos.css (Estilos de la pagina) ├── img/ (Foto de perfil) │ └── mi_foto.jpg

├── sesion.php (Aqui se da la conexion a la base de datos) ├── index.php (Bibliografia y los hobbies) ├── formulario.php (Página de contacto: Formulario) └── README.md
# Instrucciones de Uso (Entorno Local)

1 Iniciar Servidor: Abrir el Panel de Control de XAMPP e iniciar **Apache** y **MySQL**.
2 Base de Datos: Acceder a phpMyAdmin y crear:
     Una base de datos llamada `login_db` o cualquier nombre que desee denominarle.
     Una tabla dentro de ella llamada `bd_contacto` con las columnas: `id`, `nombre`, `correo`, `mensaje`, `fecha_envio`.
3 Acceso: Acceder al proyecto a través de la URL: `http://localhost/deber_paginaweb/index.php`
4 Prueba de Contacto: Navegar a **Contacto**, completar el formulario y enviarlo. El mensaje debe aparecer en la tabla `bd_contacto`.

## Enlace al Hosting

**[deberbibliobd.infinityfreeapp.com]**