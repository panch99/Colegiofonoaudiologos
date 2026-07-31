<?php
/**
 * Configuración general del sitio y conexión a la base de datos
 * Colegio Profesional de Fonoaudiología - Pcia. de Santa Fe - 1° Circunscripción
 */

// ─── Configuración del sitio ───────────────────────────────────────────────
define('SITE_NAME',    'Colegio Profesional de Fonoaudiología');
define('SITE_ABBR',    'Colfonos Santa Fe');
define('SITE_URL',     'https://colfonosf.org.ar');
define('SITE_EMAIL',   'info@colfonosf.org.ar');
define('SITE_PHONE',   '(0342) 000-0000');
define('SITE_ADDRESS', 'Santa Fe, Argentina');

// ─── Configuración de base de datos ───────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'colfonosf_db');   // <-- cambiar por el nombre real
define('DB_USER',    'root');           // <-- cambiar por el usuario real
define('DB_PASS',    '');               // <-- cambiar por la contraseña real
define('DB_CHARSET', 'utf8mb4');

// ─── Paginación ────────────────────────────────────────────────────────────
define('RESULTS_PER_PAGE', 12);

// ─── Función de conexión PDO ───────────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En producción, loguear el error en lugar de mostrarlo
            error_log('DB Connection Error: ' . $e->getMessage());
            die(json_encode(['error' => 'No se pudo conectar a la base de datos.']));
        }
    }
    return $pdo;
}

// ─── Helper: escape HTML ───────────────────────────────────────────────────
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── Helper: valor seguro (null → '') ─────────────────────────────────────
function safe(?string $val, string $fallback = ''): string {
    $val = trim($val ?? '');
    return $val !== '' ? h($val) : $fallback;
}
