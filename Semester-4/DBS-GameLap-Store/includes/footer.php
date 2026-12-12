    <footer class="site-footer">
        <p><strong>GameLap Store</strong> — Premium Gaming Laptops</p>
        <p>📧 contact@gamelap.com &nbsp;|&nbsp; 📞 0300-1234567, 0311-7654321</p>
        <p>📍 Rumi Block, HITEC University Taxila</p>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="cart.php">Cart</a>
            <a href="orders.php">My Orders</a>
            <a href="admin_orders.php">Admin Panel</a>
        </div>
    </footer>

    <!-- Global Cart Count Script -->
    <script>
        // Update cart badge count from localStorage
        function updateCartBadge() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const totalItems = cart.reduce(function(sum, item) { return sum + (item.quantity || 1); }, 0);
            var badges = document.querySelectorAll('#cart-badge, .cart-badge');
            badges.forEach(function(badge) {
                badge.textContent = totalItems;
                badge.style.display = totalItems > 0 ? 'flex' : 'none';
            });
        }
        updateCartBadge();
    </script>

    <!-- Toast notification container -->
    <div id="toast" class="toast"></div>
    <script>
        function showToast(message, type) {
            type = type || 'success';
            var toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast show toast-' + type;
            setTimeout(function() {
                toast.className = 'toast';
            }, 3000);
        }
    </script>
</body>
</html>
