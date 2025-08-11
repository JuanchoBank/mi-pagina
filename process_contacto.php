<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string(trim($_POST['nombre']));
    $correo = $conn->real_escape_string(trim($_POST['correo']));
    $mensaje = $conn->real_escape_string(trim($_POST['mensaje']));

    if (empty($nombre) || empty($correo) || empty($mensaje)) {
        echo "Error: Por favor, completa todos los campos requeridos.";
    } else if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Error: El correo electrónico no es válido.";
    } else {
        $sql = "INSERT INTO mensajes_contacto (nombre, correo, mensaje) VALUES (?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sss", $nombre, $correo, $mensaje);

            if ($stmt->execute()) {
                echo "¡Mensaje enviado con éxito! Te responderemos pronto.";
            } else {
                echo "Error al guardar el mensaje: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?> 