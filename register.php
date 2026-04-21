<?php
// ============================================================
//  register.php  –  Creación de Cuenta
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (estaAutenticado()) { header('Location: index.php'); exit; }

$errors  = [];
$success = false;
$datos   = ['nombre'=>'','correo'=>'','fecha_nacimiento'=>'','tarjeta_bancaria'=>'','direccion_postal'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']           = trim($_POST['nombre']           ?? '');
    $datos['correo']           = trim($_POST['correo']           ?? '');
    $datos['fecha_nacimiento'] = trim($_POST['fecha_nacimiento'] ?? '');
    $datos['tarjeta_bancaria'] = trim($_POST['tarjeta_bancaria'] ?? '');
    $datos['direccion_postal'] = trim($_POST['direccion_postal'] ?? '');
    $pass1                     = $_POST['contrasena']  ?? '';
    $pass2                     = $_POST['confirmar']   ?? '';

    // Validaciones
    if (empty($datos['nombre']))           $errors[] = 'El nombre es requerido.';
    if (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Correo electrónico inválido.';
    if (empty($datos['fecha_nacimiento'])) $errors[] = 'La fecha de nacimiento es requerida.';
    if (empty($datos['direccion_postal'])) $errors[] = 'La dirección postal es requerida.';

    // Mayoría de edad (18+)
    if (!empty($datos['fecha_nacimiento'])) {
        $dob  = new DateTime($datos['fecha_nacimiento']);
        $now  = new DateTime();
        $age  = $now->diff($dob)->y;
        if ($age < 18) $errors[] = 'Debes tener al menos 18 años para registrarte.';
    }

    if (strlen($pass1) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($pass1 !== $pass2)  $errors[] = 'Las contraseñas no coinciden.';

    if (empty($errors)) {
        $pdo = getDB();
        // Verificar correo único
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $check->execute([$datos['correo']]);
        if ($check->fetch()) {
            $errors[] = 'Ese correo ya está registrado.';
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare("
                INSERT INTO usuarios (nombre, correo, contrasena, fecha_nacimiento, tarjeta_bancaria, direccion_postal)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $ins->execute([
                $datos['nombre'], $datos['correo'], $hash,
                $datos['fecha_nacimiento'],
                $datos['tarjeta_bancaria'] ?: null,
                $datos['direccion_postal']
            ]);
            $success = true;
        }
    }
}

$pageTitle = 'Crear Cuenta | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5" style="max-width:560px">
  <div class="text-center mb-5">
    <i class="bi bi-person-plus-fill text-gold" style="font-size:2.5rem"></i>
    <h1 class="mt-2 mb-1">Crear Cuenta</h1>
    <p class="text-secondary">Regístrate para comprar en El Barril</p>
  </div>

  <?php if ($success): ?>
  <div class="alert alert-success text-center mb-4 fade-in-up">
    <i class="bi bi-check-circle me-2"></i>
    ¡Cuenta creada exitosamente! <a href="login.php" class="text-gold fw-semibold">Inicia sesión</a>
  </div>
  <?php else: ?>

  <div class="form-card fade-in-up">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-error mb-4">
      <i class="bi bi-exclamation-triangle me-2"></i>
      <ul class="mb-0 ps-3">
        <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
        <input type="text" name="nombre" class="form-control"
               value="<?= htmlspecialchars($datos['nombre']) ?>"
               placeholder="Juan García" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="correo" class="form-control"
                 value="<?= htmlspecialchars($datos['correo']) ?>"
                 placeholder="tu@correo.com" required>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6">
          <label class="form-label">Contraseña <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" id="pass1" name="contrasena" class="form-control"
                   placeholder="Mín. 6 caracteres" required>
            <button type="button" class="input-group-text toggle-pass" data-target="pass1">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        <div class="col-12 col-sm-6">
          <label class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password" id="pass2" name="confirmar" class="form-control"
                   placeholder="Repite tu contraseña" required>
            <button type="button" class="input-group-text toggle-pass" data-target="pass2">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Fecha de nacimiento <span class="text-danger">*</span></label>
        <input type="date" name="fecha_nacimiento" class="form-control"
               value="<?= htmlspecialchars($datos['fecha_nacimiento']) ?>"
               max="<?= date('Y-m-d', strtotime('-18 years')) ?>" required>
        <div class="form-text text-secondary" style="font-size:.78rem">
          Debes ser mayor de 18 años para registrarte.
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Número de tarjeta bancaria</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-credit-card"></i></span>
          <input type="text" name="tarjeta_bancaria" class="form-control"
                 value="<?= htmlspecialchars($datos['tarjeta_bancaria']) ?>"
                 placeholder="XXXX XXXX XXXX XXXX" maxlength="19"
                 pattern="\d{4}(\s\d{4}){3}">
        </div>
        <div class="form-text text-secondary" style="font-size:.78rem">Opcional. Solo para pagos en línea.</div>
      </div>

      <div class="mb-4">
        <label class="form-label">Dirección postal <span class="text-danger">*</span></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
          <textarea name="direccion_postal" class="form-control" rows="2"
                    placeholder="Calle, número, colonia, ciudad, C.P." required><?= htmlspecialchars($datos['direccion_postal']) ?></textarea>
        </div>
      </div>

      <button type="submit" class="btn btn-gold w-100 py-2">
        <i class="bi bi-person-check me-2"></i>Crear Cuenta
      </button>
    </form>

    <hr class="border-secondary my-4">
    <p class="text-center text-secondary mb-0" style="font-size:.9rem">
      ¿Ya tienes cuenta? <a href="login.php" class="text-gold fw-semibold">Inicia sesión</a>
    </p>
  </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
