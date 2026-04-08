<?php
// INFINITYFREE DATABASE CONNECTION
$host = 'sqlXXX.infinityfree.com';  // ← Palitan ng hostname mo (gaya ng sql106.infinityfree.com)
$dbname = 'epiz_XXXXXXXXX_barangayconnect';  // ← Palitan ng database name mo
$username = 'epiz_XXXXXXXXX';  // ← Palitan ng username mo
$password = 'YOUR_PASSWORD';  // ← Ilagay ang password mo

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>