<?php
// ============================================================
// Admin — Products Management (Full CRUD)
// CCP: CREATE, READ (with JOIN), UPDATE, DELETE on products
// ============================================================
require_once 'config.php';
$pageTitle = 'Admin — Products';

$conn = getDBConnection();

// ---- Handle CREATE / UPDATE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'save_product') {
        $product_id   = intval($_POST['product_id'] ?? 0);
        $product_name = trim($_POST['product_name'] ?? '');
        $brand_id     = intval($_POST['brand_id'] ?? 0);
        $category_id  = intval($_POST['category_id'] ?? 0);
        $processor    = trim($_POST['processor'] ?? '');
        $ram          = trim($_POST['ram'] ?? '');
        $storage      = trim($_POST['storage'] ?? '');
        $gpu          = trim($_POST['gpu'] ?? '');
        $display_size = trim($_POST['display_size'] ?? '');
        $price        = floatval($_POST['price'] ?? 0);
        $stock        = intval($_POST['stock'] ?? 0);
        $image_url    = trim($_POST['image_url'] ?? '');
        $description  = trim($_POST['description'] ?? '');

        if (!empty($product_name) && $brand_id > 0 && $category_id > 0 && $price > 0) {
            if ($product_id > 0) {
                // UPDATE existing product
                $stmt = $conn->prepare("UPDATE products SET product_name=?, brand_id=?, category_id=?, processor=?, ram=?, storage=?, gpu=?, display_size=?, price=?, stock=?, image_url=?, description=? WHERE product_id=?");
                $stmt->bind_param("siisssssdissi", $product_name, $brand_id, $category_id, $processor, $ram, $storage, $gpu, $display_size, $price, $stock, $image_url, $description, $product_id);
                $stmt->execute();
                $stmt->close();
                redirect('admin_products.php?msg=updated');
            } else {
                // CREATE new product
                $stmt = $conn->prepare("INSERT INTO products (product_name, brand_id, category_id, processor, ram, storage, gpu, display_size, price, stock, image_url, description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param("siisssssdiss", $product_name, $brand_id, $category_id, $processor, $ram, $storage, $gpu, $display_size, $price, $stock, $image_url, $description);
                $stmt->execute();
                $stmt->close();
                redirect('admin_products.php?msg=created');
            }
        }
    }

    // DELETE product
    if ($_POST['action'] === 'delete_product') {
        $product_id = intval($_POST['product_id'] ?? 0);
        if ($product_id > 0) {
            $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $stmt->close();
        }
        redirect('admin_products.php?msg=deleted');
    }
}

// ---- Fetch brands & categories for dropdowns ----
$brands     = $conn->query("SELECT brand_id, brand_name FROM brands ORDER BY brand_name");
$categories = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name");

// Store for reuse
$brandsList = [];
while ($b = $brands->fetch_assoc()) $brandsList[] = $b;
$catsList = [];
while ($c = $categories->fetch_assoc()) $catsList[] = $c;

// ---- Check if editing ----
$editProduct = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $editResult = $stmt->get_result();
    if ($editResult->num_rows > 0) {
        $editProduct = $editResult->fetch_assoc();
    }
    $stmt->close();
}

// ---- READ with JOIN ----
$sql = "SELECT p.*, b.brand_name, c.category_name
        FROM products p
        JOIN brands b ON p.brand_id = b.brand_id
        JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.product_id DESC";
$products = $conn->query($sql);

