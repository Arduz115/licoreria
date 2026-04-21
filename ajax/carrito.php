<?php
// ============================================================
//  ajax/carrito.php  –  API REST mínima para el carrito
//  Responde JSON: { ok: bool, msg: string, ... }
// ============================================================
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

if (!estaAutenticado()) {
    echo json_encode(['ok' => false, 'msg' => 'Debes iniciar sesión para usar el carrito.']);
    exit;
}

$uid    = $_SESSION['usuario_id'];
$action = $_POST['action'] ?? '';
$pdo    = getDB();

// ────────────────────────────────────────────────────────────
switch ($action) {

  // ── Agregar / incrementar ────────────────────────────────
  case 'add':
    $pid = (int)($_POST['producto_id'] ?? 0);
    $qty = max(1, (int)($_POST['cantidad'] ?? 1));
    if (!$pid) { echo json_encode(['ok'=>false,'msg'=>'Producto inválido']); exit; }

    // Verificar stock
    $prod = $pdo->prepare("SELECT cantidad FROM productos WHERE id = ? AND activo = 1");
    $prod->execute([$pid]);
    $stock = (int)$prod->fetchColumn();
    if ($stock < 1) { echo json_encode(['ok'=>false,'msg'=>'Producto agotado']); exit; }

    // Cuánto ya hay en carrito
    $cur = $pdo->prepare("SELECT id, cantidad FROM carrito WHERE usuario_id=? AND producto_id=?");
    $cur->execute([$uid, $pid]);
    $existing = $cur->fetch();

    $newQty = $existing ? ($existing['cantidad'] + $qty) : $qty;
    if ($newQty > $stock) { echo json_encode(['ok'=>false,'msg'=>"Stock insuficiente (disponibles: $stock)"]); exit; }

    if ($existing) {
        $pdo->prepare("UPDATE carrito SET cantidad=? WHERE id=?")->execute([$newQty, $existing['id']]);
    } else {
        $pdo->prepare("INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES (?,?,?)")->execute([$uid,$pid,$qty]);
    }

    echo json_encode(['ok'=>true,'msg'=>'Producto agregado al carrito ✓']);
    break;

  // ── Actualizar cantidad ──────────────────────────────────
  case 'update':
    $itemId = (int)($_POST['item_id'] ?? 0);
    $qty    = max(1, (int)($_POST['cantidad'] ?? 1));

    // Verificar que el ítem pertenece al usuario
    $item = $pdo->prepare("SELECT c.*, p.precio, p.cantidad AS stock FROM carrito c JOIN productos p ON p.id=c.producto_id WHERE c.id=? AND c.usuario_id=?");
    $item->execute([$itemId, $uid]);
    $row = $item->fetch();
    if (!$row) { echo json_encode(['ok'=>false,'msg'=>'Ítem no encontrado']); exit; }
    if ($qty > $row['stock']) { echo json_encode(['ok'=>false,'msg'=>"Stock insuficiente (máx: {$row['stock']})"]); exit; }

    $pdo->prepare("UPDATE carrito SET cantidad=? WHERE id=?")->execute([$qty, $itemId]);
    $subtotal = round($row['precio'] * $qty, 2);

    echo json_encode(['ok'=>true,'subtotal'=>$subtotal]);
    break;

  // ── Eliminar ítem ────────────────────────────────────────
  case 'remove':
    $itemId = (int)($_POST['item_id'] ?? 0);
    $item   = $pdo->prepare("SELECT cantidad FROM carrito WHERE id=? AND usuario_id=?");
    $item->execute([$itemId, $uid]);
    $row = $item->fetch();
    if (!$row) { echo json_encode(['ok'=>false,'msg'=>'Ítem no encontrado']); exit; }

    $pdo->prepare("DELETE FROM carrito WHERE id=? AND usuario_id=?")->execute([$itemId,$uid]);
    echo json_encode(['ok'=>true,'qty_removed'=>$row['cantidad']]);
    break;

  // ── Contar total ─────────────────────────────────────────
  case 'count':
    $count = $pdo->prepare("SELECT COALESCE(SUM(cantidad),0) FROM carrito WHERE usuario_id=?");
    $count->execute([$uid]);
    echo json_encode(['ok'=>true,'count'=>(int)$count->fetchColumn()]);
    break;

  default:
    echo json_encode(['ok'=>false,'msg'=>'Acción desconocida']);
}
