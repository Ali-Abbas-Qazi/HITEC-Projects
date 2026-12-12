<?php
require_once 'config.php';
$pageTitle = 'Home';

$conn = getDBConnection();

// Fetch 3 featured products with brand names (JOIN demo)
$sql = "SELECT p.product_id, p.product_name, p.price, p.image_url, p.gpu, p.description,
               b.brand_name
        FROM products p
        JOIN brands b ON p.brand_id = b.brand_id
        ORDER BY p.price DESC
        LIMIT 3";
$featured = $conn->query($sql);

include 'includes/header.php';
?>

    <section class="hero">
        <div class="hero-content">
            <h1>Next-Level Gaming Starts Here</h1>
            <p>Discover premium gaming laptops from the world's top brands. Unmatched performance, delivered to your door.</p>
            <a href="products.php" class="btn btn-primary btn-lg">Browse All Laptops</a>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Featured <span>Laptops</span></h2>
        <div class="product-grid">
            <?php if ($featured && $featured->num_rows > 0): ?>
                <?php while ($row = $featured->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?php echo e($row['image_url']); ?>" alt="<?php echo e($row['product_name']); ?>" class="card-image">
                        <div class="card-body">
                            <div class="card-brand"><?php echo e($row['brand_name']); ?></div>
                            <div class="card-title"><?php echo e($row['product_name']); ?></div>
                            <div class="card-specs"><?php echo e($row['gpu']); ?> — <?php echo e($row['description']); ?></div>
                            <div class="card-footer">
                                <div class="price-tag"><span class="currency">$</span><?php echo number_format($row['price'], 0); ?></div>
                                <button class="btn btn-primary"
                                        onclick="addToCart(<?php echo $row['product_id']; ?>, '<?php echo e($row['product_name']); ?>', <?php echo $row['price']; ?>, '<?php echo e($row['image_url']); ?>')">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📦</div>
                    <h3>No products yet</h3>
                    <p>Products will appear here once the database is set up.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        function addToCart(id, name, price, image) {
            var cart = JSON.parse(localStorage.getItem('cart')) || [];

            // Check if product already in cart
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
