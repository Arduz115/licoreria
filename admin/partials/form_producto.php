<?php
// admin/partials/form_producto.php
// Partial compartido por "nuevo" y "editar" en admin/index.php
// Variables esperadas: $cats (array), $prod (array|null)
$v = $prod ?? []; // Helper para valores
?>
<div class="row g-3 mb-3">
  <div class="col-12">
    <label class="form-label">Nombre del producto <span class="text-danger">*</span></label>
    <input type="text" name="nombre" class="form-control" required
           value="<?= htmlspecialchars($v['nombre'] ?? '') ?>"
           placeholder="Ej: Jack Daniel's Tennessee Whiskey 750ml">
  </div>
  <div class="col-12">
    <label class="form-label">Descripción <span class="text-danger">*</span></label>
    <textarea name="descripcion" class="form-control" rows="3" required
              placeholder="Describe el sabor, origen, proceso…"><?= htmlspecialchars($v['descripcion'] ?? '') ?></textarea>
  </div>
  <div class="col-12">
    <label class="form-label">URL de foto <span class="text-danger">*</span></label>
    <input type="url" name="foto" class="form-control" id="img-file-input" required
           value="<?= htmlspecialchars($v['foto'] ?? '') ?>"
           placeholder="https://… (URL de imagen)">
    <?php if (!empty($v['foto'])): ?>
    <img id="img-preview" src="<?= htmlspecialchars($v['foto']) ?>"
         style="max-height:80px;margin-top:8px;object-fit:contain;background:#111;border-radius:6px;padding:4px"
         onerror="this.style.display='none'">
    <?php else: ?>
    <img id="img-preview" src="" style="display:none;max-height:80px;margin-top:8px">
    <?php endif; ?>
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Precio (MXN) <span class="text-danger">*</span></label>
    <input type="number" name="precio" class="form-control" required
           min="0.01" step="0.01" value="<?= htmlspecialchars($v['precio'] ?? '') ?>"
           placeholder="0.00">
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Cantidad en almacén <span class="text-danger">*</span></label>
    <input type="number" name="cantidad" class="form-control" required
           min="0" value="<?= htmlspecialchars($v['cantidad'] ?? '0') ?>">
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Graduación (% Vol.) <span class="text-danger">*</span></label>
    <input type="number" name="graduacion" class="form-control" required
           min="0" max="100" step="0.1" value="<?= htmlspecialchars($v['graduacion'] ?? '') ?>"
           placeholder="40.0">
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Fabricante <span class="text-danger">*</span></label>
    <input type="text" name="fabricante" class="form-control" required
           value="<?= htmlspecialchars($v['fabricante'] ?? '') ?>"
           placeholder="Ej: Brown-Forman">
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Origen <span class="text-danger">*</span></label>
    <input type="text" name="origen" class="form-control" required
           value="<?= htmlspecialchars($v['origen'] ?? '') ?>"
           placeholder="Ej: Tennessee, USA">
  </div>
  <div class="col-6 col-sm-4">
    <label class="form-label">Categoría <span class="text-danger">*</span></label>
    <select name="categoria_id" class="form-select" required>
      <option value="">— Seleccionar —</option>
      <?php foreach ($cats as $c): ?>
      <option value="<?= $c['id'] ?>" <?= isset($v['categoria_id']) && (int)$v['categoria_id']===(int)$c['id']?'selected':'' ?>>
        <?= htmlspecialchars($c['nombre']) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php if (!empty($v)): ?>
  <div class="col-12">
    <div class="form-check form-switch">
      <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1"
             <?= ($v['activo'] ?? 1) ? 'checked' : '' ?>>
      <label class="form-check-label form-label" for="activo">Producto activo (visible en catálogo)</label>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
// Vista previa de imagen al escribir URL
document.querySelector('[name="foto"]')?.addEventListener('input', function(){
  const preview = document.getElementById('img-preview');
  if (preview) { preview.src = this.value; preview.style.display = this.value ? 'block' : 'none'; }
});
</script>
