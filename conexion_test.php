<?php
require_once 'config.php';
try {
    $db = conectarDB();
    echo "✅ Conexión OK";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}