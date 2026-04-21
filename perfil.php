<?php
// ============================================================
//  perfil.php  –  Información del Usuario
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

requiereLogin();
$pdo = getDB();

// Cargar usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$user = $stmt->fetch();

// Historial de compras
$hist = $pdo->prepare("
    SELECT h.id, h.fecha, h.total, h.estado,
           COUNT(d.id) AS productos
    FROM historial_compras h
    JOIN detalle_compras d ON d.historial_id = h.id
    WHERE h.usuario_id = ?
    GROUP BY h.id
    ORDER BY h.fecha DESC
    LIMIT 10
");
$hist->execute([$_SESSION['usuario_id']]);
$historial = $hist->fetchAll();

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre']           ?? '');
    $direccion = trim($_POST['direccion_postal'] ?? '');
    $tarjeta   = trim($_POST['tarjeta_bancaria'] ?? '');
    $passActual = $_POST['pass_actual'] ?? '';
    $passNueva  = $_POST['pass_nueva']  ?? '';
    $passConf   = $_POST['pass_conf']   ?? '';

    if (empty($nombre)) $errors[] = 'El nombre no puede estar vacío.';

    // Cambio de contraseña opcional
    if (!empty($passNueva)) {
        if (!password_verify($passActual, $user['contrasena']))
            $errors[] = 'La contraseña actual no es correcta.';
        if (strlen($passNueva) < 6)
            $errors[] = 'La nueva contraseña debe tener al menos 6 caracteres.';
        if ($passNueva !== $passConf)
            $errors[] = 'Las contraseñas nuevas no coinciden.';
    }

    if (empty($errors)) {
        if (!empty($passNueva)) {
            $hash = password_hash($passNueva, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE usuarios SET nombre=?, direccion_postal=?, tarjeta_bancaria=?, contrasena=? WHERE id=?")
                ->execute([$nombre, $direccion, $tarjeta ?: null, $hash, $_SESSION['usuario_id']]);
        } else {
            $pdo->prepare("UPDATE usuarios SET nombre=?, direccion_postal=?, tarjeta_bancaria=? WHERE id=?")
                ->execute([$nombre, $direccion, $tarjeta ?: null, $_SESSION['usuario_id']]);
        }
        $_SESSION['nombre'] = $nombre;
        $success = true;
        // Recargar datos
        $stmt->execute([$_SESSION['usuario_id']]);
        $user = $stmt->fetch();
    }
}

$pageTitle = 'Mi Perfil | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h1><i class="bi bi-person-circle text-gold me-2"></i>Mi Perfil</h1>
    <p class="text-secondary mb-0">Gestiona tu información y consulta tu historial de compras</p>
  </div>
</div>

<div class="container py-5">
  <div class="row g-5">

    <!-- Formulario de datos -->
    <div class="col-12 col-lg-7">
      <h4 class="mb-4">Información personal</h4>

      <?php if ($success): ?>
      <div class="alert alert-success mb-4"><i class="bi bi-check-circle me-2"></i>Datos actualizados correctamente.</div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
      <div class="alert alert-error mb-4">
        <ul class="mb-0 ps-3"><?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
      </div>
      <?php endif; ?>

      <div class="form-card">
        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control"
                   value="<?= htmlspecialchars($user['nombre']) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" class="form-control"
                   value="<?= htmlspecialchars($user['correo']) ?>" disabled>
            <div class="form-text text-secondary" style="font-size:.78rem">El correo no se puede cambiar.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" class="form-control"
                   value="<?= htmlspecialchars($user['fecha_nacimiento']) ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Tarjeta bancaria</label>
            <input type="text" name="tarjeta_bancaria" class="form-control"
                   value="<?= htmlspecialchars($user['tarjeta_bancaria'] ?? '') ?>"
                   placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
          </div>
          <div class="mb-4">
            <label class="form-label">Dirección postal</label>
            <textarea name="direccion_postal" class="form-control" rows="2"><?= htmlspecialchars($user['direccion_postal'] ?? '') ?></textarea>
          </div>

          <hr class="border-secondary">
          <h6 class="my-3 text-gold">Cambiar contraseña <small class="text-secondary" style="font-size:.75rem">(opcional)</small></h6>

          <div class="mb-3">
            <label class="form-label">Contraseña actual</label>
            <div class="input-group">
              <input type="password" id="pa" name="pass_actual" class="form-control" placeholder="Contraseña actual">
              <button type="button" class="input-group-text toggle-pass" data-target="pa"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-6">
              <label class="form-label">Nueva contraseña</label>
              <input type="password" id="pn" name="pass_nueva" class="form-control" placeholder="Nueva">
            </div>
            <div class="col-6">
              <label class="form-label">Confirmar nueva</label>
              <input type="password" id="pc" name="pass_conf" class="form-control" placeholder="Confirmar">
            </div>
          </div>

          <button type="submit" class="btn btn-gold px-4 py-2">
            <i class="bi bi-save me-2"></i>Guardar cambios
          </button>
        </form>
      </div>
    </div>

    <!-- Historial -->
    <div class="col-12 col-lg-5">
      <h4 class="mb-4">Mis compras recientes</h4>
      <?php if (empty($historial)): ?>
      <div class="form-card text-center py-5">
        <i class="bi bi-bag text-muted" style="font-size:2.5rem"></i>
        <p class="text-secondary mt-3">Todavía no has hecho ninguna compra.</p>
        <a href="index.php" class="btn btn-outline-gold btn-sm">Explorar catálogo</a>
      </div>
      <?php else: ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($historial as $h): ?>
        <div class="form-card p-3">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <span class="text-gold small fw-semibold">Pedido #<?= $h['id'] ?></span><br>
              <span class="text-secondary" style="font-size:.8rem"><?= date('d/m/Y H:i', strtotime($h['fecha'])) ?></span>
            </div>
            <span class="badge <?= $h['estado']==='completada'?'bg-success':'bg-danger' ?>">
              <?= ucfirst($h['estado']) ?>
            </span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary small"><?= $h['productos'] ?> producto<?= $h['productos']!=1?'s':'' ?></span>
            <span class="price" style="font-size:1rem">$<?= number_format($h['total'], 2) ?></span>
          </div>
          <a href="admin/historial_detalle.php?id=<?= $h['id'] ?>&from=perfil"
             class="btn btn-dark-custom btn-sm mt-2 w-100">Ver detalle</a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
