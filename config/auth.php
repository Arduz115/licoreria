<?php
// ============================================================
//  config/auth.php  –  Helpers de sesión y autenticación
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

/** Verifica si el usuario está autenticado */
function estaAutenticado(): bool {
    return isset($_SESSION['usuario_id']);
}

/** Verifica si el usuario autenticado es administrador */
function esAdmin(): bool {
    return estaAutenticado() && ($_SESSION['rol'] ?? '') === 'admin';
}

/** Redirige al login si no está autenticado */
function requiereLogin(string $redirigirA = '/login.php'): void {
    if (!estaAutenticado()) {
        header("Location: $redirigirA");
        exit;
    }
}

/** Redirige al inicio si no es admin */
function requiereAdmin(): void {
    if (!esAdmin()) {
        header('Location: /index.php');
        exit;
    }
}

/** Inicia sesión guardando datos en $_SESSION */
function iniciarSesion(array $usuario): void {
    session_regenerate_id(true); // Previene session fixation
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['nombre']     = $usuario['nombre'];
    $_SESSION['correo']     = $usuario['correo'];
    $_SESSION['rol']        = $usuario['rol'];
}

/** Destruye la sesión completamente */
function cerrarSesion(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Cantidad total de ítems en el carrito del usuario actual.
 * Se usa en el navbar para mostrar el badge.
 */
function cantidadCarrito(): int {
    if (!estaAutenticado()) return 0;
    require_once __DIR__ . '/db.php';
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(cantidad),0) FROM carrito WHERE usuario_id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    return (int) $stmt->fetchColumn();
}