include 'includes/header.php';
?>

    <section class="section">
        <div class="container">
            <div class="page-header">
                <h1>📦 Products Management</h1>
                <p>Add, edit, or remove products from the catalog</p>
            </div>

            <div class="admin-nav">
                <a href="admin_orders.php">Orders</a>
                <a href="admin_products.php" class="active">Products</a>
                <a href="admin_customers.php">Customers</a>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert <?php echo $_GET['msg'] === 'deleted' ? 'alert-error' : 'alert-success'; ?>">
                    <?php
                    $msgs = ['created'=>'✅ Product added successfully.', 'updated'=>'✅ Product updated.', 'deleted'=>'🗑️ Product deleted.'];
                    echo $msgs[$_GET['msg']] ?? '';
                    ?>
                </div>
            <?php endif; ?>

            <!-- Add/Edit Product Form -->
            <div class="card mb-4">
                <h3 style="margin-bottom:20px; font-weight:700; color:var(--text-primary);">
                    <?php echo $editProduct ? '✏️ Edit Product' : '➕ Add New Product'; ?>
                </h3>
                <form method="POST">
                    <input type="hidden" name="action" value="save_product">
                    <input type="hidden" name="product_id" value="<?php echo $editProduct ? $editProduct['product_id'] : 0; ?>">

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="product_name" class="form-control" required
                                   value="<?php echo $editProduct ? e($editProduct['product_name']) : ''; ?>"
                                   placeholder="e.g. Alienware M18 R2">
                        </div>
                        <div class="form-group">
                            <label>Price ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" required
                                   value="<?php echo $editProduct ? $editProduct['price'] : ''; ?>"
                                   placeholder="e.g. 2999.00">
                        </div>
                        <div class="form-group">
                            <label>Brand</label>
                            <select name="brand_id" class="form-control" required>
                                <option value="">Select Brand</option>
                                <?php foreach ($brandsList as $b): ?>
                                    <option value="<?php echo $b['brand_id']; ?>"
                                        <?php echo ($editProduct && $editProduct['brand_id'] == $b['brand_id']) ? 'selected' : ''; ?>>
                                        <?php echo e($b['brand_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($catsList as $c): ?>
                                    <option value="<?php echo $c['category_id']; ?>"
                                        <?php echo ($editProduct && $editProduct['category_id'] == $c['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo e($c['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Processor</label>
                            <input type="text" name="processor" class="form-control"
                                   value="<?php echo $editProduct ? e($editProduct['processor']) : ''; ?>"
                                   placeholder="e.g. Intel i9-14900HX">
                        </div>
                        <div class="form-group">
                            <label>RAM</label>
                            <input type="text" name="ram" class="form-control"
                                   value="<?php echo $editProduct ? e($editProduct['ram']) : ''; ?>"
                                   placeholder="e.g. 32GB DDR5">
                        </div>
                        <div class="form-group">
                            <label>Storage</label>
                            <input type="text" name="storage" class="form-control"
                                   value="<?php echo $editProduct ? e($editProduct['storage']) : ''; ?>"
                                   placeholder="e.g. 2TB NVMe SSD">
                        </div>
                        <div class="form-group">
                            <label>GPU</label>
                            <input type="text" name="gpu" class="form-control"
                                   value="<?php echo $editProduct ? e($editProduct['gpu']) : ''; ?>"
                                   placeholder="e.g. NVIDIA RTX 4090">
                        </div>
                        <div class="form-group">
                            <label>Display Size</label>
                            <input type="text" name="display_size" class="form-control"
                                   value="<?php echo $editProduct ? e($editProduct['display_size']) : ''; ?>"
                                   placeholder="e.g. 18-inch 240Hz">
                        </div>
                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number" name="stock" class="form-control"
                                   value="<?php echo $editProduct ? $editProduct['stock'] : '10'; ?>"
                                   placeholder="e.g. 10">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="url" name="image_url" class="form-control"
                               value="<?php echo $editProduct ? e($editProduct['image_url']) : ''; ?>"
                               placeholder="https://example.com/image.jpg">
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Short product description"><?php echo $editProduct ? e($editProduct['description']) : ''; ?></textarea>
                    </div>

                    <div style="display:flex; gap:12px;">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editProduct ? 'Update Product' : 'Add Product'; ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="admin_products.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Products Table -->
            <div class="card" style="padding:0; overflow:hidden;">
                <?php if ($products && $products->num_rows > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Brand</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($p = $products->fetch_assoc()): ?>
                                <tr>
                                    <td><strong class="text-accent">#<?php echo $p['product_id']; ?></strong></td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            <img src="<?php echo e($p['image_url']); ?>" alt=""
                                                 style="width:48px; height:48px; border-radius:8px; object-fit:cover;">
                                            <div>
                                                <div style="font-weight:600;"><?php echo e($p['product_name']); ?></div>
                                                <div class="text-sm text-muted"><?php echo e($p['processor']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo e($p['brand_name']); ?></td>
                                    <td><span class="badge badge-processing"><?php echo e($p['category_name']); ?></span></td>
                                    <td><strong class="text-green">$<?php echo number_format($p['price'], 2); ?></strong></td>
                                    <td>
                                        <?php
                                        $sClass = $p['stock'] > 5 ? 'stock-badge' : ($p['stock'] > 0 ? 'stock-badge low-stock' : 'stock-badge out-of-stock');
                                        ?>
                                        <span class="<?php echo $sClass; ?>"><?php echo $p['stock']; ?></span>
                                    </td>
                                    <td>
                                        <div style="display:flex; gap:8px;">
                                            <a href="admin_products.php?edit=<?php echo $p['product_id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                            <form method="POST" style="display:inline;"
                                                  onsubmit="return confirm('Delete <?php echo e($p['product_name']); ?>?')">
                                                <input type="hidden" name="action" value="delete_product">
                                                <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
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
                        <div class="empty-icon">📦</div>
                        <h3>No products yet</h3>
                        <p>Add your first product using the form above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

<?php
$conn->close();
include 'includes/footer.php';
?>
