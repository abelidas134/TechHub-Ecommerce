<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/../../database/connection.php';
if (empty($_SESSION['cart_token'])) $_SESSION['cart_token'] = bin2hex(random_bytes(24));
function h($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function money($v): string { return '₱' . number_format((float)$v, 2); }
function go(string $url): never { header('Location: ' . $url); exit; }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = [$message,$type]; }
function show_flash(): void { if (!empty($_SESSION['flash'])) { [$m,$t]=$_SESSION['flash']; unset($_SESSION['flash']); echo '<div class="alert alert-'.h($t).' alert-dismissible fade show" role="alert">'.h($m).'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>'; } }
function csrf_field(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Your form session expired. Please go back and try again.'); } }
function stmt(string $sql, string $types='', array $params=[]): mysqli_stmt { global $conn; $s=$conn->prepare($sql); if ($types!=='') { $refs=[]; foreach ($params as $k=>&$v) $refs[$k]=&$v; $s->bind_param($types, ...$refs); } $s->execute(); return $s; }
function rows(string $sql, string $types='', array $params=[]): array { $s=stmt($sql,$types,$params); $r=$s->get_result()->fetch_all(MYSQLI_ASSOC); $s->close(); return $r; }
function row(string $sql, string $types='', array $params=[]): ?array { return rows($sql,$types,$params)[0] ?? null; }
function user(): ?array { return !empty($_SESSION['user_id']) ? row('SELECT id,fullname,email,username,role FROM users WHERE id=?','i',[(int)$_SESSION['user_id']]) : null; }
function prevent_private_page_cache(): void { header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0'); header('Pragma: no-cache'); header('Expires: 0'); }
function require_login(): array { $u=user(); if(!$u){ flash('Please sign in to continue.','warning'); go('../../account_management/login.php'); } prevent_private_page_cache(); return $u; }
function require_admin(): array { $u=user(); if(!$u || strtolower($u['role'])!=='admin'){ flash('Administrator access is required.','danger'); go('../../account_management/admin-login.php'); } prevent_private_page_cache(); return $u; }
function cart_items(): array { return rows('SELECT ci.id AS cart_item_id,ci.quantity,p.id,p.name,p.price,p.image,p.stock,(ci.quantity*p.price) AS line_total FROM cart_items ci JOIN products p ON p.id=ci.product_id WHERE ci.cart_token=? ORDER BY ci.id DESC','s',[$_SESSION['cart_token']]); }
function cart_count(): int { $r=row('SELECT COALESCE(SUM(quantity),0) n FROM cart_items WHERE cart_token=?','s',[$_SESSION['cart_token']]); return (int)($r['n']??0); }
function page_head(string $title, string $type='client', string $active='home'): void { $admin=$type==='admin'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($title)?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="../assets/css/theme.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<?php if ($admin): ?>
<link href="dashboard.css" rel="stylesheet">
<?php endif; ?>
</head>
<?php $currentUser=user(); ?>

<body
  class="<?=$admin?'admin-body':''?>"

  <?=$admin
    ? 'data-admin-page="'.h($active).'"
       data-admin-name="'.h($currentUser['fullname'] ?? 'Administrator').'"
       data-admin-username="'.h($currentUser['username'] ?? '').'"
       data-admin-email="'.h($currentUser['email'] ?? '').'"'
    : 'data-page="'.h($active).'"
       data-cart-count="'.cart_count().'"
       data-authenticated="'.($currentUser?'1':'0').'"'
  ?>
>
<?php if($admin): ?><aside id="admin-sidebar"></aside><div class="admin-main"><header id="admin-topbar"></header><main class="admin-content"><div class="container-fluid px-0"><?php else: ?><header id="site-header"></header><main class="container py-4"><?php endif; show_flash(); }
function page_foot(string $type='client'): void { if($type==='admin') echo '</div></main></div>'; else echo '</main><footer id="site-footer"></footer>'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="../assets/js/layout.js"></script></body></html><?php }
function product_card(array $p): void { ?>
<div class="col-6 col-md-4 col-xl-3"><article class="product-card h-100"><a href="product.php?id=<?=(int)$p['id']?>"><img class="w-100" style="height:190px;object-fit:cover" src="<?=h($p['image'] ?: 'https://placehold.co/600x450?text=Product')?>" alt="<?=h($p['name'])?>"></a><div class="p-3"><div class="small text-muted mb-1"><?=h($p['category_name']??'Tech gear')?></div><h3 class="h6"><a class="text-decoration-none text-dark" href="product.php?id=<?=(int)$p['id']?>"><?=h($p['name'])?></a></h3><strong><?=money($p['price'])?></strong><?php if(!empty($p['old_price'])): ?><del class="text-muted small ms-2"><?=money($p['old_price'])?></del><?php endif; ?><div class="d-flex gap-2 mt-3"><form method="post" action="actions.php" class="flex-grow-1"><?=csrf_field()?><input type="hidden" name="action" value="add_cart"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><input type="hidden" name="quantity" value="1"><button class="btn btn-primary btn-sm w-100" <?=$p['stock']<1?'disabled':''?>>Add to cart</button></form><form method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="wishlist"><input type="hidden" name="product_id" value="<?=(int)$p['id']?>"><button class="btn btn-outline-secondary btn-sm" title="Add to wishlist"><i class="bi bi-heart"></i></button></form></div></div></article></div>
<?php }
verify_csrf();