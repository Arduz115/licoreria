<?php
// ============================================================
//  contacto.php  –  Información de Contacto y About
// ============================================================
require_once __DIR__ . '/config/auth.php';

$enviado = false;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']  ?? '');
    $correo  = trim($_POST['correo']  ?? '');
    $asunto  = trim($_POST['asunto']  ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($nombre))  $errores[] = 'El nombre es requerido.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'Correo electrónico inválido.';
    if (empty($asunto))  $errores[] = 'El asunto es requerido.';
    if (empty($mensaje)) $errores[] = 'El mensaje no puede estar vacío.';

    if (empty($errores)) {
        // En producción: mail($to, $asunto, $mensaje, "From: $correo");
        // Por ahora solo simulamos el envío
        $enviado = true;
    }
}

$pageTitle = 'Contacto | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Page Header ──────────────────────────────────────── -->
<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-envelope text-gold me-2"></i>Contacto</h1>
    <p class="text-secondary mb-0">Estamos aquí para ayudarte con cualquier duda o pedido especial</p>
  </div>
</div>

<div class="container py-5">
  <div class="row g-5">

    <!-- ── Información ──────────────────────────────────── -->
    <div class="col-12 col-lg-5 fade-in-up">

      <!-- Sobre Nosotros -->
      <div class="form-card mb-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <i class="bi bi-cup-hot-fill text-gold fs-2"></i>
          <div>
            <h4 class="mb-0">El Barril</h4>
            <small class="text-secondary">Licorería Premium desde 2010</small>
          </div>
        </div>
        <p class="text-secondary" style="font-size:.9rem">
          En <strong class="text-gold">El Barril</strong> nos especializamos en la selección y distribución de
          licores premium de todo el mundo. Contamos con más de 35 productos cuidadosamente
          elegidos: whiskies escoceses e irlandeses, tequilas 100% agave, vodkas premium,
          rones añejos, gins artesanales, vinos y champagnes de las mejores regiones.
        </p>
        <p class="text-secondary" style="font-size:.9rem">
          Ofrecemos entrega a domicilio en toda la ciudad en un plazo de 24 horas. 
          También contamos con asesoría personalizada para regalos, eventos corporativos 
          y colecciones privadas.
        </p>
      </div>

      <!-- Datos de contacto -->
      <div class="form-card mb-4">
        <h5 class="mb-4 text-gold">Encuéntranos</h5>
        <ul class="list-unstyled" style="font-size:.9rem">
          <li class="d-flex align-items-start gap-3 mb-3">
            <i class="bi bi-geo-alt-fill text-gold mt-1 flex-shrink-0"></i>
            <div>
              <strong>Dirección</strong><br>
              <span class="text-secondary">Av. Principal 123, Col. Centro,<br>Guadalajara, Jalisco, C.P. 44100</span>
            </div>
          </li>
          <li class="d-flex align-items-start gap-3 mb-3">
            <i class="bi bi-telephone-fill text-gold mt-1 flex-shrink-0"></i>
            <div>
              <strong>Teléfonos</strong><br>
              <span class="text-secondary">+52 (33) 1234-5678 (oficina)<br>+52 (33) 9876-5432 (WhatsApp)</span>
            </div>
          </li>
          <li class="d-flex align-items-start gap-3 mb-3">
            <i class="bi bi-envelope-fill text-gold mt-1 flex-shrink-0"></i>
            <div>
              <strong>Correo electrónico</strong><br>
              <span class="text-secondary">ventas@elbarril.mx<br>soporte@elbarril.mx</span>
            </div>
          </li>
          <li class="d-flex align-items-start gap-3">
            <i class="bi bi-clock-fill text-gold mt-1 flex-shrink-0"></i>
            <div>
              <strong>Horario de atención</strong><br>
              <span class="text-secondary">Lunes a Sábado: 10:00 – 22:00 hrs<br>Domingos: 11:00 – 20:00 hrs</span>
            </div>
          </li>
        </ul>
      </div>

      <!-- Redes sociales -->
      <div class="form-card">
        <h5 class="mb-3 text-gold">Síguenos</h5>
        <div class="d-flex gap-3">
          <a href="#" class="btn btn-dark-custom d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
            <i class="bi bi-facebook text-gold"></i> Facebook
          </a>
          <a href="#" class="btn btn-dark-custom d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
            <i class="bi bi-instagram text-gold"></i> Instagram
          </a>
          <a href="#" class="btn btn-dark-custom d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
            <i class="bi bi-whatsapp text-gold"></i> WhatsApp
          </a>
        </div>
      </div>
    </div>

    <!-- ── Formulario de contacto ────────────────────────── -->
    <div class="col-12 col-lg-7 fade-in-up delay-1">
      <h4 class="mb-4">Envíanos un mensaje</h4>

      <?php if ($enviado): ?>
      <div class="alert alert-success mb-4">
        <i class="bi bi-check-circle me-2"></i>
        ¡Mensaje enviado correctamente! Te responderemos en menos de 24 horas.
      </div>
      <?php else: ?>

      <?php if (!empty($errores)): ?>
      <div class="alert alert-error mb-4">
        <ul class="mb-0 ps-3">
          <?php foreach ($errores as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="form-card">
        <form method="post" novalidate>

          <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6">
              <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
              <input type="text" name="nombre" class="form-control" required
                     value="<?= estaAutenticado() ? htmlspecialchars($_SESSION['nombre']) : '' ?>"
                     placeholder="Tu nombre">
            </div>
            <div class="col-12 col-sm-6">
              <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
              <input type="email" name="correo" class="form-control" required
                     value="<?= estaAutenticado() ? htmlspecialchars($_SESSION['correo']) : '' ?>"
                     placeholder="tu@correo.com">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Asunto <span class="text-danger">*</span></label>
            <select name="asunto" class="form-select">
              <option value="">— Selecciona un asunto —</option>
              <option>Consulta sobre un producto</option>
              <option>Pedido personalizado / regalo</option>
              <option>Evento corporativo</option>
              <option>Problema con un pedido</option>
              <option>Información de envíos</option>
              <option>Otro</option>
            </select>
          </div>

          <div class="mb-4">
            <label class="form-label">Mensaje <span class="text-danger">*</span></label>
            <textarea name="mensaje" class="form-control" rows="5" required
                      placeholder="Cuéntanos en qué podemos ayudarte…"></textarea>
          </div>

          <button type="submit" class="btn btn-gold px-4 py-2">
            <i class="bi bi-send me-2"></i>Enviar mensaje
          </button>
        </form>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- ── Política de venta responsable ──────────────────── -->
  <div class="mt-5 p-4" style="background:var(--color-card);border:1px solid var(--color-border);border-radius:var(--radius-card)">
    <div class="row align-items-center g-3">
      <div class="col-auto">
        <i class="bi bi-shield-check text-gold fs-2"></i>
      </div>
      <div class="col">
        <h6 class="mb-1 text-gold">Venta responsable de alcohol</h6>
        <p class="text-secondary mb-0" style="font-size:.85rem">
          En El Barril promovemos el consumo responsable de bebidas alcohólicas. 
          La venta y entrega de productos está <strong>estrictamente prohibida a menores de 18 años</strong>.
          Se podrá solicitar identificación oficial en el momento de la entrega. 
          <em>Beber con moderación.</em>
        </p>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
