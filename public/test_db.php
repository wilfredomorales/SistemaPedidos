<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=laestrella_pedidos', 'laestrella_pedidos', 'laestrella_pedidos');
    echo "Conexión exitosa!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>