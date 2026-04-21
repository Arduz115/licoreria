<?php
// ============================================================
//  login.php  –  Inicio de Sesión
// ============================================================
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (estaAutenticado()) { header('Location: index.php'); exit; }

$error = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['contrasena'] ?? '';

    if (empty($correo) || empty($pass)) {
        $error = 'Completa todos los campos.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ? LIMIT 1");
        $stmt->execute([$correo]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['contrasena'])) {
            iniciarSesion($user);
            $redir = $_SESSION['redir_after_login'] ?? 'index.php';
            unset($_SESSION['redir_after_login']);
            header("Location: $redir");
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}

$pageTitle = 'Iniciar Sesión | El Barril';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5" style="max-width:460px">
  <div class="page-header text-center mb-5" style="background:none;border:none;padding:0">
    <i class="bi bi-cup-hot-fill text-gold" style="font-size:2.5rem"></i>
    <h1 class="mt-2 mb-1">Bienvenido</h1>
    <p class="text-secondary">Inicia sesión en tu cuenta</p>
  </div>

  <div class="form-card fade-in-up">
    <?php if ($error): ?>
    <div class="alert alert-error mb-4"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-4">
        <label class="form-label" for="correo">Correo electrónico</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" id="correo" name="correo" class="form-control"
                 value="<?= htmlspecialchars($correo) ?>" required
                 placeholder="tu@correo.com" autofocus>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label" for="contrasena">Contraseña</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" id="contrasena" name="contrasena" class="form-control"
                 required placeholder="Tu contraseña">
          <button type="button" class="input-group-text toggle-pass" data-target="contrasena">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-gold w-100 py-2">
        <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
      </button>
    </form>

    <hr class="border-secondary my-4">
    <p class="text-center text-secondary mb-0" style="font-size:.9rem">
      ¿No tienes cuenta?
      <a href="register.php" class="text-gold fw-semibold">Regístrate gratis</a>
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
