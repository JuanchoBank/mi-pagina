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
$direccion_cliente = isset($_POST['direccion_cliente']) ? trim($_POST['direccion_cliente']) : '';
$tipo_servicio = isset($_POST['tipo_servicio']) ? trim($_POST['tipo_servicio']) : '';
$numero_cuenta = isset($_POST['numero_cuenta']) ? trim($_POST['numero_cuenta']) : '';
$fecha_servicio = isset($_POST['fecha_servicio']) ? trim($_POST['fecha_servicio']) : '';
$periodo_facturacion = isset($_POST['periodo_facturacion']) ? trim($_POST['periodo_facturacion']) : '';
$monto_principal = isset($_POST['monto_principal']) ? floatval($_POST['monto_principal']) : 0;
$tasa_interes = isset($_POST['tasa_interes']) ? floatval($_POST['tasa_interes']) : 0;
$comision = isset($_POST['comision']) ? floatval($_POST['comision']) : 0;
$impuestos = isset($_POST['impuestos']) ? floatval($_POST['impuestos']) : 0;
$descripcion_servicio = isset($_POST['descripcion_servicio']) ? trim($_POST['descripcion_servicio']) : '';
$metodo_pago = isset($_POST['metodo_pago']) ? trim($_POST['metodo_pago']) : '';
$estado_pago = isset($_POST['estado_pago']) ? trim($_POST['estado_pago']) : '';
$observaciones = isset($_POST['observaciones']) ? trim($_POST['observaciones']) : '';

// Validar campos requeridos
if (empty($nombre_cliente) || empty($dni_cliente) || empty($email_cliente) || 
    empty($telefono_cliente) || empty($direccion_cliente) || empty($tipo_servicio) || 
    empty($fecha_servicio) || empty($monto_principal) || empty($descripcion_servicio)) {
    http_response_code(400);
    echo json_encode(['error' => 'Por favor, complete todos los campos requeridos.']);
    exit;
}

// Calcular total
$total = $monto_principal + $comision + $impuestos;

