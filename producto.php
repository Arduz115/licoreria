<?php
// ============================================================
//  producto.php  –  Detalle del Producto
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$pdo  = getDB();
$stmt = $pdo->prepare("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    JOIN categorias c ON c.id = p.categoria_id
    WHERE p.id = ? AND p.activo = 1
");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header('Location: index.php'); exit; }

// Productos relacionados (misma categoría)
$rel = $pdo->prepare("
    SELECT id, nombre, foto, precio
    FROM productos
    WHERE categoria_id = ? AND id != ? AND activo = 1
    LIMIT 4
");
$rel->execute([$p['categoria_id'], $id]);
$relacionados = $rel->fetchAll();

$pageTitle = htmlspecialchars($p['nombre']) . ' | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Catálogo</a></li>
      <li class="breadcrumb-item"><a href="index.php?cat=<?= $p['categoria_id'] ?>"><?= htmlspecialchars($p['categoria']) ?></a></li>
      <li class="breadcrumb-item active"><?= htmlspecialchars($p['nombre']) ?></li>
    </ol>
  </nav>

  <div class="row g-5">
    <!-- Imagen -->
    <div class="col-12 col-md-5 col-lg-4">
      <div class="product-detail-img">
        <img src="<?= htmlspecialchars($p['foto']) ?>"
             alt="<?= htmlspecialchars($p['nombre']) ?>"
             class="img-fluid"
             onerror="this.src='assets/img/no-image.png'">
      </div>
    </div>

    <!-- Info -->
    <div class="col-12 col-md-7 col-lg-8">
      <span class="badge bg-gold text-dark mb-2"><?= htmlspecialchars($p['categoria']) ?></span>
      <h1 class="mb-3" style="font-size:clamp(1.4rem,3vw,2rem)"><?= htmlspecialchars($p['nombre']) ?></h1>
      <p class="text-secondary"><?= htmlspecialchars($p['descripcion']) ?></p>

      <!-- Metadatos -->
      <div class="product-meta my-4">
        <span><i class="bi bi-building text-gold"></i> Fabricante: <strong><?= htmlspecialchars($p['fabricante']) ?></strong></span>
        <span><i class="bi bi-geo-alt text-gold"></i> Origen: <strong><?= htmlspecialchars($p['origen']) ?></strong></span>
        <span><i class="bi bi-droplet-half text-gold"></i> Graduación: <strong><?= $p['graduacion'] ?>% Vol.</strong></span>
        <span><i class="bi bi-box text-gold"></i> En stock: <strong class="<?= $p['cantidad']<=0?'text-danger':'' ?>"><?= $p['cantidad'] > 0 ? $p['cantidad'].' unidades' : 'Agotado' ?></strong></span>
      </div>

      <!-- Precio y botón -->
      <div class="d-flex align-items-center gap-4 mb-4">
        <div class="price" style="font-size:2.2rem">$<?= number_format($p['precio'], 2) ?></div>
      </div>

      <?php if ($p['cantidad'] > 0): ?>
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="d-flex align-items-center gap-2">
          <label class="form-label mb-0 text-secondary small">Cantidad:</label>
          <input type="number" id="qty-<?= $p['id'] ?>" class="form-control"
                 value="1" min="1" max="<?= $p['cantidad'] ?>"
                 style="width:80px">
        </div>
        <button class="btn btn-gold px-4 py-2 btn-add-cart" data-id="<?= $p['id'] ?>">
          <i class="bi bi-cart-plus me-2"></i>Agregar al carrito
        </button>
        <a href="carrito.php" class="btn btn-outline-gold px-4 py-2">
          <i class="bi bi-cart-check me-2"></i>Ver carrito
        </a>
      </div>
      <?php else: ?>
      <button class="btn btn-dark-custom px-4 py-2" disabled>
        <i class="bi bi-x-circle me-2"></i>Agotado
      </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- Productos relacionados -->
  <?php if (!empty($relacionados)): ?>
  <div class="mt-6 mt-5">
    <h3 class="mb-4">También te puede interesar</h3>
    <div class="row g-3">
      <?php foreach ($relacionados as $r): ?>
      <div class="col-6 col-sm-4 col-lg-3">
        <div class="product-card">
          <a href="producto.php?id=<?= $r['id'] ?>" class="card-img-wrap d-block">
            <img src="<?= htmlspecialchars($r['foto']) ?>"
                 alt="<?= htmlspecialchars($r['nombre']) ?>"
                 loading="lazy"
                 onerror="this.src='assets/img/no-image.png'">
          </a>
          <div class="card-body">
            <a href="producto.php?id=<?= $r['id'] ?>" class="text-decoration-none">
              <h5 class="card-title"><?= htmlspecialchars($r['nombre']) ?></h5>
            </a>
            <div class="card-footer-custom">
              <span class="price">$<?= number_format($r['precio'], 2) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
