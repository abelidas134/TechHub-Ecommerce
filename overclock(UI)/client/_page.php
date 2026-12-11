<?php require_once __DIR__.'/../includes/app.php'; $key=basename($_SERVER['SCRIPT_NAME'],'.php'); $title='Overclock Store'; $active=$key; $u=user();
if($key==='login' && $_SERVER['REQUEST_METHOD']==='POST'){ $identity=trim($_POST['identity']??'');$s=stmt('SELECT * FROM users WHERE email=? OR username=?','ss',[$identity,$identity]);$account=$s->get_result()->fetch_assoc();$s->close();if($account&&password_verify($_POST['password']??'',$account['password'])){session_regenerate_id(true);$_SESSION['user_id']=(int)$account['id'];$_SESSION['role']=$account['role'];$_SESSION['fullname']=$account['fullname'];flash('Welcome back, '.($account['fullname']?:$account['username']).'!');if(strtolower($account['role'])==='admin')go('../admin/dashboard.php');go('index.php');}flash('Invalid username/email or password.','danger');}
if($key==='register'&&$_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['fullname']??'');$email=trim($_POST['email']??'');$username=trim($_POST['username']??'');$pw=$_POST['password']??'';if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<8)flash('Complete all fields. Password must be at least 8 characters.','danger');else{try{$hash=password_hash($pw,PASSWORD_DEFAULT);$s=stmt("INSERT INTO users(fullname,email,username,password,role) VALUES(?,?,?,?, 'customer')",'ssss',[$name,$email,$username,$hash]);$s->close();flash('Account created. You can now sign in.');go('login.php');}catch(Throwable $e){flash('Email or username is already in use.','danger');}} }
if($key==='logout'){unset($_SESSION['user_id'],$_SESSION['role'],$_SESSION['fullname']);session_regenerate_id(true);flash('You have been signed out.');go('index.php');}
if($key==='index'){ $title='Overclock | Gear for the Win';$cats=rows('SELECT c.*,COUNT(p.id) product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id AND p.visible=1 GROUP BY c.id ORDER BY c.name');$featured=rows('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.visible=1 ORDER BY p.is_featured DESC,p.sold DESC LIMIT 8');page_head($title,'client','home'); ?>
<section class="hero p-4 p-lg-5 mb-5 text-white" style="background:linear-gradient(120deg,#071a33,#123e72);border-radius:20px"><div class="row align-items-center"><div class="col-lg-7"><span class="badge bg-primary mb-3">OVERCLOCK PERFORMANCE GEAR</span><h1 class="display-4 fw-bold">Built for the <span class="text-info">Win.</span></h1><p class="lead text-white-50">Upgrade your setup with gear made for gamers, streamers and creators.</p><a href="products.php" class="btn btn-primary btn-lg">Shop Now</a> <a href="products.php?sort=price_low" class="btn btn-outline-light btn-lg">Explore Gear</a></div><div class="col-lg-5 text-center"><i class="bi bi-pc-display-horizontal" style="font-size:10rem;color:#69b7ff"></i></div></div></section>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h3">Shop by Category</h2><a href="products.php">View all</a></div><div class="row g-3 mb-5"><?php foreach($cats as $c):?><div class="col-6 col-md-3"><a class="category-card d-block p-3 text-decoration-none text-dark" href="products.php?category=<?=urlencode($c['name'])?>"><strong><?=h($c['name'])?></strong><div class="small text-muted"><?= (int)$c['product_count']?> products</div></a></div><?php endforeach;?></div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h3">Featured Gear</h2><a href="products.php">See all products</a></div><div class="row g-3"><?php foreach($featured as $p)product_card($p);?></div>
<?php page_foot(); exit; }
if($key==='products'){ $title=isset($_GET['deal'])&&$_GET['deal']==='1'?'Deals & Discounts':(($_GET['category']??'')!==''?trim($_GET['category']).' Products':'Shop All Products');$q=trim($_GET['q']??'');$category=trim($_GET['category']??'');$sort=$_GET['sort']??'featured';$min=$_GET['min']??'';$max=$_GET['max']??'';$where=['p.visible=1'];$types='';$params=[];$deal=isset($_GET['deal'])&&$_GET['deal']==='1';if($deal)$where[]='p.old_price IS NOT NULL AND p.old_price>p.price';if($q!==''){$where[]='(p.name LIKE ? OR p.description LIKE ?)';$types.='ss';$params[]="%$q%";$params[]="%$q%";}if($category==='Components'){$where[]="c.name IN ('PC Cases','Cooling','Memory','Streaming')";}elseif($category!==''){$where[]='c.name=?';$types.='s';$params[]=$category;}if($min!==''&&is_numeric($min)){$where[]='p.price>=?';$types.='d';$params[]=(float)$min;}if($max!==''&&is_numeric($max)){$where[]='p.price<=?';$types.='d';$params[]=(float)$max;}if(isset($_GET['in_stock']))$where[]='p.stock>0';$order=['price_low'=>'p.price ASC','price_high'=>'p.price DESC','newest'=>'p.id DESC','best'=>'p.sold DESC','featured'=>'p.is_featured DESC,p.sold DESC'][$sort]??'p.is_featured DESC,p.sold DESC';$sql='SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE '.implode(' AND ',$where).' ORDER BY '.$order;$products=rows($sql,$types,$params);$cats=rows('SELECT name FROM categories ORDER BY name');page_head($title,'client','shop');?>
<div class="page-banner mb-4"><nav class="crumbs"><a href="index.php">Home</a> / Shop</nav><h1><?=h($title)?></h1><p class="text-muted"><?=$deal?'Explore currently discounted products.':'Browse our gaming gear and PC components.'?></p></div><div class="row g-4"><aside class="col-lg-3"><form class="card-oc p-3" method="get"><h2 class="h5">Filter Products</h2><label class="form-label">Search</label><input class="form-control mb-3" name="q" value="<?=h($q)?>" placeholder="Product name"><label class="form-label">Category</label><select class="form-select mb-3" name="category"><option value="">All categories</option><?php foreach($cats as $c):?><option <?= $category===$c['name']?'selected':''?>><?=h($c['name'])?></option><?php endforeach;?></select><div class="row g-2"><div class="col"><label class="form-label">Min ₱</label><input class="form-control" type="number" name="min" min="0" value="<?=h($min)?>"></div><div class="col"><label class="form-label">Max ₱</label><input class="form-control" type="number" name="max" min="0" value="<?=h($max)?>"></div></div><div class="form-check my-3"><input class="form-check-input" type="checkbox" name="in_stock" value="1" <?=isset($_GET['in_stock'])?'checked':''?>><label class="form-check-label">In stock only</label></div><button class="btn btn-primary w-100">Apply filters</button><a class="btn btn-outline-secondary w-100 mt-2" href="products.php">Clear</a></form></aside><section class="col-lg-9"><div class="d-flex justify-content-between align-items-center mb-3"><span class="text-muted"><?=count($products)?> products found</span><form><input type="hidden" name="q" value="<?=h($q)?>"><input type="hidden" name="category" value="<?=h($category)?>"><select class="form-select" name="sort" onchange="this.form.submit()"><option value="featured">Featured</option><option value="price_low" <?=$sort==='price_low'?'selected':''?>>Price: low to high</option><option value="price_high" <?=$sort==='price_high'?'selected':''?>>Price: high to low</option><option value="newest" <?=$sort==='newest'?'selected':''?>>Newest</option><option value="best" <?=$sort==='best'?'selected':''?>>Best sellers</option></select></form></div><div class="row g-3"><?php if(!$products):?><div class="col-12"><div class="card-oc p-5 text-center">No products match your filters.</div></div><?php endif;?><?php foreach($products as $p)product_card($p);?></div></section></div>
<?php page_foot();exit; }
if($key==='product'){ $id=(int)($_GET['id']??0);$p=row('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.visible=1','i',[$id]);if(!$p){http_response_code(404);page_head('Product not found');echo '<div class="alert alert-warning">Product not found.</div>';page_foot();exit;}$reviews=rows("SELECT r.*,u.fullname FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? AND r.status='approved' ORDER BY r.created_at DESC",'i',[$id]);page_head($p['name'],'client','shop');?>
<nav class="crumbs mb-3"><a href="index.php">Home</a> / <a href="products.php">Shop</a> / <?=h($p['name'])?></nav><div class="row g-4"><div class="col-lg-6"><img class="w-100 rounded-4 bg-white" style="object-fit:cover;max-height:500px" src="<?=h($p['image'])?>" alt="<?=h($p['name'])?>"></div><div class="col-lg-6"><span class="text-muted"><?=h($p['category_name'])?></span><h1 class="display-6 fw-bold"><?=h($p['name'])?></h1><h2 class="text-primary"><?=money($p['price'])?></h2><?php if($p['old_price']):?><del class="text-muted"><?=money($p['old_price'])?></del><?php endif;?><p class="my-4"><?=nl2br(h($p['description']))?></p><?php if($p['specs']):?><div class="card-oc p-3 mb-3"><strong>Specifications</strong><p class="mb-0 mt-2"><?=nl2br(h($p['specs']))?></p></div><?php endif;?><p>Availability: <strong><?=$p['stock']>0?'In stock ('.(int)$p['stock'].')':'Out of stock'?></strong></p><form action="actions.php" method="post" class="d-flex gap-2"><?=csrf_field()?><input type="hidden" name="action" value="add_cart"><input type="hidden" name="product_id" value="<?=$id?>"><input class="form-control" style="max-width:90px" type="number" min="1" max="99" name="quantity" value="1"><button class="btn btn-primary" <?=$p['stock']<1?'disabled':''?>>Add to Cart</button></form><form action="actions.php" method="post" class="mt-2"><?=csrf_field()?><input type="hidden" name="action" value="wishlist"><input type="hidden" name="product_id" value="<?=$id?>"><button class="btn btn-outline-secondary"><i class="bi bi-heart"></i> Add to Wishlist</button></form></div></div><hr class="my-5"><h2 class="h4">Customer Reviews</h2><?php foreach($reviews as $r):?><div class="card-oc p-3 mb-2"><strong><?=h($r['title'])?></strong><span class="text-warning ms-2"><?=str_repeat('★',(int)$r['rating'])?></span><p class="mb-1"><?=h($r['review_text'])?></p><small class="text-muted">By <?=h($r['fullname'])?></small></div><?php endforeach;?><?php if($u):?><form class="card-oc p-3 mt-3" action="actions.php" method="post"><?=csrf_field()?><input type="hidden" name="action" value="review"><input type="hidden" name="product_id" value="<?=$id?>"><h3 class="h5">Write a review</h3><select name="rating" class="form-select mb-2" style="max-width:160px"><?php for($n=5;$n>=1;$n--):?><option value="<?=$n?>"><?=$n?> stars</option><?php endfor;?></select><input class="form-control mb-2" name="title" placeholder="Review title"><textarea class="form-control mb-2" name="review_text" rows="3" placeholder="Share your experience"></textarea><button class="btn btn-primary">Submit Review</button></form><?php else:?><p><a href="login.php">Sign in</a> to write a review.</p><?php endif;?>
<?php page_foot();exit; }
if($key==='cart'){ $items=cart_items();$total=array_sum(array_column($items,'line_total'));page_head('Your Cart','client','cart');?>
<h1 class="h2 mb-4">Shopping Cart</h1><?php if(!$items):?><div class="card-oc p-5 text-center"><i class="bi bi-cart3 display-4 text-muted"></i><h2 class="h4 mt-3">Your cart is empty</h2><a class="btn btn-primary" href="products.php">Continue Shopping</a></div><?php else:?><form action="actions.php" method="post"><?=csrf_field()?><input type="hidden" name="action" value="update_cart"><div class="row g-4"><div class="col-lg-8"><?php foreach($items as $it):?><div class="cart-card p-3 mb-3 d-flex gap-3 align-items-center"><img src="<?=h($it['image'])?>" style="width:100px;height:90px;object-fit:cover" alt=""><div class="flex-grow-1"><a href="product.php?id=<?=$it['id']?>" class="fw-bold text-decoration-none"><?=h($it['name'])?></a><div><?=money($it['price'])?></div><small class="text-muted">Stock: <?=$it['stock']?></small></div><input class="form-control" style="max-width:85px" type="number" min="0" max="99" name="qty[<?=$it['cart_item_id']?>]" value="<?=$it['quantity']?>"><strong><?=money($it['line_total'])?></strong></div><?php endforeach;?><button class="btn btn-outline-secondary">Update Cart</button></div><aside class="col-lg-4"><div class="card-oc p-4"><h2 class="h5">Order Summary</h2><div class="d-flex justify-content-between my-3"><span>Subtotal</span><strong><?=money($total)?></strong></div><div class="d-flex justify-content-between"><span>Shipping</span><span>Calculated at checkout</span></div><hr><div class="d-flex justify-content-between"><strong>Total</strong><strong class="text-primary"><?=money($total)?></strong></div><a href="checkout.php" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a></div></aside></div></form><?php endif;?>
<?php page_foot();exit; }
if($key==='checkout'){ $u=require_login();$items=cart_items();$subtotal=array_sum(array_column($items,'line_total'));$cfg=row("SELECT setting_value FROM store_settings WHERE setting_key='shipping_fee'");$threshold=row("SELECT setting_value FROM store_settings WHERE setting_key='free_shipping_threshold'");$shipping=$subtotal >= (float)($threshold['setting_value']??5000) ? 0 : (float)($cfg['setting_value']??150);$total=$subtotal+$shipping;page_head('Checkout','client','cart');?>
<h1 class="h2 mb-4">Checkout</h1><?php if(!$items):?><div class="alert alert-info">Your cart is empty. <a href="products.php">Shop now</a>.</div><?php else:?><div class="row g-4"><div class="col-lg-7"><form action="actions.php" method="post" class="card-oc p-4"><?=csrf_field()?><input type="hidden" name="action" value="checkout"><h2 class="h5">Customer</h2><p><?=h($u['fullname'])?> · <?=h($u['email'])?></p><h2 class="h5 mt-4">Delivery Details</h2><label class="form-label">Delivery Address</label><textarea class="form-control mb-3" name="shipping_address" rows="3" required></textarea><label class="form-label">Contact Number</label><input class="form-control mb-3" type="tel" name="contact_number" required><h2 class="h5 mt-4">Payment Method</h2><?php foreach(['Cash on Delivery','GCash','Credit/Debit Card'] as $m):?><div class="form-check border rounded p-3 mb-2"><input class="form-check-input" type="radio" name="payment_method" value="<?=h($m)?>" <?=$m==='Cash on Delivery'?'checked':''?>><label class="form-check-label"><?=h($m)?></label></div><?php endforeach;?><p class="small text-muted">GCash and Credit/Debit Card use a successful simulated demo confirmation. No real payment, card details, or OTP is collected. Cash on Delivery is marked Paid only when the order is Delivered.</p><button class="btn btn-primary btn-lg w-100">Place Order</button></form></div><div class="col-lg-5"><div class="card-oc p-4"><h2 class="h5">Order Summary</h2><?php foreach($items as $it):?><div class="d-flex justify-content-between py-2"><span><?=h($it['name'])?> × <?=$it['quantity']?></span><strong><?=money($it['line_total'])?></strong></div><?php endforeach;?><div class="d-flex justify-content-between"><span>Subtotal</span><span><?=money($subtotal)?></span></div><div class="d-flex justify-content-between"><span>Shipping</span><span><?=$shipping<=0?'Free':money($shipping)?></span></div><hr><div class="d-flex justify-content-between"><strong>Total</strong><strong><?=money($total)?></strong></div></div></div></div><?php endif;?>
<?php page_foot();exit; }
if($key==='login'||$key==='register'){ $isLogin=$key==='login';page_head($isLogin?'Sign In':'Create Account');?><div class="row justify-content-center"><div class="col-md-6 col-lg-5"><div class="card-oc p-4 p-lg-5"><div class="text-center mb-4"><i class="bi bi-cpu display-4 text-primary"></i><h1 class="h3 mt-2"><?=$isLogin?'Welcome back':'Create your account'?></h1><p class="text-muted"><?=$isLogin?'Sign in to continue shopping.':'Join Overclock and track your orders.'?></p></div><form method="post"><?=csrf_field()?><?php if(!$isLogin):?><label class="form-label">Full name</label><input class="form-control mb-3" name="fullname" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Username</label><input class="form-control mb-3" name="username" required><?php else:?><label class="form-label">Email or username</label><input class="form-control mb-3" name="identity" required><?php endif;?><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" minlength="8" required><button class="btn btn-primary btn-lg w-100"><?=$isLogin?'Sign In':'Create Account'?></button></form><p class="text-center mt-3 mb-0"><?=$isLogin?'New to Overclock? <a href="register.php">Create an account</a>':'Already registered? <a href="login.php">Sign in</a>'?></p></div></div></div><?php page_foot();exit; }
if($key==='wishlist'){ $u=require_login();$items=rows('SELECT p.*,c.name category_name FROM wishlist w JOIN products p ON p.id=w.product_id LEFT JOIN categories c ON c.id=p.category_id WHERE w.user_id=? ORDER BY w.added_at DESC','i',[$u['id']]);page_head('Wishlist','client','wishlist');?><h1 class="h2 mb-4">My Wishlist</h1><div class="row g-3"><?php foreach($items as $p):?><div class="col-6 col-md-4 col-xl-3"><div class="product-card h-100"><img class="w-100" style="height:170px;object-fit:cover" src="<?=h($p['image'])?>"><div class="p-3"><a href="product.php?id=<?=$p['id']?>" class="fw-bold text-decoration-none"><?=h($p['name'])?></a><p><?=money($p['price'])?></p><form action="actions.php" method="post"><?=csrf_field()?><input type="hidden" name="action" value="remove_wishlist"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="btn btn-outline-danger btn-sm">Remove</button></form></div></div></div><?php endforeach;?><?php if(!$items):?><div class="col-12"><div class="card-oc p-5 text-center">Your wishlist is empty.</div></div><?php endif;?></div><?php page_foot();exit; }
if($key==='profile') {
    $u = require_login();

    page_head('My Profile', 'client', 'account');
    ?>

    <div class="container py-3">

      <div class="mb-4">
        <span class="text-primary fw-semibold small">ACCOUNT INFORMATION</span>
        <h1 class="h2 fw-bold mt-2">My Profile</h1>
        <p class="text-muted">
          View your personal account information.
        </p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-7">

          <div class="card-oc p-4 p-lg-5">

            <div class="text-center mb-4">

              <div class="rounded-circle bg-primary bg-opacity-10 text-primary
                d-inline-flex align-items-center justify-content-center mb-3"
                style="width:75px;height:75px;font-size:30px">

                <i class="bi bi-person-fill"></i>

              </div>

              <h2 class="h4 fw-bold mb-1">
                <?=h($u['fullname'])?>
              </h2>

              <span class="badge rounded-pill text-bg-primary">
                Customer Account
              </span>

            </div>

            <hr>

            <div class="mb-4">
              <label class="form-label text-muted small">
                Username
              </label>

              <div class="form-control bg-body-secondary">
                <?=h($u['username'])?>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label text-muted small">
                Full Name
              </label>

              <div class="form-control bg-body-secondary">
                <?=h($u['fullname'])?>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label text-muted small">
                Email Address
              </label>

              <div class="form-control bg-body-secondary">
                <?=h($u['email'])?>
              </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-wrap gap-2">
              <a href="orders.php" class="btn btn-outline-primary">
                <i class="bi bi-box-seam me-1"></i>
                My Orders
              </a>

              <a href="logout.php" class="btn btn-outline-danger">
                <i class="bi bi-box-arrow-right me-1"></i>
                Sign Out
              </a>
            </div>

          </div>

        </div>
      </div>

    </div>

    <?php
    page_foot();
    exit;
}

if($key==='change-password'){
    $u=require_login();
    page_head('Change Password','client','account');
    ?>

    <div class="container py-3">
        <div class="mb-4">
            <span class="text-primary fw-semibold small">ACCOUNT SECURITY</span>
            <h1 class="h2 fw-bold mt-2">Change Password</h1>
            <p class="text-muted">Update your account password to keep your account secure.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <form class="card-oc p-4 p-lg-5" method="post" action="actions.php">
                    <?=csrf_field()?>
                    <input type="hidden" name="action" value="change_password">

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input class="form-control" type="password"
                               name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input class="form-control" type="password"
                               name="new_password" minlength="8" required>
                        <small class="text-muted">At least 8 characters.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input class="form-control" type="password"
                               name="confirm_password" minlength="8" required>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-shield-check me-1"></i>
                            Update Password
                        </button>

                        <a href="profile.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    page_foot();
    exit;
}

if($key==='orders'){ $u=require_login();$orders=rows('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC','i',[$u['id']]);page_head('My Orders','client','account');?><h1 class="h2 mb-4">My Orders</h1><div class="card-oc p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Order</th><th>Date</th><th>Payment</th><th>Total</th><th>Order Status</th><th>Payment Status</th><th></th></tr></thead><tbody><?php foreach($orders as $o):?><tr><td>#<?= (int)$o['id']?></td><td><?=h($o['created_at'])?></td><td><?=in_array($o['payment_method'],['COD','Cash on Delivery'],true)?'Cash on Delivery':h($o['payment_method'])?></td><td><?=money($o['total'])?></td><td><span class="badge text-bg-secondary"><?=h($o['status'])?></span></td><td><span class="badge <?=($o['payment_status']??'Pending')==='Paid'?'text-bg-success':'text-bg-warning'?>"><?=h($o['payment_status']??'Pending')?></span></td><td><a class="btn btn-sm btn-outline-primary" href="order-details.php?id=<?=$o['id']?>">Details</a></td></tr><?php endforeach;?><?php if(!$orders):?><tr><td colspan="7" class="text-center text-muted">No orders yet.</td></tr><?php endif;?></tbody></table></div><?php page_foot();exit; }
if($key==='order-details'){ $u=require_login();$id=(int)($_GET['id']??0);$o=row('SELECT * FROM orders WHERE id=? AND user_id=?','ii',[$id,$u['id']]);if(!$o){flash('Order not found.','warning');go('orders.php');}$items=rows('SELECT oi.*,p.name,p.image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?','i',[$id]);page_head('Order #'.$id,'client','account');?><h1 class="h2">Order #<?=$id?></h1><p class="text-muted">Placed <?=h($o['created_at'])?> · <?=h($o['status'])?></p><div class="card-oc p-3 table-responsive"><table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody><?php foreach($items as $it):?><tr><td><?=h($it['name']??'Removed product')?></td><td><?=$it['quantity']?></td><td><?=money($it['price'])?></td><td><?=money($it['price']*$it['quantity'])?></td></tr><?php endforeach;?></tbody></table><div class="text-end h5">Total: <?=money($o['total'])?></div><div>Payment Method: <?=in_array($o['payment_method'],['COD','Cash on Delivery'],true)?'Cash on Delivery':h($o['payment_method'])?></div><div>Payment Status: <strong><?=h($o['payment_status']??'Pending')?></strong></div><?php if(!empty($o['transaction_reference'])):?><div>Transaction Reference: <strong><?=h($o['transaction_reference'])?></strong></div><?php endif;?><?php if(($o['payment_status']??'Pending')!=='Paid' && in_array($o['payment_method'],['GCash','Credit/Debit Card'],true) && $o['status']!=='Cancelled'):?><a class="btn btn-primary mt-3" href="demo-payment.php?id=<?=(int)$o['id']?>">Continue Demo Payment</a><?php endif;?><div class="mt-2">Delivery Address: <?=nl2br(h($o['shipping_address']??''))?></div><div>Contact: <?=h($o['contact_number']??'')?></div></div><a href="orders.php" class="btn btn-outline-secondary mt-3">Back to Orders</a><?php page_foot();exit; }
http_response_code(404);page_head('Page not found');echo '<div class="alert alert-warning">Page not found.</div>';page_foot();
