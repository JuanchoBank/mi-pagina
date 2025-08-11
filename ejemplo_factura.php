<?php
require('fpdf.php');

// Datos de ejemplo para la factura
$datos_ejemplo = [
    'nombre_cliente' => 'Juan Carlos Pérez López',
    'dni_cliente' => '0801-1990-12345',
    'email_cliente' => 'juan.perez@email.com',
    'telefono_cliente' => '+504 9876-5432',
    'direccion_cliente' => 'Colonia Las Brisas, Calle Principal #123, Tegucigalpa, Honduras',
    'tipo_servicio' => 'cuenta_ahorro',
    'numero_cuenta' => '1234-5678-9012-3456',
    'fecha_servicio' => '2025-01-15',
    'periodo_facturacion' => 'Enero 2025',
    'monto_principal' => 2500.00,
    'tasa_interes' => 2.5,
    'comision' => 25.00,
    'impuestos' => 50.00,
    'descripcion_servicio' => 'Mantenimiento de cuenta de ahorro premium con beneficios especiales incluyendo transferencias ilimitadas, retiros sin comisión en cajeros propios, y acceso prioritario a servicios bancarios.',
    'metodo_pago' => 'debito_automatico',
    'estado_pago' => 'pendiente',
    'observaciones' => 'Cliente preferencial con 5 años de antigüedad. Aplicar descuento del 10% en comisiones por fidelidad.'
];

// Generar número de factura único
$numero_factura = 'FAC-2025-0001';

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
$pdf->Cell(0, 15, 'FACTURA BANCARIA - EJEMPLO', 0, 1, 'C');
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
$pdf->Cell(0, 8, date('d/m/Y', strtotime($datos_ejemplo['fecha_servicio'])), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Período:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $datos_ejemplo['periodo_facturacion'], 0, 1);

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
$pdf->Cell(0, 8, $datos_ejemplo['nombre_cliente'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'DNI:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $datos_ejemplo['dni_cliente'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Email:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $datos_ejemplo['email_cliente'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Teléfono:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $datos_ejemplo['telefono_cliente'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Dirección:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 8, $datos_ejemplo['direccion_cliente'], 0, 'L');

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
$pdf->Cell(0, 8, ucfirst(str_replace('_', ' ', $datos_ejemplo['tipo_servicio'])), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Número de Cuenta:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, $datos_ejemplo['numero_cuenta'], 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Descripción:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 8, $datos_ejemplo['descripcion_servicio'], 0, 'L');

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

$pdf->Cell(100, 10, 'Mantenimiento Cuenta Premium', 1, 0, 'L', true);
$pdf->Cell(40, 10, number_format($datos_ejemplo['monto_principal'], 2), 1, 0, 'R', true);
$pdf->Cell(40, 10, number_format($datos_ejemplo['monto_principal'], 2), 1, 1, 'R', true);

$pdf->Cell(100, 10, 'Comisión por Servicios', 1, 0, 'L');
$pdf->Cell(40, 10, number_format($datos_ejemplo['comision'], 2), 1, 0, 'R');
$pdf->Cell(40, 10, number_format($datos_ejemplo['comision'], 2), 1, 1, 'R');

$pdf->Cell(100, 10, 'Impuestos (ISV)', 1, 0, 'L', true);
$pdf->Cell(40, 10, number_format($datos_ejemplo['impuestos'], 2), 1, 0, 'R', true);
$pdf->Cell(40, 10, number_format($datos_ejemplo['impuestos'], 2), 1, 1, 'R', true);

// Total
$total = $datos_ejemplo['monto_principal'] + $datos_ejemplo['comision'] + $datos_ejemplo['impuestos'];
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(0, 43, 92);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(100, 10, 'TOTAL', 1, 0, 'C', true);
$pdf->Cell(40, 10, '', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'L. ' . number_format($total, 2), 1, 1, 'R', true);

$pdf->Ln(10);

// Información adicional
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 10, 'INFORMACIÓN ADICIONAL', 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Método de Pago:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, ucfirst(str_replace('_', ' ', $datos_ejemplo['metodo_pago'])), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Estado del Pago:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, ucfirst($datos_ejemplo['estado_pago']), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 119, 182);
$pdf->Cell(40, 8, 'Observaciones:', 0, 0);
$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->MultiCell(0, 8, $datos_ejemplo['observaciones'], 0, 'L');

$pdf->Ln(15);

// Pie de página con información legal
$pdf->SetFont('Arial', 'I', 10);
$pdf->SetTextColor(128);
$pdf->MultiCell(0, 8, 'Esta factura es un documento oficial de J-Bank. Para cualquier consulta, contacte a nuestro servicio al cliente al +504 2216-0000 o envíe un correo a contacto@jbank.com', 0, 'C');

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(0, 43, 92);
$pdf->Cell(0, 8, '¡Gracias por confiar en J-Bank!', 0, 1, 'C');

// Generar el PDF de ejemplo
$filename = 'factura_ejemplo_' . date('Y-m-d') . '.pdf';
$pdf->Output('D', $filename);

echo "<script>
    alert('Factura de ejemplo generada: $filename');
    window.location.href = 'formulario_factura.html';
</script>";
?> 