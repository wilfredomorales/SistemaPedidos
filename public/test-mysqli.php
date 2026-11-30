<?php
// Configuración desde tu .env
$host = 'localhost';        // DB_HOST
$user = 'laestrella_pedidos';       // DB_USERNAME  
$password = 'laestrella_pedidos';  // DB_PASSWORD
$database = 'laestrella_pedidos';        // DB_DATABASE

// Intentar conexión con MySQLi
$mysqli = @new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    echo "❌ Error MySQLi: " . $mysqli->connect_error;
} else {
    echo "✅ CONEXIÓN EXITOSA con MySQLi";
    echo "<br>Versión MySQL: " . $mysqli->server_version;
    $mysqli->close();
}