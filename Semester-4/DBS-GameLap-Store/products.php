<?php
require_once 'config.php';
$pageTitle = 'Products';

$conn = getDBConnection();

// READ operation with JOIN: products + brands + categories
$sql = "SELECT p.product_id, p.product_name, p.processor, p.ram, p.storage, p.gpu,
               p.display_size, p.price, p.stock, p.image_url, p.description,
               b.brand_name,
               c.category_name
        FROM products p
        JOIN brands b ON p.brand_id = b.brand_id
        JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.price DESC";
$result = $conn->query($sql);

include 'includes/header.php';
?>

    <section class="section">
        <h2 class="section-title">All Gaming <span>Laptops</span></h2>

        <div class="product-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()):
                    // Determine stock status
                    $stockClass = 'stock-badge';
                    $stockText = 'In Stock';
                    if ($row['stock'] <= 0) {
                        $stockClass .= ' out-of-stock';
                        $stockText = 'Out of Stock';
                    } elseif ($row['stock'] <= 5) {
                        $stockClass .= ' low-stock';
                        $stockText = 'Only ' . $row['stock'] . ' left';
                    }
                ?>
                    <div class="product-card">
                        <img src="<?php echo e($row['image_url']); ?>"
                             alt="<?php echo e($row['product_name']); ?>"
                             class="card-image">
                        <div class="card-body">
                            <div class="card-brand"><?php echo e($row['brand_name']); ?> · <?php echo e($row['category_name']); ?></div>
                            <div class="card-title"><?php echo e($row['product_name']); ?></div>
                            <div class="card-specs">
                                <?php echo e($row['processor']); ?> | <?php echo e($row['ram']); ?> | <?php echo e($row['gpu']); ?><br>
                                <?php echo e($row['storage']); ?> | <?php echo e($row['display_size']); ?>
                            </div>
                            <p class="text-sm text-muted mb-2"><?php echo e($row['description']); ?></p>
                            <div class="d-flex justify-between align-center mb-1">
                                <div class="price-tag"><span class="currency">$</span><?php echo number_format($row['price'], 0); ?></div>
                                <span class="<?php echo $stockClass; ?>"><?php echo $stockText; ?></span>
                            </div>
                            <button class="btn btn-primary btn-block mt-1"
                                    <?php echo $row['stock'] <= 0 ? 'disabled style="opacity:0.5;cursor:not-allowed"' : ''; ?>
                                    onclick="addToCart(<?php echo $row['product_id']; ?>, '<?php echo e($row['product_name']); ?>', <?php echo $row['price']; ?>, '<?php echo e($row['image_url']); ?>')">
                                <?php echo $row['stock'] <= 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <h3>No products found</h3>
                    <p>Please run schema.sql to set up the database with sample products.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        function addToCart(id, name, price, image) {
            var cart = JSON.parse(localStorage.getItem('cart')) || [];

            var existing = null;
            for (var i = 0; i < cart.length; i++) {
                if (cart[i].product_id === id) {
                    existing = cart[i];
                    break;
                }
            }

            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({
                    product_id: id,
                    name: name,
                    price: price,
                    image: image,
                    quantity: 1
                });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartBadge();
            showToast(name + ' added to cart!', 'success');
        }
    </script>

<?php
$conn->close();
include 'includes/footer.php';
?>
