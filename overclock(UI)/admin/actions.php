<?php require_once __DIR__.'/../includes/app.php';$admin=require_admin();if($_SERVER['REQUEST_METHOD']!=='POST')go('dashboard.php');$a=$_POST['action']??'';try{
 if($a==='save_product'){ $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$cat=(int)($_POST['category_id']??0);$price=(float)($_POST['price']??0);$stock=max(0,(int)($_POST['stock']??0));$image=trim($_POST['image']??'');$desc=trim($_POST['description']??'');$specs=trim($_POST['specs']??'');$old=($_POST['old_price']??'')!==''?(float)$_POST['old_price']:null;if ($name === '' || mb_strlen($name) > 150) {
    throw new Exception('Product name is required and must not exceed 150 characters.');
}

if ($cat < 1) {
    throw new Exception('Please select a valid product category.');
}

if (!is_finite($price) || $price <= 0) {
    throw new Exception('Enter a valid product price greater than zero.');
}

if ($old !== null && (!is_finite($old) || $old < 0)) {
    throw new Exception('Enter a valid old price.');
}

if ($old !== null && $old <= $price) {
    throw new Exception('Old price must be higher than the current price.');
}

if ($stock < 0) {
    throw new Exception('Stock cannot be negative.');
}

if ($image !== '' && !filter_var($image, FILTER_VALIDATE_URL)) {
    throw new Exception('Enter a valid image URL.');
}

$categoryExists = row(
    'SELECT id FROM categories WHERE id = ?',
    'i',
    [$cat]
);

if (!$categoryExists) {
    throw new Exception('Selected category does not exist.');
}if($id){$s=stmt('UPDATE products SET name=?,category_id=?,price=?,old_price=?,stock=?,image=?,description=?,specs=?,visible=? WHERE id=?','siddisssii',[$name,$cat,$price,$old,$stock,$image,$desc,$specs,isset($_POST['visible'])?1:0,$id]);}else{$s=stmt('INSERT INTO products(name,category_id,price,old_price,stock,image,description,specs,visible) VALUES(?,?,?,?,?,?,?,?,?)','siddisssi',[$name,$cat,$price,$old,$stock,$image,$desc,$specs,isset($_POST['visible'])?1:0]);}$s->close();flash('Product saved.');go('catalog.php');}
 
if ($a === 'delete_product') {
    $productId = (int)($_POST['id'] ?? 0);

    if ($productId < 1) {
        throw new Exception('Invalid product.');
    }

    $product = row(
        'SELECT id FROM products WHERE id = ?',
        'i',
        [$productId]
    );

    if (!$product) {
        throw new Exception('Product not found.');
    }

    $orderHistory = row(
        'SELECT COUNT(*) AS total
         FROM order_items
         WHERE product_id = ?',
        'i',
        [$productId]
    );

    if ((int)($orderHistory['total'] ?? 0) > 0) {
        $s = stmt(
            'UPDATE products SET visible = 0 WHERE id = ?',
            'i',
            [$productId]
        );

        $s->close();

        flash(
            'This product has order history, so it was hidden instead of deleted.',
            'warning'
        );

        go('catalog.php');
    }

    $s = stmt(
        'DELETE FROM products WHERE id = ?',
        'i',
        [$productId]
    );

    $s->close();

    flash('Product deleted successfully.');
    go('catalog.php');
}

 
if ($a === 'update_order') {
    $orderId = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    $allowedStatuses = [
        'Pending',
        'Processing',
        'Shipped',
        'Delivered',
        'Cancelled'
    ];

    if ($orderId < 1) {
        throw new Exception('Invalid order reference.');
    }

    if (!in_array($status, $allowedStatuses, true)) {
        throw new Exception(
            'Invalid order status. Payment statuses must not be set manually.'
        );
    }

    $existingOrder = row(
        'SELECT id, status, payment_method, payment_status FROM orders WHERE id = ?',
        'i',
        [$orderId]
    );

    if (!$existingOrder) {
        throw new Exception('Order not found.');
    }

    $currentStatus = $existingOrder['status'];

    if ($status === 'Delivered' && !in_array($existingOrder['payment_method'], ['Cash on Delivery', 'COD'], true) && ($existingOrder['payment_status'] ?? 'Pending') !== 'Paid') {
        throw new Exception('Confirm the online demo payment before marking this order Delivered.');
    }

    if (in_array($currentStatus, ['Cancelled', 'Delivered'], true)) {
        throw new Exception(
            'This order is already ' . strtolower($currentStatus) .
            ' and cannot be changed.'
        );
    }

    if ($currentStatus === 'Shipped' && $status === 'Processing') {
        throw new Exception('A shipped order cannot return to processing.');
    }

    if ($currentStatus === 'Processing' && $status === 'Pending') {
        throw new Exception('A processing order cannot return to pending.');
    }

    if ($status === 'Delivered' && in_array($existingOrder['payment_method'], ['Cash on Delivery', 'COD'], true) && ($existingOrder['payment_status'] ?? 'Pending') !== 'Paid') {
        $reference = 'COD-' . $orderId . '-' . strtoupper(bin2hex(random_bytes(4)));
        $s = stmt(
            "UPDATE orders
             SET status='Delivered', payment_status='Paid', transaction_reference=?, paid_at=CURRENT_TIMESTAMP
             WHERE id=? AND payment_status='Pending'",
            'si',
            [$reference, $orderId]
        );
        $s->close();
    } else {
        $s = stmt(
            'UPDATE orders SET status = ? WHERE id = ?',
            'si',
            [$status, $orderId]
        );
        $s->close();
    }

    flash('Order status updated successfully.');
    go('orders.php');
}

 
if ($a === 'update_user') {
    $userId = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'customer';

    if ($userId < 1) {
        throw new Exception('Invalid user account.');
    }

    if ($name === '' || mb_strlen($name) > 150) {
        throw new Exception('Enter a valid full name.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Enter a valid email address.');
    }

    if (!in_array($role, ['admin', 'customer'], true)) {
        throw new Exception('Invalid account role.');
    }

    if ($userId === (int)$admin['id'] && $role !== 'admin') {
        throw new Exception('You cannot remove your own administrator role.');
    }

    $existingUser = row(
        'SELECT id FROM users WHERE id = ?',
        'i',
        [$userId]
    );

    if (!$existingUser) {
        throw new Exception('User account not found.');
    }

    $duplicateEmail = row(
        'SELECT id FROM users WHERE email = ? AND id <> ?',
        'si',
        [$email, $userId]
    );

    if ($duplicateEmail) {
        throw new Exception('That email address is already being used.');
    }

    $s = stmt(
        'UPDATE users SET fullname = ?, email = ?, role = ? WHERE id = ?',
        'sssi',
        [$name, $email, $role, $userId]
    );

    $s->close();

    flash('User account updated successfully.');
    go('users.php');
}

 if($a==='delete_user'){ if((int)$_POST['id']===(int)$admin['id'])throw new Exception('You cannot delete your own admin account.');$s=stmt('DELETE FROM users WHERE id=?','i',[(int)$_POST['id']]);$s->close();flash('User deleted.');go('users.php');}
 if($a==='review_status'){ $status=$_POST['status']==='approved'?'approved':'rejected';$s=stmt('UPDATE reviews SET status=? WHERE review_id=?','si',[$status,(int)$_POST['id']]);$s->close();flash('Review updated.');go('reviews.php');}
 if($a==='delete_review'){ $s=stmt('DELETE FROM reviews WHERE review_id=?','i',[(int)$_POST['id']]);$s->close();flash('Review deleted.');go('reviews.php');}
 if($a==='save_admin_profile'){ $name=trim($_POST['fullname']??'');$email=trim($_POST['email']??'');if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new Exception('Enter a valid name and email.');$s=stmt('UPDATE users SET fullname=?,email=? WHERE id=?','ssi',[$name,$email,$admin['id']]);$s->close();$_SESSION['fullname']=$name;flash('Admin profile saved.');go('settings.php');}
 if($a==='save_store_settings'){ $settings=['store_name'=>trim($_POST['store_name']??'Overclock'),'support_email'=>trim($_POST['support_email']??''),'shipping_fee'=>(string)max(0,(float)($_POST['shipping_fee']??0)),'free_shipping_threshold'=>(string)max(0,(float)($_POST['free_shipping_threshold']??0))]; foreach($settings as $k=>$v){$s=stmt('INSERT INTO store_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)','ss',[$k,$v]);$s->close();} flash('Store settings saved.'); go('settings.php');}
 
if($a==='admin_password') {
    $old = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';

    if(strlen($new) < 8) {
        throw new Exception('Password must be at least 8 characters.');
    }

    $r = row(
        'SELECT password FROM users WHERE id=?',
        'i',
        [$admin['id']]
    );

    if(!$r || !password_verify($old, $r['password'])) {
        throw new Exception('Current password is incorrect.');
    }

    if(password_verify($new, $r['password'])) {
        throw new Exception('New password must be different from your current password.');
    }

    $hash = password_hash($new, PASSWORD_DEFAULT);

    $s = stmt(
        'UPDATE users SET password=? WHERE id=?',
        'si',
        [$hash, $admin['id']]
    );

    $updated = $s->affected_rows;
    $s->close();

    if($updated !== 1) {
        throw new Exception('Password was not updated in the database.');
    }

    $check = row(
        'SELECT password FROM users WHERE id=?',
        'i',
        [$admin['id']]
    );

    if(!$check || !password_verify($new, $check['password'])) {
        throw new Exception('Password update could not be verified. Please try again.');
    }

    flash('Admin password successfully updated.');
    go('settings.php');
}

 throw new Exception('Unknown action.');
}catch(Throwable $e){flash($e->getMessage(),'danger');go($_SERVER['HTTP_REFERER']??'dashboard.php');}
