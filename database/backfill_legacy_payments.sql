-- Run once AFTER the payment columns exist.
-- This only migrates rows whose old orders.status explicitly stored "Paid",
-- plus COD orders already marked Delivered. It does not assume that every
-- shipped/delivered GCash or card order was paid.

UPDATE orders
SET payment_status = 'Paid',
    transaction_reference = COALESCE(transaction_reference, CONCAT('LEGACY-', id)),
    paid_at = COALESCE(paid_at, created_at)
WHERE status = 'Paid';

UPDATE orders
SET payment_status = 'Paid',
    transaction_reference = COALESCE(transaction_reference, CONCAT('LEGACY-COD-', id)),
    paid_at = COALESCE(paid_at, created_at)
WHERE payment_method = 'Cash on Delivery'
  AND status = 'Delivered'
  AND payment_status = 'Pending';
