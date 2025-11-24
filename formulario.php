<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'sesion.php'; 
$mensaje_confirmacion = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $correo = htmlspecialchars(trim($_POST['correo']));
    $mensaje = htmlspecialchars(trim($_POST['mensaje']));

    if (!empty($nombre) && !empty($correo) && !empty($mensaje) && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("INSERT INTO bd_contacto (nombre, correo, mensaje, fecha_envio) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $nombre, $correo, $mensaje);

        if ($stmt->execute()) {
            $mensaje_confirmacion = "<p class='success-message'>¡Gracias por tu mensaje, $nombre!</p>";
        } else {
            $mensaje_confirmacion = "<p class='error-message'>No se pudo enviar el mensaje. Por favor, inténtalo de nuevo.</p>";
        }

        $stmt->close();
    } else {
        $mensaje_confirmacion = "<p class='error-message'>Completa todos los campos.</p>";
    }
}

if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Sitio Personal - Contacto</title>
    <link rel="stylesheet" href="estilos.css"> 
</head>
<body>
    <header>
        <h1>Contactate</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="formulario.php">Contacto</a></li> 
            </ul>
        </nav>
    </header>

    <main>
        <section id="formulario-contacto">
            <h2>Envía un Mensaje</h2>
            <?php echo $mensaje_confirmacion; ?>
            <form action="formulario.php" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>

                <label for="mensaje">Mensaje:</label>
                <textarea id="mensaje" name="mensaje" rows="6" required></textarea>

                <button type="submit">Enviar Comentario</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; Roberto Reinoso, Fecha de publicacion: 2025.</p>
    </footer>
</body>
</html>