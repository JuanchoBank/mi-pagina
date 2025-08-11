<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_completo = $conn->real_escape_string(trim($_POST['nombre_completo']));
    $correo_electronico = $conn->real_escape_string(trim($_POST['correo_electronico']));
    $telefono = $conn->real_escape_string(trim($_POST['telefono']));
    $tipo_cuenta = $conn->real_escape_string(trim($_POST['tipo_cuenta']));

    if (empty($nombre_completo) || empty($correo_electronico) || empty($telefono) || empty($tipo_cuenta)) {
        echo "Error: Por favor, completa todos los campos requeridos.";
    } else {
        $sql = "INSERT INTO solicitudes_cuenta (nombre_completo, correo_electronico, telefono, tipo_cuenta) VALUES (?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssss", $nombre_completo, $correo_electronico, $telefono, $tipo_cuenta);

            if ($stmt->execute()) {
                echo "¡Solicitud de cuenta enviada con éxito!";
            } else {
                echo "Error al guardar la solicitud de cuenta: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?> 