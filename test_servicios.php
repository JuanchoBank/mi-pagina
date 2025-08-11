<?php
echo "PHP está funcionando correctamente";
echo "<br>Versión de PHP: " . phpversion();
echo "<br>Directorio actual: " . getcwd();
echo "<br>Directorio facturas existe: " . (is_dir('facturas') ? 'Sí' : 'No');
echo "<br>Permisos de escritura en facturas: " . (is_writable('facturas') ? 'Sí' : 'No');
?>
