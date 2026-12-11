<?php require_once __DIR__.'/../includes/app.php';
if($_SERVER['REQUEST_METHOD']!=='POST') go('index.php');
$action=$_POST['action']??''; $pid=(int)($_POST['product_id']??0); $qty = max(1, min(99, (int)($_POST['quantity'] ?? 1)));
try {
 
if ($action === 'add_cart') {
    $p = row(
        'SELECT id, stock FROM products WHERE id = ? AND visible = 1',
        'i',
        [$pid]
    );

    if (!$p || (int)$p['stock'] < 1) {
        throw new Exception('This product is currently unavailable.');
    }

    $existing = row(
        'SELECT id, quantity FROM cart_items WHERE cart_token = ? AND product_id = ?',
        'si',
        [$_SESSION['cart_token'], $pid]
    );

    $currentQty = (int)($existing['quantity'] ?? 0);
    $newQty = $currentQty + $qty;
    $availableStock = (int)$p['stock'];

    if ($newQty > $availableStock) {
        throw new Exception(
            'Only ' . $availableStock . ' unit(s) are currently available.'
        );
    }

    $s = stmt(
        'INSERT INTO cart_items (cart_token, product_id, quantity)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)',
        'sii',
        [$_SESSION['cart_token'], $pid, $newQty]
    );

    $s->close();

    flash('Product added to your cart.');
    go('cart.php');
}

 
if ($action === 'update_cart') {
    $quantities = $_POST['qty'] ?? [];

    if (!is_array($quantities)) {
        throw new Exception('Invalid cart information.');
    }

    foreach ($quantities as $id => $n) {
        $cartItemId = (int)$id;
        $newQty = (int)$n;

        // Confirm that this cart item belongs to the current session.
        $item = row(
            'SELECT ci.id, p.stock, p.name
             FROM cart_items ci
             INNER JOIN products p ON p.id = ci.product_id
             WHERE ci.id = ? AND ci.cart_token = ?',
            'is',
            [$cartItemId, $_SESSION['cart_token']]
        );

        if (!$item) {
            continue;
        }

        // Quantity zero removes the item.
        if ($newQty <= 0) {
            $s = stmt(
                'DELETE FROM cart_items
                 WHERE id = ? AND cart_token = ?',
                'is',
                [$cartItemId, $_SESSION['cart_token']]
            );

            $s->close();
            continue;
        }

        // Prevent excessive quantities.
        if ($newQty > 99) {
            throw new Exception('Maximum quantity allowed is 99.');
        }

        // Prevent ordering more than the available stock.
        if ($newQty > (int)$item['stock']) {
            throw new Exception(
                'Only ' . (int)$item['stock'] .
                ' unit(s) of ' . $item['name'] . ' are available.'
            );
        }

        $s = stmt(
            'UPDATE cart_items
             SET quantity = ?
             WHERE id = ? AND cart_token = ?',
            'iis',
            [$newQty, $cartItemId, $_SESSION['cart_token']]
        );

        $s->close();
    }

    flash('Cart updated successfully.');
    go('cart.php');
}

 if($action==='remove_cart') { $s=stmt('DELETE FROM cart_items WHERE id=? AND cart_token=?','is',[(int)$_POST['cart_item_id'],$_SESSION['cart_token']]);$s->close();flash('Item removed.');go('cart.php'); }
 if($action==='wishlist') { $u=require_login(); $s=stmt('INSERT IGNORE INTO wishlist(user_id,product_id) VALUES(?,?)','ii',[$u['id'],$pid]);$s->close();flash('Wishlist updated.');go($_SERVER['HTTP_REFERER']??'wishlist.php'); }
 if($action==='remove_wishlist') { $u=require_login();$s=stmt('DELETE FROM wishlist WHERE user_id=? AND product_id=?','ii',[$u['id'],$pid]);$s->close();flash('Removed from wishlist.');go('wishlist.php'); }
 if ($action === 'checkout') {
    $u = require_login();
    $items = cart_items();

    if (!$items) {
        throw new Exception('Your cart is empty.');
    }

    $method = $_POST['payment_method'] ?? 'Cash on Delivery';
    $allowedMethods = ['Cash on Delivery', 'GCash', 'Credit/Debit Card'];
    if (!in_array($method, $allowedMethods, true)) {
        throw new Exception('Please select a valid payment method.');
    }

    $address = trim($_POST['shipping_address'] ?? '');
    $phone = trim($_POST['contact_number'] ?? '');
    if ($address === '' || $phone === '') {
        throw new Exception('Delivery address and contact number are required.');
    }

    $subtotal = 0.0;
    foreach ($items as $it) {
        if ((int)$it['quantity'] > (int)$it['stock']) {
            throw new Exception('Not enough stock for ' . $it['name'] . '.');
        }
        $subtotal += (float)$it['line_total'];
    }

    $sf = row("SELECT setting_value FROM store_settings WHERE setting_key='shipping_fee'");
    $ft = row("SELECT setting_value FROM store_settings WHERE setting_key='free_shipping_threshold'");
    $shipping = $subtotal >= (float)($ft['setting_value'] ?? 5000)
        ? 0.0
        : (float)($sf['setting_value'] ?? 150);
    $total = $subtotal + $shipping;

    $conn->begin_transaction();
    try {
        $s = stmt(
            "INSERT INTO orders
                (user_id, total, payment_method, status, shipping_address, contact_number, payment_status)
             VALUES (?, ?, ?, 'Pending', ?, ?, 'Pending')",
            'idsss',
            [$u['id'], $total, $method, $address, $phone]
        );
        $orderId = (int)$conn->insert_id;
        $s->close();

        foreach ($items as $it) {
            $s = stmt(
                'INSERT INTO order_items(order_id, product_id, quantity, price) VALUES(?,?,?,?)',
                'iiid',
                [$orderId, $it['id'], $it['quantity'], $it['price']]
            );
            $s->close();

            $s = stmt(
                'UPDATE products SET stock=stock-?, sold=sold+? WHERE id=? AND stock>=?',
                'iiii',
                [$it['quantity'], $it['quantity'], $it['id'], $it['quantity']]
            );
            if ($s->affected_rows !== 1) {
                $s->close();
                throw new Exception('Stock changed while checking out. Please retry.');
            }
            $s->close();
        }

        $s = stmt('DELETE FROM cart_items WHERE cart_token=?', 's', [$_SESSION['cart_token']]);
        $s->close();
        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }

    if (in_array($method, ['GCash', 'Credit/Debit Card'], true)) {
        flash('Order created. Continue to the simulated payment confirmation.');
        go('demo-payment.php?id=' . $orderId);
    }

    flash('Order placed successfully. Payment is pending until delivery. Order #' . $orderId);
    go('order-details.php?id=' . $orderId);
 }

 if ($action === 'confirm_demo_payment') {
    $u = require_login();
    $orderId = (int)($_POST['order_id'] ?? 0);
    if ($orderId < 1) {
        throw new Exception('Invalid order reference.');
    }

    $order = row(
        'SELECT id, payment_method, payment_status, status
         FROM orders WHERE id=? AND user_id=?',
        'ii',
        [$orderId, $u['id']]
    );

    if (!$order) {
        throw new Exception('Order not found.');
    }

    if (!in_array($order['payment_method'], ['GCash', 'Credit/Debit Card'], true)) {
        throw new Exception('This order does not use an online demo payment method.');
    }

    if ($order['status'] === 'Cancelled') {
        throw new Exception('Cancelled orders cannot be paid.');
    }

    if ($order['payment_status'] === 'Paid') {
        flash('This demo payment has already been confirmed.');
        go('order-details.php?id=' . $orderId);
    }

    $reference = 'DEMO-' . strtoupper(bin2hex(random_bytes(6)));
    $s = stmt(
        "UPDATE orders
         SET payment_status='Paid', transaction_reference=?, paid_at=CURRENT_TIMESTAMP
         WHERE id=? AND user_id=? AND payment_status='Pending' AND status<>'Cancelled'",
        'sii',
        [$reference, $orderId, $u['id']]
    );
    $updated = $s->affected_rows;
    $s->close();

    if ($updated !== 1) {
        throw new Exception('Payment could not be confirmed. Please refresh your order details.');
    }

    flash('Demo payment successful. Reference: ' . $reference);
    go('order-details.php?id=' . $orderId);
 }

 if($action==='save_profile') { $u=require_login();$name=trim($_POST['fullname']??'');$email=trim($_POST['email']??'');if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new Exception('Enter a valid name and email.');$s=stmt('UPDATE users SET fullname=?,email=? WHERE id=?','ssi',[$name,$email,$u['id']]);$s->close();flash('Profile saved.');go('profile.php'); }
 
if($action==='change_password') {
    $u=require_login();

    $old=$_POST['current_password']??'';
    $new=$_POST['new_password']??'';
    $confirm=$_POST['confirm_password']??'';

    $db=row('SELECT password FROM users WHERE id=?','i',[$u['id']]);

    if(!$db||!password_verify($old,$db['password']))
        throw new Exception('Current password is incorrect.');

    if(strlen($new)<8)
        throw new Exception('New password must be at least 8 characters.');

    if(!hash_equals($new,$confirm))
        throw new Exception('New password and confirmation do not match.');

    if(password_verify($new,$db['password']))
        throw new Exception('Your new password must be different from your current password.');

    $hash=password_hash($new,PASSWORD_DEFAULT);

    $s=stmt('UPDATE users SET password=? WHERE id=?','si',[$hash,$u['id']]);
    $s->close();

    flash('Password updated successfully.');
    go('change-password.php');
}

 if($action==='review') { $u=require_login();$rating=max(1,min(5,(int)($_POST['rating']??5)));$title=trim($_POST['title']??'');$body=trim($_POST['review_text']??'');$s=stmt("INSERT INTO reviews(user_id,product_id,rating,title,review_text,status) VALUES(?,?,?,?,?,'pending') ON DUPLICATE KEY UPDATE rating=VALUES(rating),title=VALUES(title),review_text=VALUES(review_text),status='pending'",'iiiss',[$u['id'],$pid,$rating,$title,$body]);$s->close();flash('Review submitted for approval.');go('product.php?id='.$pid); }
 throw new Exception('Unknown action.');
} catch(Throwable $e){flash($e->getMessage(),'danger');go($_SERVER['HTTP_REFERER']??'index.php');}
