<?php
// ============================================================
//  carrito.php  –  Carrito de Compras
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (!estaAutenticado()) {
    $_SESSION['redir_after_login'] = 'carrito.php';
    header('Location: login.php');
    exit;
}

$pdo = getDB();

$items = $pdo->prepare("
    SELECT c.id AS item_id, c.cantidad,
           p.id AS producto_id, p.nombre, p.precio, p.foto, p.cantidad AS stock
    FROM carrito c
    JOIN productos p ON p.id = c.producto_id
    WHERE c.usuario_id = ?
    ORDER BY c.agregado_en DESC
");
$items->execute([$_SESSION['usuario_id']]);
$carrito = $items->fetchAll();

$total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito));

$pageTitle = 'Carrito de Compras | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-cart3 text-gold me-2"></i>Carrito de Compras</h1>
    <p class="text-secondary mb-0">Revisa y finaliza tu pedido</p>
  </div>
</div>

<div class="container py-5">

  <?php if (empty($carrito)): ?>
  <div class="text-center py-5 fade-in-up">
    <i class="bi bi-cart-x text-muted" style="font-size:4rem"></i>
    <h3 class="mt-3 text-muted">Tu carrito está vacío</h3>
    <p class="text-secondary">Agrega productos desde el catálogo para continuar.</p>
    <a href="index.php" class="btn btn-gold px-4 py-2 mt-2">
      <i class="bi bi-grid me-2"></i>Ir al catálogo
    </a>
  </div>

  <?php else: ?>
  <div class="row g-4">

    <!-- Lista de ítems -->
    <div class="col-12 col-lg-8">
      <div id="cart-items-container">
        <?php foreach ($carrito as $item): ?>
        <div class="cart-item fade-in-up" id="cart-item-<?= $item['item_id'] ?>">
          <!-- Imagen -->
          <img src="<?= htmlspecialchars($item['foto']) ?>"
               alt="<?= htmlspecialchars($item['nombre']) ?>"
               onerror="this.src='assets/img/no-image.png'">

          <!-- Info -->
          <div class="flex-grow-1 min-w-0">
            <a href="producto.php?id=<?= $item['producto_id'] ?>"
               class="text-decoration-none">
              <h6 class="mb-1 text-truncate"><?= htmlspecialchars($item['nombre']) ?></h6>
            </a>
            <p class="text-secondary mb-2" style="font-size:.82rem">
              Precio unitario: <span class="text-gold">$<?= number_format($item['precio'], 2) ?></span>
            </p>

            <!-- Control cantidad -->
            <div class="qty-ctrl">
              <button onclick="changeQty(<?= $item['item_id'] ?>, -1)">
                <i class="bi bi-dash"></i>
              </button>
              <input type="number"
                     class="qty-input-cart"
                     data-item-id="<?= $item['item_id'] ?>"
                     value="<?= $item['cantidad'] ?>"
                     min="1"
                     max="<?= $item['stock'] ?>">
              <button onclick="changeQty(<?= $item['item_id'] ?>, 1)">
                <i class="bi bi-plus"></i>
              </button>
            </div>
          </div>

          <!-- Subtotal + Eliminar -->
          <div class="text-end d-flex flex-column align-items-end gap-2">
            <span class="price"
                  id="subtotal-<?= $item['item_id'] ?>"
                  data-subtotal="<?= $item['precio'] * $item['cantidad'] ?>">
              $<?= number_format($item['precio'] * $item['cantidad'], 2) ?>
            </span>
            <button class="btn btn-sm btn-remove-cart text-danger border-0 bg-transparent p-0"
                    data-item-id="<?= $item['item_id'] ?>">
              <i class="bi bi-trash3"></i>
            </button>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex justify-content-between mt-3">
        <a href="index.php" class="btn btn-dark-custom btn-sm">
          <i class="bi bi-arrow-left me-1"></i>Continuar comprando
        </a>
      </div>
    </div>

    <!-- Resumen del pedido -->
    <div class="col-12 col-lg-4">
      <div class="order-summary">
        <h5 class="mb-4">Resumen del pedido</h5>

        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Subtotal</span>
          <span id="cart-total">$<?= number_format($total, 2) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span class="text-secondary">Envío</span>
          <span class="text-gold">Gratis</span>
        </div>
        <hr class="border-secondary">
        <div class="d-flex justify-content-between mb-4">
          <strong>Total</strong>
          <strong class="price fs-5" id="cart-total">$<?= number_format($total, 2) ?></strong>
        </div>

        <a href="checkout.php" class="btn btn-gold w-100 py-2 mb-3">
          <i class="bi bi-bag-check me-2"></i>Finalizar Compra
        </a>
        <a href="index.php" class="btn btn-dark-custom w-100 py-2">
          <i class="bi bi-grid me-2"></i>Seguir comprando
        </a>

        <div class="mt-4 text-center">
          <i class="bi bi-shield-lock text-gold me-1"></i>
          <span class="text-secondary" style="font-size:.78rem">Pago seguro garantizado</span>
        </div>
      </div>
    </div>

  </div>
  <?php endif; ?>
</div>

<script>
function changeQty(itemId, delta) {
  const input = document.querySelector(`input[data-item-id="${itemId}"]`);
  if (!input) return;
  const newVal = Math.max(1, parseInt(input.value) + delta);
  input.value = newVal;
  input.dispatchEvent(new Event('change'));
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
