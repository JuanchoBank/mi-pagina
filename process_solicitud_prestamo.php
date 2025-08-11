<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_completo = $conn->real_escape_string(trim($_POST['nombre_completo']));
    $correo_electronico = $conn->real_escape_string(trim($_POST['correo_electronico']));
    $telefono = $conn->real_escape_string(trim($_POST['telefono']));
    $tipo_prestamo = $conn->real_escape_string(trim($_POST['tipo_prestamo']));
    $monto_solicitado = $conn->real_escape_string(trim($_POST['monto_solicitado']));
    $plazo_meses = $conn->real_escape_string(trim($_POST['plazo_meses']));

    // Convertir a números
    $monto_solicitado = (float)$monto_solicitado;
    $plazo_meses = (int)$plazo_meses;

    if (empty($nombre_completo) || empty($correo_electronico) || empty($telefono) || empty($tipo_prestamo) || empty($monto_solicitado) || empty($plazo_meses)) {
        echo "Error: Por favor, completa todos los campos requeridos.";
    } else {
        $sql = "INSERT INTO solicitudes_prestamo (nombre_completo, correo_electronico, telefono, tipo_prestamo, monto_solicitado, plazo_meses) VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // 'sssd ds' indica que son strings, string, string, double, double, string (o int)
            $stmt->bind_param("sssdds", $nombre_completo, $correo_electronico, $telefono, $tipo_prestamo, $monto_solicitado, $plazo_meses);

            if ($stmt->execute()) {
                echo "¡Solicitud de préstamo enviada con éxito! Nos pondremos en contacto contigo.";
            } else {
                echo "Error al guardar la solicitud de préstamo: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?> 