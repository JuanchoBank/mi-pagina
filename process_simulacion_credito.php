<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto_solicitado = $conn->real_escape_string(trim($_POST['monto_solicitado']));
    $plazo_meses = $conn->real_escape_string(trim($_POST['plazo_meses']));
    $ingresos_mensuales = $conn->real_escape_string(trim($_POST['ingresos_mensuales']));

    // Convertir a números flotantes para asegurarse
    $monto_solicitado = (float)$monto_solicitado;
    $plazo_meses = (int)$plazo_meses;
    $ingresos_mensuales = (float)$ingresos_mensuales;

    if (empty($monto_solicitado) || empty($plazo_meses) || empty($ingresos_mensuales)) {
        echo "Error: Por favor, completa todos los campos requeridos.";
    } else {
        $sql = "INSERT INTO simulaciones_credito (monto_solicitado, plazo_meses, ingresos_mensuales) VALUES (?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // 'dds' indica que los parámetros son double, double, string (o int, int, double)
            // MySQLi es flexible con enteros y floats en d
            $stmt->bind_param("dds", $monto_solicitado, $plazo_meses, $ingresos_mensuales);

            if ($stmt->execute()) {
                echo "¡Simulación de crédito guardada con éxito!";
            } else {
                echo "Error al guardar la simulación de crédito: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?> 