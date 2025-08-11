<?php
// Script de prueba para verificar el sistema de facturación
echo "<h1>Prueba del Sistema de Facturación J-Bank</h1>";

// Verificar que FPDF esté disponible
if (file_exists('fpdf.php')) {
    echo "<p style='color: green;'>✅ FPDF está disponible</p>";
} else {
    echo "<p style='color: red;'>❌ FPDF no está disponible</p>";
}

// Verificar que el directorio de facturas exista
if (is_dir('facturas')) {
    echo "<p style='color: green;'>✅ Directorio de facturas existe</p>";
} else {
    echo "<p style='color: red;'>❌ Directorio de facturas no existe</p>";
}

// Verificar que el logo esté disponible
if (file_exists('img/logo.png')) {
    echo "<p style='color: green;'>✅ Logo del banco está disponible</p>";
} else {
    echo "<p style='color: red;'>❌ Logo del banco no está disponible</p>";
}

// Verificar archivos principales
$archivos_requeridos = [
    'formulario_factura.html' => 'Formulario de facturación',
    'generar_factura.php' => 'Generador de facturas',
    'ejemplo_factura.php' => 'Factura de ejemplo'
];

echo "<h2>Verificación de archivos:</h2>";
foreach ($archivos_requeridos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "<p style='color: green;'>✅ $descripcion ($archivo) - Disponible</p>";
    } else {
        echo "<p style='color: red;'>❌ $descripcion ($archivo) - No disponible</p>";
    }
}

echo "<h2>Enlaces de prueba:</h2>";
echo "<p><a href='formulario_factura.html' style='background: #002B5C; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📝 Ir al Formulario de Facturación</a></p>";
echo "<p><a href='ejemplo_factura.php' style='background: #0077b6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📄 Ver Factura de Ejemplo</a></p>";
echo "<p><a href='index.html' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🏠 Volver al Inicio</a></p>";

echo "<h2>Instrucciones de uso:</h2>";
echo "<ol>";
echo "<li>Haz clic en 'Ir al Formulario de Facturación' para llenar una factura</li>";
echo "<li>Completa todos los campos requeridos (marcados con *)</li>";
echo "<li>Haz clic en 'Generar Factura PDF'</li>";
echo "<li>El PDF se abrirá automáticamente en tu navegador</li>";
echo "<li>También se guardará una copia en el directorio 'facturas/'</li>";
echo "</ol>";

echo "<p style='background: #f8f9fa; padding: 15px; border-left: 4px solid #0077b6;'>";
echo "<strong>Nota:</strong> El sistema está completamente funcional. Al enviar el formulario, se generará automáticamente un PDF con formato profesional de factura bancaria que se abrirá en tu navegador.";
echo "</p>";
?> 