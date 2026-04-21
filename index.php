<?php
// ============================================================
//  index.php  –  Catálogo de Productos
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

$pdo = getDB();

/* ── Parámetros de filtro / búsqueda ────────────────── */
$catId  = isset($_GET['cat'])   ? (int)$_GET['cat']   : 0;
$buscar = isset($_GET['q'])     ? trim($_GET['q'])     : '';
$orden  = isset($_GET['orden']) ? $_GET['orden']       : 'nombre';
$page   = max(1, isset($_GET['p']) ? (int)$_GET['p'] : 1);
$perPage = 12;
$offset  = ($page - 1) * $perPage;

/* ── Categorías (para el filtro bar) ───────────────── */
$cats = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

/* ── Consulta de productos ──────────────────────────── */
$where = ['p.activo = 1'];
$params = [];

if ($catId > 0) {
    $where[] = 'p.categoria_id = ?';
    $params[] = $catId;
}
if ($buscar !== '') {
    $where[] = '(p.nombre LIKE ? OR p.fabricante LIKE ? OR p.descripcion LIKE ?)';
    $like = "%$buscar%";
    $params = array_merge($params, [$like, $like, $like]);
}

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderMap = [
    'nombre'    => 'p.nombre ASC',
    'precio_asc'  => 'p.precio ASC',
    'precio_desc' => 'p.precio DESC',
];
$orderSQL = $orderMap[$orden] ?? 'p.nombre ASC';

// Total para paginación
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM productos p $whereSQL");
$countStmt->execute($params);
$total     = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));

// Productos de la página
$stmt = $pdo->prepare("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    JOIN categorias c ON c.id = p.categoria_id
    $whereSQL
    ORDER BY $orderSQL
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$productos = $stmt->fetchAll();

/* ── Nombre de categoría actual ─────────────────────── */
$catNombre = '';
if ($catId > 0) {
    foreach ($cats as $c) {
        if ((int)$c['id'] === $catId) { $catNombre = $c['nombre']; break; }
    }
}

$pageTitle = $catNombre ? "Catálogo – $catNombre | El Barril" : "Catálogo | El Barril";
require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Hero ─────────────────────────────────────────── -->
<?php if (!$catId && !$buscar): ?>
<section class="hero">
  <div class="container position-relative">
    <p class="hero-eyebrow">Bienvenido a</p>
    <h1 class="mb-3">El Barril<br><span class="text-gold">Licorería Premium</span></h1>
    <p class="mb-4">Las mejores marcas internacionales de whiskey, tequila, vodka, ron, gin, vino y más. Envío a domicilio en 24 h.</p>
    <a href="#catalogo" class="btn btn-gold px-4 py-2 me-2">Ver Catálogo</a>
    <?php if (!estaAutenticado()): ?>
    <a href="register.php" class="btn btn-outline-gold px-4 py-2">Crear Cuenta</a>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ── Filtro Bar ────────────────────────────────────── -->
<div class="filter-bar" id="catalogo">
  <div class="container">
    <div class="d-flex align-items-center gap-2 flex-nowrap overflow-auto pb-1">
      <a href="index.php" class="filter-btn <?= !$catId ? 'active' : '' ?>">Todos</a>
      <?php foreach ($cats as $c): ?>
      <a href="index.php?cat=<?= $c['id'] ?><?= $buscar ? '&q='.urlencode($buscar) : '' ?>"
         class="filter-btn <?= (int)$c['id'] === $catId ? 'active' : '' ?>">
        <?= htmlspecialchars($c['nombre']) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ── Contenido principal ──────────────────────────── -->
<div class="container py-5">

  <!-- Barra de búsqueda + orden -->
  <div class="row align-items-center mb-4 g-3">
    <div class="col-12 col-md-5">
      <form method="get" action="index.php" class="d-flex gap-2">
        <?php if ($catId): ?><input type="hidden" name="cat" value="<?= $catId ?>"> <?php endif; ?>
        <input type="search" id="search-input" name="q" class="form-control"
               placeholder="Buscar producto, marca…" value="<?= htmlspecialchars($buscar) ?>">
        <button type="submit" class="btn btn-gold px-3"><i class="bi bi-search"></i></button>
      </form>
    </div>
    <div class="col-6 col-md-3 ms-md-auto">
      <select name="orden" id="orden-select" class="form-select"
              onchange="location.href=this.value">
        <?php
        $base = 'index.php?' . ($catId ? "cat=$catId&" : '') . ($buscar ? "q=".urlencode($buscar)."&" : '');
        foreach (['nombre'=>'Nombre A–Z','precio_asc'=>'Precio ↑','precio_desc'=>'Precio ↓'] as $v=>$l): ?>
        <option value="<?= $base ?>orden=<?= $v ?>" <?= $orden===$v?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-auto">
      <p class="text-secondary small mb-0 text-end">
        <?= $total ?> producto<?= $total!==1?'s':'' ?>
        <?= $catNombre ? "en <strong class='text-gold'>$catNombre</strong>" : '' ?>
      </p>
    </div>
  </div>

  <?php if (empty($productos)): ?>
  <div class="text-center py-5">
    <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
    <h4 class="text-muted">Sin resultados</h4>
    <p class="text-secondary">Prueba con otro término o categoría.</p>
    <a href="index.php" class="btn btn-outline-gold">Ver todo el catálogo</a>
  </div>
  <?php else: ?>

  <!-- Grid de productos -->
  <div class="row g-3 g-xl-4">
    <?php foreach ($productos as $i => $p): ?>
    <div class="col-6 col-sm-4 col-lg-3 col-xl-2-4 product-card-wrap fade-in-up delay-<?= ($i % 3) + 1 ?>">
      <div class="product-card">
        <!-- Imagen -->
        <a href="producto.php?id=<?= $p['id'] ?>" class="card-img-wrap d-block">
          <span class="badge-cat"><?= htmlspecialchars($p['categoria']) ?></span>
          <img src="<?= htmlspecialchars($p['foto']) ?>"
               alt="<?= htmlspecialchars($p['nombre']) ?>"
               loading="lazy"
               onerror="this.src='assets/img/no-image.png'">
        </a>
        <!-- Body -->
        <div class="card-body">
          <a href="producto.php?id=<?= $p['id'] ?>" class="text-decoration-none">
            <h5 class="card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
          </a>
          <p class="card-desc card-fab d-none"><?= htmlspecialchars($p['fabricante']) ?></p>
          <p class="card-desc"><?= htmlspecialchars($p['descripcion']) ?></p>
          <!-- Footer -->
          <div class="card-footer-custom">
            <div>
              <div class="price">$<?= number_format($p['precio'], 2) ?></div>
              <div class="stock-badge <?= $p['cantidad']<=0?'agotado':'' ?>">
                <?= $p['cantidad']>0 ? 'En stock: '.$p['cantidad'] : 'Agotado' ?>
              </div>
            </div>
            <?php if ($p['cantidad'] > 0): ?>
            <button class="btn btn-gold btn-sm btn-add-cart" data-id="<?= $p['id'] ?>">
              <i class="bi bi-cart-plus"></i>
            </button>
            <?php else: ?>
            <button class="btn btn-sm btn-dark-custom" disabled>Agotado</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Paginación -->
  <?php if ($totalPages > 1): ?>
  <nav class="mt-5 d-flex justify-content-center">
    <ul class="pagination gap-1">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= $i===$page?'active':'' ?>">
        <a class="page-link" href="<?= $base ?>orden=<?= $orden ?>&p=<?= $i ?>"><?= $i ?></a>
      </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>

  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
