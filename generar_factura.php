<?php
require('fpdf.php');

// Verificar si se recibieron datos del formulario
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Acceso no permitido.");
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
    die("Error: Por favor, complete todos los campos requeridos.");
}

// Calcular total
$total = $monto_principal + $comision + $impuestos;

// Generar número de factura único
$numero_factura = 'FAC-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Crear nueva instancia de FPDF
class FacturaPDF extends FPDF {
    function Header() {
        // Logo del banco
        $this->Image('img/logo.png', 10, 10, 50);
        
        // Título
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(0, 43, 92); // Color azul del banco
        $this->Cell(0, 20, 'J-Bank', 0, 1, 'R');
        
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 119, 182);
        $this->Cell(0, 8, 'Tu banco, tu confianza', 0, 1, 'R');
        $this->Cell(0, 8, 'Avenida La Paz, Edificio J-Bank', 0, 1, 'R');
        $this->Cell(0, 8, 'Tegucigalpa, Honduras', 0, 1, 'R');
        $this->Cell(0, 8, 'Tel: +504 2216-0000 | Email: contacto@jbank.com', 0, 1, 'R');
        
        $this->Ln(10);
        
        // Línea separadora
        $this->SetDrawColor(0, 119, 182);
        $this->SetLineWidth(0.5);
        $this->Line(10, 60, 200, 60);
        $this->Ln(10);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
        $this->Ln(5);
        $this->Cell(0, 10, 'Documento generado automáticamente por J-Bank', 0, 0, 'C');
    }
}

// Crear el PDF
$pdf = new FacturaPDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Título de la factura
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 15, 'FACTURA BANCARIA', 0, 1, 'C');
$pdf->Ln(5);

// Información de la factura
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Número de Factura:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $numero_factura, 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Fecha de Emisión:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, date('d/m/Y'), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Fecha de Servicio:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, date('d/m/Y', strtotime($fecha_servicio)), 0, 1);

if (!empty($periodo_facturacion)) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(0, 119, 182);
    $pdf->Cell(40, 8, 'Período:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 8, $periodo_facturacion, 0, 1);
}

$pdf->Ln(10);

// Información del cliente
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 10, 'INFORMACIÓN DEL CLIENTE', 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Nombre:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $nombre_cliente, 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'DNI:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $dni_cliente, 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Email:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $email_cliente, 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Teléfono:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $telefono_cliente, 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Dirección:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 8, $direccion_cliente, 0, 'L');

$pdf->Ln(10);

// Información del servicio
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 10, 'INFORMACIÓN DEL SERVICIO', 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Tipo de Servicio:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, ucfirst(str_replace('_', ' ', $tipo_servicio)), 0, 1);

if (!empty($numero_cuenta)) {
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(0, 119, 182);
    $pdf->Cell(40, 8, 'Número de Cuenta:', 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Cell(0, 8, $numero_cuenta, 0, 1);
}

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Descripción:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 8, $descripcion_servicio, 0, 'L');

$pdf->Ln(10);

// Tabla de conceptos
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 10, 'DETALLE DE CONCEPTOS', 0, 1);
$pdf->Ln(5);

// Encabezados de la tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(0, 119, 182);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(100, 10, 'Concepto', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Monto (L.)', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Total (L.)', 1, 1, 'C', true);

// Datos de la tabla
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFillColor(240, 240, 240);

$pdf->Cell(100, 10, 'Monto Principal', 1, 0, 'L', true);
$pdf->Cell(40, 10, number_format($monto_principal, 2), 1, 0, 'R', true);
$pdf->Cell(40, 10, number_format($monto_principal, 2), 1, 1, 'R', true);

if ($comision > 0) {
    $pdf->Cell(100, 10, 'Comisión', 1, 0, 'L');
    $pdf->Cell(40, 10, number_format($comision, 2), 1, 0, 'R');
    $pdf->Cell(40, 10, number_format($comision, 2), 1, 1, 'R');
}

if ($impuestos > 0) {
    $pdf->Cell(100, 10, 'Impuestos', 1, 0, 'L', true);
    $pdf->Cell(40, 10, number_format($impuestos, 2), 1, 0, 'R', true);
    $pdf->Cell(40, 10, number_format($impuestos, 2), 1, 1, 'R', true);
}

// Total
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(0, 43, 92);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(100, 10, 'TOTAL', 1, 0, 'C', true);
$pdf->Cell(40, 10, '', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'L. ' . number_format($total, 2), 1, 1, 'R', true);

$pdf->Ln(10);

// Información adicional
if (!empty($metodo_pago) || !empty($estado_pago) || !empty($observaciones)) {
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(0, 43, 92);
    $pdf->Cell(0, 10, 'INFORMACIÓN ADICIONAL', 0, 1);
    $pdf->Ln(5);
    
    if (!empty($metodo_pago)) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(0, 119, 182);
        $pdf->Cell(40, 8, 'Método de Pago:', 0, 0);
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(0, 8, ucfirst(str_replace('_', ' ', $metodo_pago)), 0, 1);
    }
    
    if (!empty($estado_pago)) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(0, 119, 182);
        $pdf->Cell(40, 8, 'Estado del Pago:', 0, 0);
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(0, 8, ucfirst($estado_pago), 0, 1);
    }
    
    if (!empty($observaciones)) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(0, 119, 182);
        $pdf->Cell(40, 8, 'Observaciones:', 0, 0);
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->MultiCell(0, 8, $observaciones, 0, 'L');
    }
}

$pdf->Ln(15);

// Pie de página con información legal
$pdf->SetFont('Arial', 'I', 10);
$pdf->SetTextColor(128);
$pdf->MultiCell(0, 8, 'Esta factura es un documento oficial de J-Bank. Para cualquier consulta, contacte a nuestro servicio al cliente al +504 2216-0000 o envíe un correo a contacto@jbank.com', 0, 'C');

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 8, '¡Gracias por confiar en J-Bank!', 0, 1, 'C');

// Generar el PDF y abrirlo
$filename = 'factura_' . $numero_factura . '_' . date('Y-m-d') . '.pdf';
$pdf->Output('D', $filename);

// También guardar una copia en el servidor
$pdf->Output('F', 'facturas/' . $filename);

// Redirigir de vuelta al formulario con mensaje de éxito
echo "<script>
    alert('Factura generada exitosamente: $filename');
    window.location.href = 'formulario_factura.html';
</script>";
?> 