<?php
// ============================================================
// Admin — Orders Dashboard
// CCP: READ (with multi-table JOIN), UPDATE (order status), DELETE
// ============================================================
require_once 'config.php';
$pageTitle = 'Admin — Orders';

$conn = getDBConnection();

// Handle status update (UPDATE operation)
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = intval($_POST['order_id']);
    $new_status = trim($_POST['status']);
    $allowed = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if (in_array($new_status, $allowed) && $order_id > 0) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        $stmt->close();
    }
    redirect('admin_orders.php?msg=updated');
}

// Handle order deletion (DELETE operation)
if (isset($_POST['action']) && $_POST['action'] === 'delete_order') {
    $order_id = intval($_POST['order_id']);
    if ($order_id > 0) {
        // CASCADE handles order_items and payments deletion
        $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
    }
    redirect('admin_orders.php?msg=deleted');
}

// Stats with aggregate queries
$total_orders  = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$total_revenue = $conn->query("SELECT COALESCE(SUM(total_amount),0) as r FROM orders")->fetch_assoc()['r'];
$today_orders  = $conn->query("SELECT COUNT(*) as c FROM orders WHERE DATE(order_date) = CURDATE()")->fetch_assoc()['c'];
$pending_count = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status = 'Pending'")->fetch_assoc()['c'];

// READ with JOIN: orders + customers + payments
$sql = "SELECT o.order_id, o.order_date, o.status, o.total_amount,
               c.full_name, c.email, c.phone,
               pay.payment_method, pay.payment_status,
               GROUP_CONCAT(CONCAT(p.product_name, ' x', oi.quantity) SEPARATOR ', ') as items_summary
        FROM orders o
        JOIN customers c ON o.customer_id = c.customer_id
        LEFT JOIN payments pay ON o.order_id = pay.order_id
        LEFT JOIN order_items oi ON o.order_id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.product_id
        GROUP BY o.order_id
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);

include 'includes/header.php';
?>

    <section class="section">
        <div class="container">
            <div class="page-header">
                <h1>📊 Orders Dashboard</h1>
                <p>Manage customer orders — view, update status, or delete</p>
            </div>

            <!-- Admin Navigation -->
            <div class="admin-nav">
                <a href="admin_orders.php" class="active">Orders</a>
                <a href="admin_products.php">Products</a>
                <a href="admin_customers.php">Customers</a>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert <?php echo $_GET['msg'] === 'deleted' ? 'alert-error' : 'alert-success'; ?>">
                    <?php echo $_GET['msg'] === 'deleted' ? '🗑️ Order deleted successfully.' : '✅ Order updated successfully.'; ?>
                </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number revenue">$<?php echo number_format($total_revenue, 2); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $today_orders; ?></div>
                    <div class="stat-label">Today's Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" style="color: var(--yellow);"><?php echo $pending_count; ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="card" style="padding:0; overflow:hidden;">
                <?php if ($result && $result->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong class="text-accent">#<?php echo $row['order_id']; ?></strong></td>
                                    <td>
                                        <div style="font-weight:600;"><?php echo e($row['full_name']); ?></div>
                                        <div class="text-sm text-muted"><?php echo e($row['email']); ?></div>
                                    </td>
                                    <td class="text-sm"><?php echo e($row['items_summary'] ?? 'N/A'); ?></td>
                                    <td><strong class="text-green">$<?php echo number_format($row['total_amount'], 2); ?></strong></td>
                                    <td>
                                        <span class="badge badge-processing"><?php echo e($row['payment_method'] ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <!-- Status Update Form (UPDATE operation) -->
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                            <select name="status" class="form-control" style="width:auto; padding:6px 30px 6px 10px; font-size:12px;"
                                                    onchange="this.form.submit()">
                                                <?php
                                                $statuses = ['Pending','Processing','Shipped','Delivered','Cancelled'];
                                                foreach ($statuses as $s):
                                                ?>
                                                    <option value="<?php echo $s; ?>" <?php echo $row['status'] === $s ? 'selected' : ''; ?>>
                                                        <?php echo $s; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-sm text-muted">
                                        <?php echo date('M d, Y', strtotime($row['order_date'])); ?><br>
                                        <?php echo date('h:i A', strtotime($row['order_date'])); ?>
                                    </td>
                                    <td>
                                        <!-- DELETE operation -->
                                        <form method="POST" style="display:inline;"
                                              onsubmit="return confirm('Delete order #<?php echo $row['order_id']; ?>? This cannot be undone.')">
                                            <input type="hidden" name="action" value="delete_order">
                                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <h3>No orders yet</h3>
                        <p>Orders will appear here when customers place them.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php
$conn->close();
include 'includes/footer.php';
?>
