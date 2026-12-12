<?php
require_once 'config.php';
$pageTitle = 'My Orders';

$conn = getDBConnection();
$orders = [];
$searchEmail = '';

// If email submitted, look up orders
if (isset($_GET['email']) && !empty(trim($_GET['email']))) {
    $searchEmail = trim($_GET['email']);

    // READ with multi-table JOIN: orders + customers + order_items + products
    $sql = "SELECT o.order_id, o.order_date, o.status, o.total_amount,
                   c.full_name, c.email,
                   oi.quantity, oi.unit_price,
                   p.product_name,
                   b.brand_name,
                   pay.payment_method, pay.payment_status
            FROM orders o
            JOIN customers c ON o.customer_id = c.customer_id
            JOIN order_items oi ON o.order_id = oi.order_id
            JOIN products p ON oi.product_id = p.product_id
            JOIN brands b ON p.brand_id = b.brand_id
            LEFT JOIN payments pay ON o.order_id = pay.order_id
            WHERE c.email = ?
            ORDER BY o.order_date DESC, oi.item_id ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $searchEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    // Group results by order_id
    while ($row = $result->fetch_assoc()) {
        $oid = $row['order_id'];
        if (!isset($orders[$oid])) {
            $orders[$oid] = [
                'order_id'       => $row['order_id'],
                'order_date'     => $row['order_date'],
                'status'         => $row['status'],
                'total_amount'   => $row['total_amount'],
                'full_name'      => $row['full_name'],
                'payment_method' => $row['payment_method'],
                'payment_status' => $row['payment_status'],
                'items'          => []
            ];
        }
        $orders[$oid]['items'][] = [
            'product_name' => $row['product_name'],
            'brand_name'   => $row['brand_name'],
            'quantity'     => $row['quantity'],
            'unit_price'   => $row['unit_price']
        ];
    }
    $stmt->close();
}

include 'includes/header.php';
?>

    <section class="section">
        <div class="container-sm">
            <h2 class="section-title">My <span>Orders</span></h2>

            <!-- Email Lookup Form -->
            <div class="card mb-4">
                <form method="GET" action="orders.php" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
                    <div class="form-group" style="flex:1; min-width:250px; margin-bottom:0;">
                        <label for="email">Enter your email to view orders</label>
                        <input type="email" name="email" id="email" class="form-control"
                               placeholder="you@example.com"
                               value="<?php echo e($searchEmail); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="height:46px;">Search Orders</button>
                </form>
            </div>

            <?php if (!empty($searchEmail)): ?>
                <?php if (count($orders) > 0): ?>
                    <div class="alert alert-info">
                        Found <?php echo count($orders); ?> order(s) for <?php echo e($searchEmail); ?>
                    </div>

                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <span class="order-id">Order #<?php echo $order['order_id']; ?></span>
                                    <span class="badge badge-<?php echo strtolower($order['status']); ?>" style="margin-left:8px;">
                                        <?php echo e($order['status']); ?>
                                    </span>
                                </div>
                                <div class="order-date">
                                    <?php echo date('M d, Y h:i A', strtotime($order['order_date'])); ?>
                                </div>
                            </div>

                            <div class="order-items-list">
                                <?php foreach ($order['items'] as $item): ?>
                                    <div class="order-item-row">
                                        <span>
                                            <?php echo e($item['brand_name']); ?> — <?php echo e($item['product_name']); ?>
                                            × <?php echo $item['quantity']; ?>
                                        </span>
                                        <span class="text-green">
                                            $<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="order-total-row">
                                <span>Total</span>
                                <span class="amount">$<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>

                            <div class="mt-2 text-sm text-muted">
                                Payment: <?php echo e($order['payment_method'] ?? 'N/A'); ?>
                                (<?php echo e($order['payment_status'] ?? 'N/A'); ?>)
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <h3>No orders found</h3>
                        <p>No orders found for <?php echo e($searchEmail); ?>. Try a different email or place an order first!</p>
                        <a href="products.php" class="btn btn-primary mt-2">Shop Now</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Look up your orders</h3>
                    <p>Enter the email you used during checkout to view your order history.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php
$conn->close();
include 'includes/footer.php';
?>
