<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar si se recibieron datos del formulario
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// Obtener y validar los datos del formulario
$nombre_cliente = isset($_POST['nombre_cliente']) ? trim($_POST['nombre_cliente']) : '';
$dni_cliente = isset($_POST['dni_cliente']) ? trim($_POST['dni_cliente']) : '';
$email_cliente = isset($_POST['email_cliente']) ? trim($_POST['email_cliente']) : '';
$telefono_cliente = isset($_POST['telefono_cliente']) ? trim($_POST['telefono_cliente']) : '';
$tipo_servicio = isset($_POST['tipo_servicio']) ? trim($_POST['tipo_servicio']) : '';
$numero_cuenta = isset($_POST['numero_cuenta']) ? trim($_POST['numero_cuenta']) : '';
$periodo_facturacion = isset($_POST['periodo_facturacion']) ? trim($_POST['periodo_facturacion']) : '';
$monto_principal = isset($_POST['monto_principal']) ? floatval($_POST['monto_principal']) : 0;
$comision = isset($_POST['comision']) ? floatval($_POST['comision']) : 0;
$descripcion_servicio = isset($_POST['descripcion_servicio']) ? trim($_POST['descripcion_servicio']) : '';
$tipo_servicio_factura = isset($_POST['tipo_servicio_factura']) ? trim($_POST['tipo_servicio_factura']) : '';

// Validar campos requeridos
if (empty($nombre_cliente) || empty($dni_cliente) || empty($email_cliente) || 
    empty($telefono_cliente) || empty($tipo_servicio) || empty($monto_principal) || 
    empty($descripcion_servicio)) {
    http_response_code(400);
    echo json_encode(['error' => 'Por favor, complete todos los campos requeridos.']);
    exit;
}

// Validar que la fecha de servicio sea válida
$fecha_servicio = isset($_POST['fecha_servicio']) ? trim($_POST['fecha_servicio']) : '';
if (empty($fecha_servicio)) {
    http_response_code(400);
    echo json_encode(['error' => 'La fecha del servicio es requerida.']);
    exit;
}

// Calcular total
$total = $monto_principal + $comision;

// Generar número de factura único
$numero_factura = 'FAC-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Crear HTML de la factura
$factura_html = generarFacturaServiciosHTML([
    'nombre_cliente' => $nombre_cliente,
    'dni_cliente' => $dni_cliente,
    'email_cliente' => $email_cliente,
    'telefono_cliente' => $telefono_cliente,
    'tipo_servicio' => $tipo_servicio,
    'numero_cuenta' => $numero_cuenta,
    'periodo_facturacion' => $periodo_facturacion,
    'fecha_servicio' => $fecha_servicio,
    'monto_principal' => $monto_principal,
    'comision' => $comision,
    'descripcion_servicio' => $descripcion_servicio,
    'tipo_servicio_factura' => $tipo_servicio_factura
], $numero_factura, $total);

// Guardar la factura en el servidor
$filename = 'factura_' . $numero_factura . '_' . date('Y-m-d') . '.html';
$filepath = 'facturas/' . $filename;

// Crear directorio si no existe
if (!is_dir('facturas')) {
    mkdir('facturas', 0755, true);
}

// Guardar archivo HTML
file_put_contents($filepath, $factura_html);

// Devolver respuesta exitosa
echo json_encode([
    'success' => true,
    'numero_factura' => $numero_factura,
    'filename' => $filename,
    'html' => $factura_html,
    'message' => 'Factura generada exitosamente'
]);

