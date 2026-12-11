<?php
require_once __DIR__ . '/../includes/app.php';
$customer = require_login();
$orderId = (int)($_GET['id'] ?? 0);
$order = row(
    'SELECT id, total, payment_method, payment_status, status
     FROM orders WHERE id=? AND user_id=?',
    'ii',
    [$orderId, $customer['id']]
);
if (!$order) {
    flash('Order not found.', 'warning');
    go('orders.php');
}
if (!in_array($order['payment_method'], ['GCash', 'Credit/Debit Card'], true)) {
    flash('This order does not require online demo payment.', 'info');
    go('order-details.php?id=' . $orderId);
}
if ($order['payment_status'] === 'Paid') {
    flash('This demo payment has already been confirmed.');
    go('order-details.php?id=' . $orderId);
}
if ($order['status'] === 'Cancelled') {
    flash('This order has been cancelled and cannot be paid.', 'warning');
    go('order-details.php?id=' . $orderId);
}
page_head('Demo Payment Confirmation', 'client', 'account');
?>
<div class="row justify-content-center">
  <div class="col-lg-7 col-xl-6">
    <div class="card-oc p-4 p-lg-5">
      <div class="text-center mb-4">
        <i class="bi bi-shield-check display-4 text-primary"></i>
        <h1 class="h3 mt-3">Demo Payment Confirmation</h1>
        <p class="text-muted mb-0">This is a simulated payment for demonstration only. No real money will be charged.</p>
      </div>
      <div class="d-flex justify-content-between py-2 border-bottom"><span>Order</span><strong>#<?= (int)$order['id'] ?></strong></div>
      <div class="d-flex justify-content-between py-2 border-bottom"><span>Payment method</span><strong><?= h($order['payment_method']) ?></strong></div>
      <div class="d-flex justify-content-between py-3"><span>Total</span><strong class="h4 mb-0"><?= money($order['total']) ?></strong></div>
      <div class="alert alert-info">No card number, CVV, GCash account, or OTP is requested. Press the button below to record a successful simulated payment.</div>
      <form method="post" action="actions.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="confirm_demo_payment">
        <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
        <button type="submit" class="btn btn-primary btn-lg w-100">Confirm Demo Payment</button>
      </form>
      <a href="order-details.php?id=<?= (int)$order['id'] ?>" class="btn btn-link w-100 mt-2">Return to order details</a>
    </div>
  </div>
</div>
<?php page_foot(); ?>
