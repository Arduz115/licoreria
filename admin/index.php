<?php
// ============================================================
//  admin/index.php  –  Panel de Administración
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

requiereAdmin();
$pdo = getDB();

/* ── Sección activa ─────────────────────────────────────── */
$seccion = $_GET['sec'] ?? 'dashboard';

/* ── Acciones POST ──────────────────────────────────────── */
$msg   = $_SESSION['admin_msg']   ?? null;
$error = $_SESSION['admin_error'] ?? null;
unset($_SESSION['admin_msg'], $_SESSION['admin_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';

    // ── Guardar nuevo producto ──────────────────────────────
    if ($act === 'add_product') {
        $campos = ['nombre','descripcion','foto','fabricante','origen'];
        $datos  = [];
        foreach ($campos as $f) $datos[$f] = trim($_POST[$f] ?? '');
        $precio   = floatval($_POST['precio']      ?? 0);
        $cantidad = intval($_POST['cantidad']       ?? 0);
        $catId    = intval($_POST['categoria_id']   ?? 0);
        $grad     = floatval($_POST['graduacion']   ?? 0);

        if (in_array('', $datos) || $precio <= 0 || !$catId) {
            $_SESSION['admin_error'] = 'Completa todos los campos requeridos.';
        } else {
            $pdo->prepare("INSERT INTO productos (nombre,descripcion,foto,precio,cantidad,fabricante,origen,categoria_id,graduacion)
                           VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$datos['nombre'],$datos['descripcion'],$datos['foto'],$precio,$cantidad,
                           $datos['fabricante'],$datos['origen'],$catId,$grad]);
            $_SESSION['admin_msg'] = 'Producto añadido correctamente.';
        }
        header('Location: index.php?sec=productos'); exit;
    }

    // ── Editar producto ─────────────────────────────────────
    if ($act === 'edit_product') {
        $pid      = intval($_POST['pid']          ?? 0);
        $nombre   = trim($_POST['nombre']         ?? '');
        $desc     = trim($_POST['descripcion']    ?? '');
        $foto     = trim($_POST['foto']           ?? '');
        $precio   = floatval($_POST['precio']     ?? 0);
        $cantidad = intval($_POST['cantidad']     ?? 0);
        $fab      = trim($_POST['fabricante']     ?? '');
        $origen   = trim($_POST['origen']         ?? '');
        $catId    = intval($_POST['categoria_id'] ?? 0);
        $grad     = floatval($_POST['graduacion'] ?? 0);
        $activo   = intval($_POST['activo']       ?? 1);

        $pdo->prepare("UPDATE productos SET nombre=?,descripcion=?,foto=?,precio=?,cantidad=?,fabricante=?,origen=?,categoria_id=?,graduacion=?,activo=? WHERE id=?")
            ->execute([$nombre,$desc,$foto,$precio,$cantidad,$fab,$origen,$catId,$grad,$activo,$pid]);
        $_SESSION['admin_msg'] = 'Producto actualizado.';
        header('Location: index.php?sec=productos'); exit;
    }

    // ── Eliminar producto ───────────────────────────────────
    if ($act === 'del_product') {
        $pid = intval($_POST['pid'] ?? 0);
        $pdo->prepare("UPDATE productos SET activo=0 WHERE id=?")->execute([$pid]);
        $_SESSION['admin_msg'] = 'Producto desactivado.';
        header('Location: index.php?sec=productos'); exit;
    }
}

/* ── Estadísticas Dashboard ─────────────────────────────── */
$totalProductos = $pdo->query("SELECT COUNT(*) FROM productos WHERE activo=1")->fetchColumn();
$totalUsuarios  = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol='cliente'")->fetchColumn();
$totalVentas    = $pdo->query("SELECT COUNT(*) FROM historial_compras WHERE estado='completada'")->fetchColumn();
$ingresoTotal   = $pdo->query("SELECT COALESCE(SUM(total),0) FROM historial_compras WHERE estado='completada'")->fetchColumn();

