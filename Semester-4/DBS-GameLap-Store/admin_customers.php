<?php
// ============================================================
// Admin — Customers Management (Full CRUD)
// CCP: CREATE (via checkout), READ (with aggregate JOIN), UPDATE, DELETE
// ============================================================
require_once 'config.php';
$pageTitle = 'Admin — Customers';

$conn = getDBConnection();

// ---- Handle UPDATE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'update_customer') {
        $customer_id = intval($_POST['customer_id'] ?? 0);
        $full_name   = trim($_POST['full_name'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $address     = trim($_POST['address'] ?? '');

        if ($customer_id > 0 && !empty($full_name) && !empty($email)) {
            $stmt = $conn->prepare("UPDATE customers SET full_name=?, email=?, phone=?, address=? WHERE customer_id=?");
            $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $customer_id);
            $stmt->execute();
            $stmt->close();
        }
        redirect('admin_customers.php?msg=updated');
    }

    // ---- Handle DELETE ----
    if ($_POST['action'] === 'delete_customer') {
        $customer_id = intval($_POST['customer_id'] ?? 0);
        if ($customer_id > 0) {
            // CASCADE deletes associated orders, order_items, payments
            $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $stmt->close();
        }
        redirect('admin_customers.php?msg=deleted');
    }
}

// ---- Check if editing ----
$editCustomer = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $editResult = $stmt->get_result();
    if ($editResult->num_rows > 0) {
        $editCustomer = $editResult->fetch_assoc();
    }
    $stmt->close();
}

// ---- READ with aggregate JOIN ----
$sql = "SELECT c.customer_id, c.full_name, c.email, c.phone, c.address, c.created_at,
               COUNT(o.order_id) as total_orders,
               COALESCE(SUM(o.total_amount), 0) as total_spent
        FROM customers c
        LEFT JOIN orders o ON c.customer_id = o.customer_id
        GROUP BY c.customer_id
        ORDER BY total_spent DESC";
$customers = $conn->query($sql);

// Stats
$total_customers = $conn->query("SELECT COUNT(*) as c FROM customers")->fetch_assoc()['c'];

include 'includes/header.php';
?>

    <section class="section">
        <div class="container">
            <div class="page-header">
                <h1>👥 Customer Management</h1>
                <p>View customer profiles, order history, and manage accounts</p>
            </div>

            <div class="admin-nav">
                <a href="admin_orders.php">Orders</a>
                <a href="admin_products.php">Products</a>
                <a href="admin_customers.php" class="active">Customers</a>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert <?php echo $_GET['msg'] === 'deleted' ? 'alert-error' : 'alert-success'; ?>">
                    <?php
                    $msgs = ['updated'=>'✅ Customer updated successfully.', 'deleted'=>'🗑️ Customer deleted.'];
                    echo $msgs[$_GET['msg']] ?? '';
                    ?>
                </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_customers; ?></div>
                    <div class="stat-label">Total Customers</div>
                </div>
            </div>

            <!-- Edit Form (shown when editing) -->
            <?php if ($editCustomer): ?>
                <div class="card mb-4">
                    <h3 style="margin-bottom:20px; font-weight:700; color:var(--text-primary);">✏️ Edit Customer</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_customer">
                        <input type="hidden" name="customer_id" value="<?php echo $editCustomer['customer_id']; ?>">

                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="full_name" class="form-control" required
                                       value="<?php echo e($editCustomer['full_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required
                                       value="<?php echo e($editCustomer['email']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control"
                                       value="<?php echo e($editCustomer['phone']); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control" rows="2"><?php echo e($editCustomer['address']); ?></textarea>
                        </div>
                        <div style="display:flex; gap:12px;">
                            <button type="submit" class="btn btn-primary">Update Customer</button>
                            <a href="admin_customers.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Customers Table -->
            <div class="card" style="padding:0; overflow:hidden;">
                <?php if ($customers && $customers->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($c = $customers->fetch_assoc()): ?>
                                <tr>
                                    <td><strong class="text-accent">#<?php echo $c['customer_id']; ?></strong></td>
                                    <td style="font-weight:600;"><?php echo e($c['full_name']); ?></td>
                                    <td class="text-sm"><?php echo e($c['email']); ?></td>
                                    <td class="text-sm"><?php echo e($c['phone']); ?></td>
                                    <td><span class="badge badge-processing"><?php echo $c['total_orders']; ?></span></td>
                                    <td><strong class="text-green">$<?php echo number_format($c['total_spent'], 2); ?></strong></td>
                                    <td class="text-sm text-muted"><?php echo date('M d, Y', strtotime($c['created_at'])); ?></td>
                                    <td>
                                        <div style="display:flex; gap:8px;">
                                            <a href="admin_customers.php?edit=<?php echo $c['customer_id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display:inline;"
                                                  onsubmit="return confirm('Delete customer <?php echo e($c['full_name']); ?> and all their orders?')">
                                                <input type="hidden" name="action" value="delete_customer">
                                                <input type="hidden" name="customer_id" value="<?php echo $c['customer_id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">👥</div>
                        <h3>No customers yet</h3>
                        <p>Customers will appear here after they place their first order.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php
$conn->close();
include 'includes/footer.php';
?>
