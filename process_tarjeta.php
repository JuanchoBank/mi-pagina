<?php
// Configura la dirección de correo electrónico a la que se enviarán los datos
$to = "duronriveralizzyabigail@gmail.com"; // CAMBIA ESTO A TU DIRECCIÓN DE CORREO REAL
$subject = "Nueva Solicitud de Tarjeta J-Bank";

// Verificar si la solicitud es un POST y si los campos necesarios están presentes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recuperar y sanear los datos del formulario
    $nombre_completo = htmlspecialchars(trim($_POST['nombre_completo']));
    $correo_electronico = htmlspecialchars(trim($_POST['correo_electronico']));
    $telefono = htmlspecialchars(trim($_POST['telefono']));
    $tipo_tarjeta = htmlspecialchars(trim($_POST['tipo_tarjeta']));

    // Validar que los campos no estén vacíos (validación básica)
    if (empty($nombre_completo) || empty($correo_electronico) || empty($telefono) || empty($tipo_tarjeta)) {
        echo "Error: Por favor, completa todos los campos requeridos.";
    } else {
        // Construir el cuerpo del correo electrónico
        $message = "Detalles de la solicitud de tarjeta:

";
        $message .= "Nombre Completo: " . $nombre_completo . "
";
        $message .= "Correo Electrónico: " . $correo_electronico . "
";
        $message .= "Teléfono: " . $telefono . "
";
        $message .= "Tipo de Tarjeta: " . $tipo_tarjeta . "
";
        $message .= "Fecha de Solicitud: " . date("Y-m-d H:i:s") . "
";

        // Cabeceras del correo electrónico
        $headers = "From: webmaster@jbank.com
";
        $headers .= "Reply-To: " . $correo_electronico . "
";
        $headers .= "Content-type: text/plain; charset=UTF-8
";

        // Enviar el correo electrónico
        if (mail($to, $subject, $message, $headers)) {
            echo "¡Solicitud de tarjeta enviada con éxito por correo electrónico!";
        } else {
            echo "Error al enviar la solicitud por correo electrónico. Inténtalo de nuevo más tarde.";
            // Para depuración, puedes ver el error de PHP si está configurado para mostrar errores
            // error_log("Failed to send email for card application from " . $correo_electronico);
        }
    }
} else {
    // Si alguien intenta acceder directamente a este archivo sin un POST
    echo "Acceso no permitido.";
}
?> 