function generarFacturaServiciosHTML($data, $numeroFactura, $total) {
    $fechaActual = date('d/m/Y');
    
    $html = '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura ' . $numeroFactura . ' - J-Bank</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            color: #333; 
            max-width: 800px; 
            margin: 0 auto; 
            padding: 20px;
            background: white;
        }
        .factura-header { 
            text-align: center; 
            margin-bottom: 2rem; 
            padding-bottom: 1rem; 
            border-bottom: 3px solid #002B5C; 
        }
        .factura-logo { 
            max-width: 150px; 
            height: auto; 
            margin-bottom: 1rem; 
        }
        .factura-title { 
            font-size: 2rem; 
            color: #002B5C; 
            margin: 0; 
        }
        .factura-subtitle { 
            color: #0077b6; 
            font-size: 1.1rem; 
            margin: 0.5rem 0; 
        }
        .factura-info { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 2rem; 
            margin-bottom: 2rem; 
        }
        .info-section h3 { 
            color: #002B5C; 
            border-bottom: 2px solid #0077b6; 
            padding-bottom: 0.5rem; 
            margin-bottom: 1rem; 
        }
        .info-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 0.5rem; 
        }
        .info-label { 
            font-weight: bold; 
            color: #0077b6; 
        }
        .conceptos-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 2rem 0; 
        }
        .conceptos-table th { 
            background: #002B5C; 
            color: white; 
            padding: 1rem; 
            text-align: left; 
        }
        .conceptos-table td { 
            padding: 1rem; 
            border-bottom: 1px solid #ddd; 
        }
        .conceptos-table tr:nth-child(even) { 
            background: #f8f9fa; 
        }
        .total-row { 
            background: #002B5C !important; 
            color: white; 
            font-weight: bold; 
        }
        .factura-footer { 
            text-align: center; 
            margin-top: 2rem; 
            padding-top: 1rem; 
            border-top: 1px solid #ddd; 
            color: #666; 
        }
        @media print {
            body { margin: 0; padding: 15px; }
            .factura-header { page-break-after: avoid; }
        }
    </style>
</head>
<body>
    <div class="factura-header">
        <img src="img/logo.png" alt="Logo J-Bank" class="factura-logo">
        <h1 class="factura-title">J-BANK</h1>
        <p class="factura-subtitle">Tu banco, tu confianza</p>
        <p><strong>Factura de Servicio</strong></p>
    </div>

    <div class="factura-info">
        <div class="info-section">
            <h3>Información del Cliente</h3>
            <div class="info-row">
                <span class="info-label">Nombre:</span>
                <span>' . htmlspecialchars($data['nombre_cliente']) . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">DNI:</span>
                <span>' . htmlspecialchars($data['dni_cliente']) . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span>' . htmlspecialchars($data['email_cliente']) . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Teléfono:</span>
                <span>' . htmlspecialchars($data['telefono_cliente']) . '</span>
            </div>
        </div>
        
        <div class="info-section">
            <h3>Información de la Factura</h3>
            <div class="info-row">
                <span class="info-label">Número:</span>
                <span>' . $numeroFactura . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Fecha de Emisión:</span>
                <span>' . $fechaActual . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Fecha del Servicio:</span>
                <span>' . date('d/m/Y', strtotime($data['fecha_servicio'])) . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tipo de Servicio:</span>
                <span>' . htmlspecialchars($data['tipo_servicio_factura']) . '</span>
            </div>';

    if (!empty($data['numero_cuenta'])) {
        $html .= '<div class="info-row">
                <span class="info-label">Número de Cuenta:</span>
                <span>' . htmlspecialchars($data['numero_cuenta']) . '</span>
            </div>';
    }

    if (!empty($data['periodo_facturacion'])) {
        $html .= '<div class="info-row">
                <span class="info-label">Período:</span>
                <span>' . htmlspecialchars($data['periodo_facturacion']) . '</span>
            </div>';
    }

    $html .= '</div>
    </div>

    <table class="conceptos-table">
        <thead>
            <tr>
                <th>Concepto</th>
                <th>Descripción</th>
                <th>Monto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>' . htmlspecialchars($data['tipo_servicio']) . '</td>
                <td>' . htmlspecialchars($data['descripcion_servicio']) . '</td>
                <td>L ' . number_format($data['monto_principal'], 2) . '</td>
            </tr>';

    if ($data['comision'] > 0) {
        $html .= '<tr>
                <td>Comisión</td>
                <td>Comisión por servicio</td>
                <td>L ' . number_format($data['comision'], 2) . '</td>
            </tr>';
    }

    $html .= '<tr class="total-row">
                <td colspan="2"><strong>TOTAL</strong></td>
                <td><strong>L ' . number_format($total, 2) . '</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="factura-footer">
        <p><strong>J-Bank</strong></p>
        <p>Avenida La Paz, Edificio J-Bank, Tegucigalpa, Honduras</p>
        <p>Tel: +504 2216-0000 | Email: contacto@jbank.com</p>
        <p>Esta factura es un documento oficial de J-Bank</p>
    </div>
</body>
</html>';

    return $html;
}
?>
