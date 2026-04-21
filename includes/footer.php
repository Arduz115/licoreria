<?php
// includes/footer.php  –  Cierre de main + footer + scripts
?>
</main><!-- /main-content -->

<!-- ── FOOTER ──────────────────────────────────────── -->
<footer class="site-footer mt-5">
  <div class="container py-5">
    <div class="row g-4">

      <!-- Columna: Marca -->
      <div class="col-12 col-md-4">
        <h5 class="footer-brand d-flex align-items-center gap-2 mb-3">
          <i class="bi bi-cup-hot-fill text-gold"></i> El Barril
        </h5>
        <p class="text-secondary small">
          Licorería premium con las mejores marcas internacionales. 
          Entrega a domicilio en toda la ciudad. Despacho en 24 h.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-secondary fs-5 social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-secondary fs-5 social-icon"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-secondary fs-5 social-icon"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="text-secondary fs-5 social-icon"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

      <!-- Columna: Links rápidos -->
      <div class="col-6 col-md-2">
        <h6 class="text-gold mb-3 fw-semibold">Navegación</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="index.php">Catálogo</a></li>
          <li><a href="login.php">Mi Cuenta</a></li>
          <li><a href="carrito.php">Carrito</a></li>
          <li><a href="contacto.php">Contacto</a></li>
        </ul>
      </div>

      <!-- Columna: Categorías -->
      <div class="col-6 col-md-2">
        <h6 class="text-gold mb-3 fw-semibold">Categorías</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="index.php?cat=1">Whiskey</a></li>
          <li><a href="index.php?cat=2">Tequila</a></li>
          <li><a href="index.php?cat=3">Vodka</a></li>
          <li><a href="index.php?cat=4">Ron</a></li>
          <li><a href="index.php?cat=5">Gin</a></li>
          <li><a href="index.php?cat=6">Vino</a></li>
          <li><a href="index.php?cat=7">Cerveza</a></li>
        </ul>
      </div>

      <!-- Columna: Contacto -->
      <div class="col-12 col-md-4">
        <h6 class="text-gold mb-3 fw-semibold">Contacto</h6>
        <ul class="list-unstyled footer-links">
          <li><i class="bi bi-geo-alt me-2 text-gold"></i>Av. Principal 123, Col. Centro</li>
          <li><i class="bi bi-telephone me-2 text-gold"></i>+52 (33) 1234-5678</li>
          <li><i class="bi bi-envelope me-2 text-gold"></i>ventas@elbarril.mx</li>
          <li><i class="bi bi-clock me-2 text-gold"></i>Lun–Sáb 10:00–22:00</li>
        </ul>
      </div>

    </div>
  </div>

  <!-- Barra inferior -->
  <div class="footer-bottom py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
      <p class="mb-0 text-secondary small">
        &copy; <?= date('Y') ?> El Barril – Licorería Premium. Todos los derechos reservados.
      </p>
      <p class="mb-0 text-secondary small mt-2 mt-md-0">
        <i class="bi bi-shield-check me-1 text-gold"></i>
        Venta de alcohol prohibida a menores de 18 años.
      </p>
    </div>
  </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?= str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/')-1) ?>assets/js/main.js"></script>
</body>
</html>
