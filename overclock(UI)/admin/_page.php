<?php require_once __DIR__.'/../includes/app.php';$admin=require_admin();$key=basename($_SERVER['SCRIPT_NAME'],'.php');$titles=['profile'=>'Admin Profile','catalog'=>'Product Catalog','inventory'=>'Inventory Management','accounts'=>'Account Management','users'=>'User Management','orders'=>'Order Management','payments'=>'Payments','reviews'=>'Reviews','carts'=>'Shopping Cart Overview','settings'=>'Settings'];$title=$titles[$key]??'Admin';if($key==='login')go('login.php');page_head($title,'admin',$key);
if($key==='catalog'||$key==='inventory'){$search=trim($_GET['q']??'');$products=$search!==''?rows('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.name LIKE ? OR CAST(p.id AS CHAR) LIKE ? ORDER BY p.id DESC','ss',["%$search%","%$search%"]):rows('SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC');$cats=rows('SELECT * FROM categories ORDER BY name');$edit=row('SELECT * FROM products WHERE id=?','i',[(int)($_GET['edit']??0)]);$units=array_sum(array_column($products,'stock'));$value=0;foreach($products as $p)$value+=$p['stock']*$p['price'];?>
<div class="d-flex justify-content-between flex-wrap gap-3 mb-4"><div><h1 class="h3 fw-bold"><?=h($title)?></h1><p class="text-muted">Manage your live product catalog and inventory.</p></div><a href="?new=1#product-form" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Product</a></div><div class="row g-3 mb-4"><div class="col-md-4"><div class="stat-card p-3"><div class="stat-value"><?=count($products)?></div><div class="stat-label">Products</div></div></div><div class="col-md-4"><div class="stat-card p-3"><div class="stat-value"><?=number_format($units)?></div><div class="stat-label">Units in Stock</div></div></div><div class="col-md-4"><div class="stat-card p-3"><div class="stat-value"><?=money($value)?></div><div class="stat-label">Inventory Value</div></div></div></div>
<div class="card-oc p-3 mb-4" id="product-form"><h2 class="h5"><?=$edit?'Edit Product':'Add Product'?></h2><form method="post" action="actions.php" class="row g-3"><?=csrf_field()?><input type="hidden" name="action" value="save_product"><input type="hidden" name="id" value="<?=h($edit['id']??'')?>"><div class="col-md-6"><label class="form-label">Product Name</label><input class="form-control" name="name" required value="<?=h($edit['name']??'')?>"></div><div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category_id" required><?php foreach($cats as $c):?><option value="<?=$c['id']?>" <?=($edit['category_id']??'')==$c['id']?'selected':''?>><?=h($c['name'])?></option><?php endforeach;?></select></div><div class="col-md-3"><label class="form-label">Price (₱)</label><input class="form-control" type="number" step=".01" min=".01" name="price" required value="<?=h($edit['price']??'')?>"></div><div class="col-md-3"><label class="form-label">Old Price (₱)</label><input class="form-control" type="number" step=".01" min="0" name="old_price" value="<?=h($edit['old_price']??'')?>"></div><div class="col-md-3"><label class="form-label">Stock</label><input class="form-control" type="number" min="0" name="stock" value="<?=h($edit['stock']??0)?>"></div><div class="col-md-3"><label class="form-label">Image URL</label><input class="form-control" name="image" value="<?=h($edit['image']??'')?>"></div><div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="2"><?=h($edit['description']??'')?></textarea></div><div class="col-12"><label class="form-label">Specifications</label><textarea class="form-control" name="specs" rows="2"><?=h($edit['specs']??'')?></textarea></div><div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" name="visible" id="visible" <?=!isset($edit['visible'])||$edit['visible']?'checked':''?>><label class="form-check-label" for="visible">Visible in customer store</label></div><div class="col-12"><button class="btn btn-primary">Save Product</button><?php if($edit):?><a class="btn btn-outline-secondary" href="<?=$key?>.php">Cancel</a><?php endif;?></div></form></div>
<div class="card-oc p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Visibility</th><th>Actions</th></tr></thead><tbody><?php foreach($products as $p):?><tr><td><div class="d-flex align-items-center gap-2"><img src="<?=h($p['image'])?>" style="width:52px;height:45px;object-fit:cover" alt=""><strong><?=h($p['name'])?></strong></div></td><td><?=h($p['category_name'])?></td><td><?=money($p['price'])?></td><td><span class="badge text-bg-<?=$p['stock']<=0?'danger':($p['stock']<=5?'warning':'success')?>"><?=$p['stock']?></span></td><td><?=$p['visible']?'Visible':'Hidden'?></td><td><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$p['id']?>#product-form">Edit</a> <form class="d-inline" method="post" action="actions.php" onsubmit="return confirm('Delete this product?')"><?=csrf_field()?><input type="hidden" name="action" value="delete_product"><input type="hidden" name="id" value="<?=$p['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach;?></tbody></table></div></div>
<?php }
elseif($key==='orders'){$orders=rows('SELECT o.*,u.fullname,u.email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');?><h1 class="h3 mb-4">Order Management</h1><div class="card-oc p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Payment Method / Status</th><th>Total</th><th>Status / Update</th></tr></thead><tbody><?php foreach($orders as $o):?><tr><td>#<?=$o['id']?></td><td><?=h($o['fullname']??'Guest')?><br><small><?=h($o['email']??'')?></small></td><td><?=h($o['created_at'])?></td><td><?=in_array($o['payment_method'],['COD','Cash on Delivery'],true)?'Cash on Delivery':h($o['payment_method'])?><br><small class="text-muted">Payment: <?=h($o['payment_status']??'Pending')?></small></td><td><?=money($o['total'])?></td><td><form method="post" action="actions.php" class="d-flex gap-2"><?=csrf_field()?><input type="hidden" name="action" value="update_order"><input type="hidden" name="id" value="<?=$o['id']?>"><select class="form-select form-select-sm oc-select-arrow" name="status"><?php if($o['status']==='Paid'):?><option value="Paid" selected disabled>Legacy Paid — choose delivery status</option><?php endif;?><?php foreach(['Pending','Processing','Shipped','Delivered','Cancelled'] as $s):?><option value="<?=$s?>" <?=$o['status']===$s?'selected':''?>><?=$s?></option><?php endforeach;?></select><button class="btn btn-sm btn-primary">Save</button></form></td></tr><?php endforeach;?><?php if(!$orders):?><tr><td colspan="6" class="text-center">No orders yet.</td></tr><?php endif;?></tbody></table></div>
<?php }
elseif($key==='users'||$key==='accounts'){$users=rows('SELECT id,fullname,email,username,role FROM users ORDER BY id DESC');?><h1 class="h3 mb-4"><?=h($title)?></h1><div class="card-oc p-3 table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>Full Name</th><th>Email</th><th>Username</th><th>Role</th><th>Actions</th></tr></thead><tbody><?php foreach($users as $x):?><tr><form method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="update_user"><input type="hidden" name="id" value="<?=$x['id']?>"><td><?=$x['id']?></td><td><input class="form-control form-control-sm" name="fullname" value="<?=h($x['fullname'])?>"></td><td><input class="form-control form-control-sm" type="email" name="email" value="<?=h($x['email'])?>"></td><td><?=h($x['username'])?></td><td><select class="form-select form-select-sm oc-select-arrow" name="role"><option value="customer" <?=$x['role']==='customer'?'selected':''?>>Customer</option><option value="admin" <?=$x['role']==='admin'?'selected':''?>>Admin</option></select></td><td><button class="btn btn-sm btn-primary">Save</button></form><?php if($x['id']!=$admin['id']):?><form method="post" action="actions.php" class="d-inline" onsubmit="return confirm('Delete this user?')"><?=csrf_field()?><input type="hidden" name="action" value="delete_user"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table></div>
<?php }
elseif($key==='reviews'){$reviews=rows('SELECT r.*,u.fullname,p.name product_name FROM reviews r LEFT JOIN users u ON u.id=r.user_id LEFT JOIN products p ON p.id=r.product_id ORDER BY r.created_at DESC');?><h1 class="h3 mb-4">Reviews Moderation</h1><div class="card-oc p-3 table-responsive"><table class="table align-middle"><thead><tr><th>Customer</th><th>Product</th><th>Review</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach($reviews as $r):?><tr><td><?=h($r['fullname']??'User #'.$r['user_id'])?></td><td><?=h($r['product_name']??'Removed product')?></td><td><strong><?=h($r['title'])?></strong><br><?=h($r['review_text'])?></td><td><?=$r['rating']?>/5</td><td><?=h($r['status'])?></td><td><form method="post" action="actions.php" class="d-flex gap-1 mb-1"><?=csrf_field()?><input type="hidden" name="action" value="review_status"><input type="hidden" name="id" value="<?=$r['review_id']?>"><button class="btn btn-sm btn-success" name="status" value="approved">Approve</button><button class="btn btn-sm btn-warning" name="status" value="rejected">Reject</button></form><form method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="delete_review"><input type="hidden" name="id" value="<?=$r['review_id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach;?><?php if(!$reviews):?><tr><td colspan="6" class="text-center">No reviews yet.</td></tr><?php endif;?></tbody></table></div>
<?php }
elseif($key==='payments'){$payments=rows('SELECT o.id,o.total,o.payment_method,o.payment_status,o.transaction_reference,o.paid_at,o.created_at,u.fullname FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');?><h1 class="h3 mb-4">Payments</h1><p class="text-muted">Payment status is tracked separately from order delivery status. GCash and card confirmations are simulated for demonstration; no real payment gateway is connected.</p><div class="card-oc p-3 table-responsive"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Method</th><th>Amount</th><th>Payment Status</th><th>Transaction Reference</th><th>Paid Date</th></tr></thead><tbody><?php foreach($payments as $p):?><tr><td>#<?=$p['id']?></td><td><?=h($p['fullname']??'Guest')?></td><td><?=in_array($p['payment_method'],['COD','Cash on Delivery'],true)?'Cash on Delivery':h($p['payment_method'])?></td><td><?=money($p['total'])?></td><td><span class="badge <?=($p['payment_status']??'Pending')==='Paid'?'text-bg-success':'text-bg-warning'?>"><?=h($p['payment_status']??'Pending')?></span></td><td><?=h($p['transaction_reference']??'—')?></td><td><?=h($p['paid_at']??'—')?></td></tr><?php endforeach;?><?php if(!$payments):?><tr><td colspan="7" class="text-center">No payment records yet.</td></tr><?php endif;?></tbody></table></div>
<?php }
elseif($key==='carts'){$carts=rows('SELECT ci.cart_token,COUNT(*) item_count,SUM(ci.quantity) quantity,SUM(ci.quantity*p.price) total,MAX(ci.id) last_id FROM cart_items ci JOIN products p ON p.id=ci.product_id GROUP BY ci.cart_token ORDER BY last_id DESC');?><h1 class="h3 mb-4">Shopping Cart Overview</h1><div class="card-oc p-3 table-responsive"><table class="table"><thead><tr><th>Cart Reference</th><th>Distinct Items</th><th>Total Units</th><th>Cart Value</th></tr></thead><tbody><?php foreach($carts as $c):?><tr><td><?=h(substr($c['cart_token'],0,12))?>…</td><td><?=$c['item_count']?></td><td><?=$c['quantity']?></td><td><?=money($c['total'])?></td></tr><?php endforeach;?><?php if(!$carts):?><tr><td colspan="4" class="text-center">No active carts.</td></tr><?php endif;?></tbody></table></div>
<?php }
elseif($key==='profile') {
?>

<div class="mb-4">
  <span class="text-primary fw-semibold small">ADMINISTRATION</span>
  <h1 class="h3 fw-bold mt-2">Admin Profile</h1>
  <p class="text-muted">
    View your administrator account information.
  </p>
</div>

<div class="row justify-content-center">
  <div class="col-lg-7">

    <div class="card-oc p-4 p-lg-5">

      <div class="text-center mb-4">

        <div class="rounded-circle bg-primary bg-opacity-10 text-primary
          d-inline-flex align-items-center justify-content-center mb-3"
          style="width:75px;height:75px;font-size:30px">

          <i class="bi bi-shield-lock-fill"></i>

        </div>

        <h2 class="h4 fw-bold mb-1">
          <?=h($admin['fullname'])?>
        </h2>

        <span class="badge rounded-pill text-bg-primary">
          Administrator
        </span>

      </div>

      <hr>

      <div class="mb-4">
        <label class="form-label text-muted small">
          Username
        </label>

        <div class="form-control bg-body-secondary">
          <?=h($admin['username'])?>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label text-muted small">
          Full Name
        </label>

        <div class="form-control bg-body-secondary">
          <?=h($admin['fullname'])?>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label text-muted small">
          Email Address
        </label>

        <div class="form-control bg-body-secondary">
          <?=h($admin['email'])?>
        </div>
      </div>

      <hr class="my-4">

      <a href="settings.php" class="btn btn-outline-primary">
        <i class="bi bi-gear me-1"></i>
        Go to Settings
      </a>

    </div>

  </div>
</div>

<?php
}
elseif($key==='settings'){$store=[];try{foreach(rows('SELECT setting_key,setting_value FROM store_settings') as $sr)$store[$sr['setting_key']]=$sr['setting_value'];}catch(Throwable $e){}?><h1 class="h3 mb-4">Admin Settings</h1><div class="row g-4"><div class="col-lg-6"><form class="card-oc p-4" method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="save_admin_profile"><h2 class="h5">Admin Profile</h2><label class="form-label">Full name</label><input class="form-control mb-3" name="fullname" value="<?=h($admin['fullname'])?>" required><label class="form-label">Email</label><input class="form-control mb-3" name="email" type="email" value="<?=h($admin['email'])?>" required><button class="btn btn-primary">Save Profile</button></form></div><div class="col-lg-6"><form class="card-oc p-4" method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="admin_password"><h2 class="h5">Change Password</h2><label class="form-label">Current Password</label><input class="form-control mb-3" type="password" name="current_password" required><label class="form-label">New Password</label><input class="form-control mb-3" type="password" name="new_password" minlength="8" required><button class="btn btn-primary">Update Password</button></form></div><div class="col-lg-6"><form class="card-oc p-4" method="post" action="actions.php"><?=csrf_field()?><input type="hidden" name="action" value="save_store_settings"><h2 class="h5">Store Settings</h2><label class="form-label">Store Name</label><input class="form-control mb-3" name="store_name" value="<?=h($store['store_name']??'Overclock')?>"><label class="form-label">Support Email</label><input class="form-control mb-3" type="email" name="support_email" value="<?=h($store['support_email']??'support@overclock.test')?>"><label class="form-label">Shipping Fee (₱)</label><input class="form-control mb-3" type="number" min="0" step=".01" name="shipping_fee" value="<?=h($store['shipping_fee']??150)?>"><label class="form-label">Free Shipping Threshold (₱)</label><input class="form-control mb-3" type="number" min="0" step=".01" name="free_shipping_threshold" value="<?=h($store['free_shipping_threshold']??5000)?>"><button class="btn btn-primary">Save Store Settings</button></form></div></div><div class="alert alert-info mt-4">Online payment gateway processing is not connected. Checkout stores the selected method and order status only.</div>
<?php } page_foot('admin');