// Generar número de factura único
$numero_factura = 'FAC-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Crear HTML de la factura
$factura_html = generarFacturaHTML([
    'nombre_cliente' => $nombre_cliente,
    'dni_cliente' => $dni_cliente,
    'email_cliente' => $email_cliente,
    'telefono_cliente' => $telefono_cliente,
    'direccion_cliente' => $direccion_cliente,
    'tipo_servicio' => $tipo_servicio,
    'numero_cuenta' => $numero_cuenta,
    'fecha_servicio' => $fecha_servicio,
    'periodo_facturacion' => $periodo_facturacion,
    'monto_principal' => $monto_principal,
    'tasa_interes' => $tasa_interes,
    'comision' => $comision,
    'impuestos' => $impuestos,
    'descripcion_servicio' => $descripcion_servicio,
    'metodo_pago' => $metodo_pago,
    'estado_pago' => $estado_pago,
    'observaciones' => $observaciones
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

function generarFacturaHTML($data, $numeroFactura, $total) {
    $fechaActual = date('d/m/Y');
    $fechaServicio = date('d/m/Y', strtotime($data['fecha_servicio']));
    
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
        <img src="img/logo.png" alt="J-Bank Logo" class="factura-logo">
        <h1 class="factura-title">FACTURA BANCARIA</h1>
        <p class="factura-subtitle">Tu banco, tu confianza</p>
        <p>Avenida La Paz, Edificio J-Bank<br>
        Tegucigalpa, Honduras<br>
        Tel: +504 2216-0000 | Email: contacto@jbank.com</p>
    </div>
    
    <div class="factura-info">
        <div class="info-section">
            <h3>📋 Información de la Factura</h3>
            <div class="info-row">
                <span class="info-label">Número de Factura:</span>
                <span>' . $numeroFactura . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Fecha de Emisión:</span>
                <span>' . $fechaActual . '</span>
            </div>
            <div class="info-row">
                <span class="info-label">Fecha de Servicio:</span>
                <span>' . $fechaServicio . '</span>
            </div>';
    
    if (!empty($data['periodo_facturacion'])) {
        $html .= '
            <div class="info-row">
                <span class="info-label">Período:</span>
                <span>' . htmlspecialchars($data['periodo_facturacion']) . '</span>
            </div>';
    }
    
    $html .= '
        </div>
        
        <div class="info-section">
            <h3>👤 Información del Cliente</h3>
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
            <div class="info-row">
                <span class="info-label">Dirección:</span>
                <span>' . htmlspecialchars($data['direccion_cliente']) . '</span>
            </div>
        </div>
    </div>
    
    <div class="info-section">
        <h3>💳 Información del Servicio</h3>
        <div class="info-row">
            <span class="info-label">Tipo de Servicio:</span>
            <span>' . ucwords(str_replace('_', ' ', $data['tipo_servicio'])) . '</span>
        </div>';
    
    if (!empty($data['numero_cuenta'])) {
        $html .= '
        <div class="info-row">
            <span class="info-label">Número de Cuenta:</span>
            <span>' . htmlspecialchars($data['numero_cuenta']) . '</span>
        </div>';
    }
    
    $html .= '
        <div class="info-row">
            <span class="info-label">Descripción:</span>
            <span>' . htmlspecialchars($data['descripcion_servicio']) . '</span>
        </div>
    </div>
    
    <table class="conceptos-table">
        <thead>
            <tr>
                <th>Concepto</th>
                <th>Monto (L.)</th>
                <th>Total (L.)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Monto Principal</td>
                <td>L. ' . number_format($data['monto_principal'], 2) . '</td>
                <td>L. ' . number_format($data['monto_principal'], 2) . '</td>
            </tr>';
    
    if ($data['comision'] > 0) {
        $html .= '
            <tr>
                <td>Comisión</td>
                <td>L. ' . number_format($data['comision'], 2) . '</td>
                <td>L. ' . number_format($data['comision'], 2) . '</td>
            </tr>';
    }
    
    if ($data['impuestos'] > 0) {
        $html .= '
            <tr>
                <td>Impuestos</td>
                <td>L. ' . number_format($data['impuestos'], 2) . '</td>
                <td>L. ' . number_format($data['impuestos'], 2) . '</td>
            </tr>';
    }
    
    $html .= '
            <tr class="total-row">
                <td><strong>TOTAL</strong></td>
                <td></td>
                <td><strong>L. ' . number_format($total, 2) . '</strong></td>
            </tr>
        </tbody>
    </table>';
    
    if (!empty($data['metodo_pago']) || !empty($data['estado_pago']) || !empty($data['observaciones'])) {
        $html .= '
    <div class="info-section">
        <h3>📝 Información Adicional</h3>';
        
        if (!empty($data['metodo_pago'])) {
            $html .= '
        <div class="info-row">
            <span class="info-label">Método de Pago:</span>
            <span>' . ucwords(str_replace('_', ' ', $data['metodo_pago'])) . '</span>
        </div>';
        }
        
        if (!empty($data['estado_pago'])) {
            $html .= '
        <div class="info-row">
            <span class="info-label">Estado del Pago:</span>
            <span>' . ucfirst($data['estado_pago']) . '</span>
        </div>';
        }
        
        if (!empty($data['observaciones'])) {
            $html .= '
        <div class="info-row">
            <span class="info-label">Observaciones:</span>
            <span>' . htmlspecialchars($data['observaciones']) . '</span>
        </div>';
        }
        
        $html .= '
    </div>';
    }
    
    $html .= '
    
    <div class="factura-footer">
        <p><strong>Esta factura es un documento oficial de J-Bank.</strong><br>
        Para cualquier consulta, contacte a nuestro servicio al cliente al +504 2216-0000 o envíe un correo a contacto@jbank.com</p>
        <p><strong>¡Gracias por confiar en J-Bank!</strong></p>
    </div>
</body>
</html>';
    
    return $html;
}
?>
