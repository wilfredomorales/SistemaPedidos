<?php
// check.php - Verificar estado del servidor
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Extensions loaded: <br>";

$extensions = ['pdo_mysql', 'pdo_pgsql', 'mysqlnd', 'pdo'];
foreach ($extensions as $ext) {
    echo $ext . ': ' . (extension_loaded($ext) ? '✅' : '❌') . '<br>';
}

// Probemos conexión
try {
    $pdo = new PDO('mysql:host=' . env('DB_HOST') . ';dbname=' . env('DB_DATABASE'), 
                  env('DB_USERNAME'), 
                  env('DB_PASSWORD'));
    echo "✅ MySQL Connection: SUCCESS";
} catch (PDOException $e) {
    echo "❌ MySQL Connection: " . $e->getMessage();
}