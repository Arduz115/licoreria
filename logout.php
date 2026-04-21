<?php
// logout.php – Cierra sesión y redirige
require_once __DIR__ . '/config/auth.php';
cerrarSesion();
header('Location: index.php');
exit;
