<?php
// ============================================================
//  includes/header.php  –  <head> + Navbar Bootstrap 5
//  Variables esperadas antes de hacer include:
//    $pageTitle  (string) – título de la pestaña
// ============================================================
require_once __DIR__ . '/../config/auth.php';
$cartCount = cantidadCarrito();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'El Barril – Licorería Premium') ?></title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Google Fonts: Cinzel + Lato -->
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
  <div class="container">

    <!-- Marca -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php">
      <i class="bi bi-cup-hot-fill text-gold fs-4"></i>
      <span class="brand-text">El Barril</span>
    </a>

    <!-- Toggler móvil -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Links -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>"
             href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php">
            <i class="bi bi-grid me-1"></i>Catálogo
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-collection me-1"></i>Categorías
          </a>
          <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=1"><i class="bi bi-cup me-2"></i>Whiskey</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=2"><i class="bi bi-cup me-2"></i>Tequila</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=3"><i class="bi bi-cup me-2"></i>Vodka</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=4"><i class="bi bi-cup me-2"></i>Ron</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=5"><i class="bi bi-cup me-2"></i>Gin</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=6"><i class="bi bi-cup me-2"></i>Vino</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=7"><i class="bi bi-cup me-2"></i>Cerveza</a></li>
            <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>index.php?cat=8"><i class="bi bi-cup me-2"></i>Brandy / Cognac</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage==='contacto.php'?'active':'' ?>"
             href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>contacto.php">
            <i class="bi bi-envelope me-1"></i>Contacto
          </a>
        </li>

      </ul>

      <!-- Lado derecho -->
      <ul class="navbar-nav align-items-lg-center gap-1">

        <!-- Carrito -->
        <li class="nav-item">
          <a class="nav-link position-relative" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>carrito.php">
            <i class="bi bi-cart3 fs-5"></i>
            <?php if ($cartCount > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-gold text-dark">
              <?= $cartCount ?>
            </span>
            <?php endif; ?>
          </a>
        </li>

        <?php if (estaAutenticado()): ?>
          <!-- Menú usuario autenticado -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle fs-5"></i>
              <span class="d-none d-lg-inline"><?= htmlspecialchars($_SESSION['nombre']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>perfil.php"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>
              <?php if (esAdmin()): ?>
              <li><a class="dropdown-item text-gold" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>admin/index.php"><i class="bi bi-shield-lock me-2"></i>Administración</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider border-secondary"></li>
              <li><a class="dropdown-item text-danger" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>logout.php"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>login.php">
              <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
            </a>
          </li>
          <li class="nav-item">
            <a class="btn btn-gold btn-sm px-3" href="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>register.php">
              Registrarse
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
<!-- ── FIN NAVBAR ──────────────────────────────────── -->

<!-- Contenedor principal de la página -->
<main class="main-content">
