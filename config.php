<?php

// Detalles de conexión a la base de datos MySQL
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Usuario predeterminado de XAMPP
define('DB_PASSWORD', '');     // Contraseña predeterminada de XAMPP (vacía)
define('DB_NAME', 'jbank_db');

// Intentar establecer una conexión con la base de datos
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($conn->connect_error){
    die("ERROR: No se pudo conectar a la base de datos. " . $conn->connect_error);
}

?> 