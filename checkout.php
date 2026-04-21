<?php
// ============================================================
//  checkout.php  –  Finalizar Compra
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (!estaAutenticado()) {
    $_SESSION['redir_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}

$pdo = getDB();
$uid = $_SESSION['usuario_id'];

// Cargar carrito
$stmt = $pdo->prepare("
    SELECT c.id AS item_id, c.cantidad,
           p.id AS pid, p.nombre, p.precio, p.foto, p.cantidad AS stock
    FROM carrito c
    JOIN productos p ON p.id = c.producto_id
    WHERE c.usuario_id = ?
");
$stmt->execute([$uid]);
$carrito = $stmt->fetchAll();

if (empty($carrito)) {
    header('Location: carrito.php');
    exit;
}

$total  = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito));
$errors = [];
$done   = false;
$pedidoId = null;

// Datos del usuario
$userStmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$userStmt->execute([$uid]);
$user = $userStmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar stock nuevamente antes de confirmar
    foreach ($carrito as $item) {
        if ($item['cantidad'] > $item['stock']) {
            $errors[] = "Stock insuficiente para: {$item['nombre']} (disponibles: {$item['stock']})";
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Insertar historial de compra
            $ins = $pdo->prepare("INSERT INTO historial_compras (usuario_id, total) VALUES (?, ?)");
            $ins->execute([$uid, $total]);
            $pedidoId = $pdo->lastInsertId();

            // 2. Insertar detalles + actualizar inventario
            $detStmt  = $pdo->prepare("INSERT INTO detalle_compras (historial_id, producto_id, cantidad, precio_unitario) VALUES (?,?,?,?)");
            $stockStmt = $pdo->prepare("UPDATE productos SET cantidad = cantidad - ? WHERE id = ?");

            foreach ($carrito as $item) {
                $detStmt->execute([$pedidoId, $item['pid'], $item['cantidad'], $item['precio']]);
                $stockStmt->execute([$item['cantidad'], $item['pid']]);
            }

            // 3. Vaciar carrito
            $pdo->prepare("DELETE FROM carrito WHERE usuario_id = ?")->execute([$uid]);

            $pdo->commit();
            $done = true;

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Ocurrió un error al procesar la compra. Intenta nuevamente.';
        }
    }
}

$pageTitle = 'Finalizar Compra | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-bag-check text-gold me-2"></i>Finalizar Compra</h1>
  </div>
</div>

<div class="container py-5" style="max-width:900px">

  <?php if ($done): ?>
  <!-- ── Confirmación ── -->
  <div class="text-center py-5 fade-in-up">
    <div class="mb-4">
      <i class="bi bi-check-circle-fill text-gold" style="font-size:4rem"></i>
    </div>
    <h2 class="mb-2">¡Pedido confirmado!</h2>
    <p class="text-secondary mb-1">Tu pedido <strong class="text-gold">#<?= $pedidoId ?></strong> ha sido procesado correctamente.</p>
    <p class="text-secondary mb-5">Total cobrado: <strong class="text-gold">$<?= number_format($total, 2) ?></strong></p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="index.php" class="btn btn-gold px-4 py-2">
        <i class="bi bi-grid me-2"></i>Seguir comprando
      </a>
      <a href="perfil.php" class="btn btn-outline-gold px-4 py-2">
        <i class="bi bi-clock-history me-2"></i>Ver mis pedidos
      </a>
    </div>
  </div>

  <?php else: ?>

  <?php if (!empty($errors)): ?>
  <div class="alert alert-error mb-4">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
  </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- Datos de envío -->
    <div class="col-12 col-md-7">
      <h4 class="mb-3">Datos de entrega</h4>
      <div class="form-card mb-4">
        <div class="mb-2">
          <span class="text-secondary small">Nombre:</span>
          <strong class="d-block"><?= htmlspecialchars($user['nombre']) ?></strong>
        </div>
        <div class="mb-2">
          <span class="text-secondary small">Correo:</span>
          <strong class="d-block"><?= htmlspecialchars($user['correo']) ?></strong>
        </div>
        <div class="mb-0">
          <span class="text-secondary small">Dirección:</span>
          <strong class="d-block"><?= nl2br(htmlspecialchars($user['direccion_postal'] ?? 'No especificada')) ?></strong>
        </div>
        <a href="perfil.php" class="btn btn-dark-custom btn-sm mt-3">
          <i class="bi bi-pencil me-1"></i>Editar datos
        </a>
      </div>

      <h4 class="mb-3">Productos del pedido</h4>
      <?php foreach ($carrito as $item): ?>
      <div class="cart-item mb-2">
        <img src="<?= htmlspecialchars($item['foto']) ?>"
             alt="<?= htmlspecialchars($item['nombre']) ?>"
             onerror="this.src='assets/img/no-image.png'">
        <div class="flex-grow-1">
          <h6 class="mb-1" style="font-size:.9rem"><?= htmlspecialchars($item['nombre']) ?></h6>
          <span class="text-secondary small">Cantidad: <?= $item['cantidad'] ?></span>
        </div>
        <span class="price" style="font-size:.95rem">
          $<?= number_format($item['precio'] * $item['cantidad'], 2) ?>
        </span>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Resumen y confirmar -->
    <div class="col-12 col-md-5">
      <div class="order-summary">
        <h5 class="mb-4">Resumen</h5>
        <?php foreach ($carrito as $item): ?>
        <div class="d-flex justify-content-between mb-2" style="font-size:.85rem">
          <span class="text-secondary text-truncate me-2" style="max-width:180px"><?= htmlspecialchars($item['nombre']) ?></span>
          <span>× <?= $item['cantidad'] ?></span>
        </div>
        <?php endforeach; ?>
        <hr class="border-secondary">
        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Subtotal</span>
          <span>$<?= number_format($total, 2) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Envío</span>
          <span class="text-gold">Gratis</span>
        </div>
        <hr class="border-secondary">
        <div class="d-flex justify-content-between mb-4">
          <strong>Total</strong>
          <strong class="price fs-5">$<?= number_format($total, 2) ?></strong>
        </div>

        <form method="post">
          <button type="submit" class="btn btn-gold w-100 py-2">
            <i class="bi bi-lock me-2"></i>Confirmar y pagar
          </button>
        </form>
        <a href="carrito.php" class="btn btn-dark-custom w-100 py-2 mt-2">
          <i class="bi bi-arrow-left me-1"></i>Volver al carrito
        </a>
      </div>
    </div>

  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
