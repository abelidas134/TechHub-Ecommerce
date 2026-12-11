<?php require_once __DIR__.'/../includes/app.php';$admin=require_admin();if($_SERVER['REQUEST_METHOD']!=='POST')go('dashboard.php');$a=$_POST['action']??'';try{
 if($a==='save_product'){ $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$cat=(int)($_POST['category_id']??0);$price=(float)($_POST['price']??0);$stock=max(0,(int)($_POST['stock']??0));$image=trim($_POST['image']??'');$desc=trim($_POST['description']??'');$specs=trim($_POST['specs']??'');$old=($_POST['old_price']??'')!==''?(float)$_POST['old_price']:null;if($name===''||$cat<1||$price<=0)throw new Exception('Product name, category and valid price are required.');if($id){$s=stmt('UPDATE products SET name=?,category_id=?,price=?,old_price=?,stock=?,image=?,description=?,specs=?,visible=? WHERE id=?','siddisssii',[$name,$cat,$price,$old,$stock,$image,$desc,$specs,isset($_POST['visible'])?1:0,$id]);}else{$s=stmt('INSERT INTO products(name,category_id,price,old_price,stock,image,description,specs,visible) VALUES(?,?,?,?,?,?,?,?,?)','siddisssi',[$name,$cat,$price,$old,$stock,$image,$desc,$specs,isset($_POST['visible'])?1:0]);}$s->close();flash('Product saved.');go('catalog.php');}
 if($a==='delete_product'){ $s=stmt('DELETE FROM products WHERE id=?','i',[(int)$_POST['id']]);$s->close();flash('Product deleted.');go('catalog.php');}
 if($a==='update_order'){ $status=$_POST['status']??'Pending';if(!in_array($status,['Pending','Processing','Shipped','Delivered','Cancelled','Paid','Failed','Refunded'],true))throw new Exception('Invalid status.');$s=stmt('UPDATE orders SET status=? WHERE id=?','si',[$status,(int)$_POST['id']]);$s->close();flash('Order status updated.');go('orders.php');}
 if($a==='update_user'){ $role=$_POST['role']??'customer';if(!in_array($role,['admin','customer'],true))$role='customer';$s=stmt('UPDATE users SET fullname=?,email=?,role=? WHERE id=?','sssi',[trim($_POST['fullname']),trim($_POST['email']),$role,(int)$_POST['id']]);$s->close();flash('User updated.');go('users.php');}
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