/* ── Productos (para listado y edición) ─────────────────── */
$productos = $pdo->query("
    SELECT p.*, c.nombre AS categoria
    FROM productos p JOIN categorias c ON c.id=p.categoria_id
    ORDER BY p.id DESC")->fetchAll();

/* ── Historial de compras ────────────────────────────────── */
$historial = $pdo->query("
    SELECT h.id, h.fecha, h.total, h.estado,
           u.nombre AS usuario, u.correo,
           COUNT(d.id) AS productos
    FROM historial_compras h
    JOIN usuarios u ON u.id = h.usuario_id
    JOIN detalle_compras d ON d.historial_id = h.id
    GROUP BY h.id
    ORDER BY h.fecha DESC
    LIMIT 50")->fetchAll();

/* ── Categorías ─────────────────────────────────────────── */
$cats = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

/* ── Producto a editar ───────────────────────────────────── */
$editProd = null;
if ($seccion === 'editar' && isset($_GET['pid'])) {
    $e = $pdo->prepare("SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON c.id=p.categoria_id WHERE p.id=?");
    $e->execute([(int)$_GET['pid']]);
    $editProd = $e->fetch();
}

$pageTitle = 'Administración | El Barril';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex">
<!-- ── Sidebar ──────────────────────────────────────────── -->
<aside class="admin-sidebar d-none d-md-block" style="width:220px;flex-shrink:0">
  <p class="px-4 mb-3 text-secondary" style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase">Panel Admin</p>
  <a href="index.php?sec=dashboard" class="admin-nav-link <?= $seccion==='dashboard'?'active':'' ?>">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>
  <a href="index.php?sec=productos" class="admin-nav-link <?= in_array($seccion,['productos','editar','nuevo'])?'active':'' ?>">
    <i class="bi bi-box-seam"></i> Productos
  </a>
  <a href="index.php?sec=historial" class="admin-nav-link <?= $seccion==='historial'?'active':'' ?>">
    <i class="bi bi-clock-history"></i> Historial Ventas
  </a>
  <a href="index.php?sec=usuarios" class="admin-nav-link <?= $seccion==='usuarios'?'active':'' ?>">
    <i class="bi bi-people"></i> Usuarios
  </a>
  <hr class="border-secondary mx-3">
  <a href="../index.php" class="admin-nav-link"><i class="bi bi-house"></i> Ver sitio</a>
  <a href="../logout.php" class="admin-nav-link text-danger"><i class="bi bi-box-arrow-right"></i> Salir</a>
</aside>

<!-- ── Contenido ────────────────────────────────────────── -->
<div class="flex-grow-1 p-4" style="min-width:0">

  <!-- Mobile nav -->
  <div class="d-md-none mb-3 d-flex gap-2 flex-wrap">
    <?php foreach (['dashboard'=>'Dashboard','productos'=>'Productos','historial'=>'Historial','usuarios'=>'Usuarios'] as $s=>$l): ?>
    <a href="?sec=<?= $s ?>" class="btn btn-sm <?= $seccion===$s?'btn-gold':'btn-dark-custom' ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>

  <?php if ($msg):   ?><div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-error   mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <!-- ══ DASHBOARD ══ -->
  <?php if ($seccion === 'dashboard'): ?>
  <h2 class="mb-4">Dashboard</h2>
  <div class="row g-3 mb-5">
    <?php
    $stats = [
      ['icon'=>'box-seam',     'val'=>$totalProductos, 'lbl'=>'Productos activos'],
      ['icon'=>'people',       'val'=>$totalUsuarios,  'lbl'=>'Clientes'],
      ['icon'=>'bag-check',    'val'=>$totalVentas,    'lbl'=>'Ventas totales'],
      ['icon'=>'currency-dollar','val'=>'$'.number_format($ingresoTotal,2),'lbl'=>'Ingresos'],
    ];
    foreach ($stats as $s): ?>
    <div class="col-6 col-xl-3">
      <div class="admin-stat-card">
        <i class="bi bi-<?= $s['icon'] ?> text-gold fs-3 mb-2 d-block"></i>
        <div class="stat-value"><?= $s['val'] ?></div>
        <div class="stat-label"><?= $s['lbl'] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Últimas ventas -->
  <h5 class="mb-3">Últimas 5 ventas</h5>
  <div class="table-responsive">
    <table class="table table-dark-custom w-100">
      <thead><tr><th>#Pedido</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th></tr></thead>
      <tbody>
        <?php foreach (array_slice($historial,0,5) as $h): ?>
        <tr>
          <td>#<?= $h['id'] ?></td>
          <td><?= htmlspecialchars($h['usuario']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($h['fecha'])) ?></td>
          <td class="text-gold">$<?= number_format($h['total'],2) ?></td>
          <td><span class="badge <?= $h['estado']==='completada'?'bg-success':'bg-danger' ?>"><?= ucfirst($h['estado']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- ══ PRODUCTOS ══ -->
  <?php elseif ($seccion === 'productos'): ?>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Productos</h2>
    <a href="?sec=nuevo" class="btn btn-gold btn-sm px-3">
      <i class="bi bi-plus-lg me-1"></i>Nuevo producto
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-dark-custom">
      <thead><tr><th>#</th><th>Foto</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="<?= htmlspecialchars($p['foto']) ?>" width="40" height="50" style="object-fit:contain;background:#111;border-radius:4px;padding:3px" onerror="this.src='../assets/img/no-image.png'"></td>
          <td style="max-width:200px"><small><?= htmlspecialchars($p['nombre']) ?></small></td>
          <td><small><?= htmlspecialchars($p['categoria']) ?></small></td>
          <td class="text-gold">$<?= number_format($p['precio'],2) ?></td>
          <td><?= $p['cantidad'] ?></td>
          <td><span class="badge <?= $p['activo']?'bg-success':'bg-secondary' ?>"><?= $p['activo']?'Activo':'Inactivo' ?></span></td>
          <td>
            <a href="?sec=editar&pid=<?= $p['id'] ?>" class="btn btn-dark-custom btn-sm py-0 px-2 me-1">
              <i class="bi bi-pencil"></i>
            </a>
            <form method="post" class="d-inline" data-confirm="¿Desactivar este producto?">
              <input type="hidden" name="act" value="del_product">
              <input type="hidden" name="pid" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-sm py-0 px-2" style="background:rgba(224,82,82,.15);border:1px solid rgba(224,82,82,.3);color:#f08080">
                <i class="bi bi-trash3"></i>
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- ══ NUEVO PRODUCTO ══ -->
  <?php elseif ($seccion === 'nuevo'): ?>
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="?sec=productos" class="btn btn-dark-custom btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="mb-0">Nuevo Producto</h2>
  </div>
  <div class="form-card" style="max-width:700px">
    <form method="post">
      <input type="hidden" name="act" value="add_product">
      <?php include __DIR__ . '/partials/form_producto.php'; ?>
      <button type="submit" class="btn btn-gold px-4 py-2">
        <i class="bi bi-plus-lg me-2"></i>Agregar producto
      </button>
    </form>
  </div>

  <!-- ══ EDITAR PRODUCTO ══ -->
  <?php elseif ($seccion === 'editar' && $editProd): ?>
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="?sec=productos" class="btn btn-dark-custom btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="mb-0">Editar Producto</h2>
  </div>
  <div class="form-card" style="max-width:700px">
    <form method="post">
      <input type="hidden" name="act" value="edit_product">
      <input type="hidden" name="pid" value="<?= $editProd['id'] ?>">
      <?php $prod = $editProd; include __DIR__ . '/partials/form_producto.php'; ?>
      <button type="submit" class="btn btn-gold px-4 py-2">
        <i class="bi bi-save me-2"></i>Guardar cambios
      </button>
    </form>
  </div>

  <!-- ══ HISTORIAL ══ -->
  <?php elseif ($seccion === 'historial'): ?>
  <h2 class="mb-4">Historial de Ventas</h2>
  <div class="table-responsive">
    <table class="table table-dark-custom">
      <thead><tr><th>#</th><th>Cliente</th><th>Correo</th><th>Productos</th><th>Total</th><th>Fecha</th><th>Estado</th></tr></thead>
      <tbody>
        <?php foreach ($historial as $h): ?>
        <tr>
          <td>#<?= $h['id'] ?></td>
          <td><?= htmlspecialchars($h['usuario']) ?></td>
          <td><small class="text-secondary"><?= htmlspecialchars($h['correo']) ?></small></td>
          <td><?= $h['productos'] ?></td>
          <td class="text-gold">$<?= number_format($h['total'],2) ?></td>
          <td><small><?= date('d/m/Y H:i', strtotime($h['fecha'])) ?></small></td>
          <td><span class="badge <?= $h['estado']==='completada'?'bg-success':'bg-danger' ?>"><?= ucfirst($h['estado']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- ══ USUARIOS ══ -->
  <?php elseif ($seccion === 'usuarios'): ?>
  <h2 class="mb-4">Clientes Registrados</h2>
  <?php
  $users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM historial_compras h WHERE h.usuario_id=u.id) AS compras FROM usuarios u WHERE u.rol='cliente' ORDER BY u.creado_en DESC")->fetchAll();
  ?>
  <div class="table-responsive">
    <table class="table table-dark-custom">
      <thead><tr><th>#</th><th>Nombre</th><th>Correo</th><th>Compras</th><th>Registro</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['nombre']) ?></td>
          <td><small><?= htmlspecialchars($u['correo']) ?></small></td>
          <td><?= $u['compras'] ?></td>
          <td><small><?= date('d/m/Y', strtotime($u['creado_en'])) ?></small></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

</div><!-- /flex contenido -->
</div><!-- /d-flex -->

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
