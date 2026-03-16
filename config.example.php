<?php
// config.php - Configuración de conexión a base de datos
// Copia este archivo como config.php y ajusta los valores

define('DB_HOST', 'localhost');
define('DB_NAME', 'tirasuma_db');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'TiraSuma');
define('TIMEZONE', 'America/Mexico_City');

date_default_timezone_set(TIMEZONE);

function getDBConnection() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    return $pdo;
}

function getConfig($clave, $default = null) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT valor FROM configuracion WHERE clave = ?");
    $stmt->execute([$clave]);
    $result = $stmt->fetch();
    return $result ? $result['valor'] : $default;
}

function formatMoney($amount) {
    $simbolo = getConfig('moneda_simbolo', '$');
    $decimales = (int)getConfig('decimales', 2);
    return $simbolo . number_format($amount, $decimales, '.', ',');
}

function jsonResponse($success, $data = [], $message = '') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}
?>
