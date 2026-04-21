<?php
// ============================================================
//  admin/historial_detalle.php  –  Detalle de un pedido
//  Accesible desde perfil.php (cliente) y admin (admin)
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

requiereLogin();

$pedidoId = (int)($_GET['id'] ?? 0);
$from     = $_GET['from'] ?? 'admin';   // 'perfil' o 'admin'

if (!$pedidoId) { header('Location: ../index.php'); exit; }

$pdo = getDB();

// Datos del pedido — admin ve todos, cliente solo los suyos
if (esAdmin()) {
    $stmt = $pdo->prepare("
        SELECT h.*, u.nombre AS cliente, u.correo, u.direccion_postal
        FROM historial_compras h
        JOIN usuarios u ON u.id = h.usuario_id
        WHERE h.id = ?
    ");
    $stmt->execute([$pedidoId]);
} else {
    $stmt = $pdo->prepare("
        SELECT h.*, u.nombre AS cliente, u.correo, u.direccion_postal
        FROM historial_compras h
        JOIN usuarios u ON u.id = h.usuario_id
        WHERE h.id = ? AND h.usuario_id = ?
    ");
    $stmt->execute([$pedidoId, $_SESSION['usuario_id']]);
}
$pedido = $stmt->fetch();

if (!$pedido) {
    header('Location: ../index.php');
    exit;
}

// Detalle de productos del pedido
$detalle = $pdo->prepare("
    SELECT d.cantidad, d.precio_unitario,
           p.nombre, p.foto, p.fabricante, p.origen
    FROM detalle_compras d
    JOIN productos p ON p.id = d.producto_id
    WHERE d.historial_id = ?
");
$detalle->execute([$pedidoId]);
$items = $detalle->fetchAll();

$backUrl = $from === 'perfil' ? '../perfil.php' : 'index.php?sec=historial';
$pageTitle = "Pedido #$pedidoId | El Barril";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div class="container d-flex align-items-center gap-3">
    <a href="<?= $backUrl ?>" class="btn btn-dark-custom btn-sm">
      <i class="bi bi-arrow-left"></i>
    </a>
    <div>
      <h1 class="mb-0">Pedido <span class="text-gold">#<?= $pedido['id'] ?></span></h1>
      <p class="text-secondary mb-0 small">
        <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?>
        &nbsp;·&nbsp;
        <span class="badge <?= $pedido['estado']==='completada'?'bg-success':'bg-danger' ?>">
          <?= ucfirst($pedido['estado']) ?>
        </span>
      </p>
    </div>
  </div>
</div>

<div class="container py-5">
  <div class="row g-4">

    <!-- Lista de productos del pedido -->
    <div class="col-12 col-lg-8">
      <h4 class="mb-4">Productos</h4>
      <?php foreach ($items as $item): ?>
      <div class="cart-item mb-3">
        <img src="<?= htmlspecialchars($item['foto']) ?>"
             alt="<?= htmlspecialchars($item['nombre']) ?>"
             onerror="this.src='../assets/img/no-image.png'">
        <div class="flex-grow-1 min-w-0">
          <h6 class="mb-1"><?= htmlspecialchars($item['nombre']) ?></h6>
          <p class="text-secondary mb-1" style="font-size:.8rem">
            <i class="bi bi-building me-1"></i><?= htmlspecialchars($item['fabricante']) ?>
            &nbsp;·&nbsp;
            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($item['origen']) ?>
          </p>
          <p class="text-secondary mb-0" style="font-size:.82rem">
            Precio unitario: <span class="text-gold">$<?= number_format($item['precio_unitario'],2) ?></span>
            &nbsp;·&nbsp; Cantidad: <strong><?= $item['cantidad'] ?></strong>
          </p>
        </div>
        <div class="text-end">
          <span class="price" style="font-size:1rem">
            $<?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
          </span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Resumen del pedido -->
    <div class="col-12 col-lg-4">
      <div class="order-summary">
        <h5 class="mb-4">Resumen</h5>

        <!-- Datos del cliente (solo admin) -->
        <?php if (esAdmin()): ?>
        <div class="mb-4 pb-3" style="border-bottom:1px solid var(--color-border)">
          <p class="text-secondary mb-1" style="font-size:.8rem;letter-spacing:.06em;text-transform:uppercase">Cliente</p>
          <strong><?= htmlspecialchars($pedido['cliente']) ?></strong><br>
          <small class="text-secondary"><?= htmlspecialchars($pedido['correo']) ?></small>
          <?php if (!empty($pedido['direccion_postal'])): ?>
          <p class="text-secondary mt-2 mb-0" style="font-size:.82rem">
            <i class="bi bi-geo-alt text-gold me-1"></i>
            <?= nl2br(htmlspecialchars($pedido['direccion_postal'])) ?>
          </p>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Subtotales -->
        <?php
          $subtotal = array_sum(array_map(fn($i) => $i['precio_unitario'] * $i['cantidad'], $items));
        ?>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Subtotal</span>
          <span>$<?= number_format($subtotal,2) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Envío</span>
          <span class="text-gold">Gratis</span>
        </div>
        <hr class="border-secondary">
        <div class="d-flex justify-content-between mb-4">
          <strong>Total</strong>
          <strong class="price fs-5">$<?= number_format($pedido['total'],2) ?></strong>
        </div>

        <div class="d-grid gap-2">
          <a href="<?= $backUrl ?>" class="btn btn-dark-custom py-2">
            <i class="bi bi-arrow-left me-2"></i>Regresar
          </a>
          <a href="../index.php" class="btn btn-outline-gold py-2">
            <i class="bi bi-grid me-2"></i>Seguir comprando
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
