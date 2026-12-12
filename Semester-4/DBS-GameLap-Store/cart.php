<?php
require_once 'config.php';
$pageTitle = 'Shopping Cart';
include 'includes/header.php';
?>

    <section class="section">
        <div class="container-sm">
            <h2 class="section-title">Shopping <span>Cart</span></h2>

            <div id="cart-items">
                <!-- Populated by JavaScript -->
            </div>

            <div class="cart-total" id="cart-total-section" style="display:none;">
                <div class="total-label">Order Total</div>
                <div class="total-amount">$<span id="total-price">0</span></div>
            </div>

            <div style="display:flex; gap:12px; margin-top:24px; flex-wrap:wrap;" id="cart-actions" >
                <a href="products.php" class="btn btn-secondary" style="flex:1; min-width:200px;">← Continue Shopping</a>
                <button class="btn btn-primary btn-lg" style="flex:1; min-width:200px;" onclick="goToCheckout()" id="checkout-btn">
                    Proceed to Checkout
                </button>
            </div>
        </div>
    </section>

    <script>
        var cart = JSON.parse(localStorage.getItem('cart')) || [];

        function renderCart() {
            var cartDiv = document.getElementById('cart-items');
            var totalSection = document.getElementById('cart-total-section');
            var totalSpan = document.getElementById('total-price');
            var checkoutBtn = document.getElementById('checkout-btn');
            var cartActions = document.getElementById('cart-actions');

            if (cart.length === 0) {
                cartDiv.innerHTML = '<div class="empty-state">' +
                    '<div class="empty-icon">🛒</div>' +
                    '<h3>Your cart is empty</h3>' +
                    '<p>Browse our collection and add some laptops!</p>' +
                    '<a href="products.php" class="btn btn-primary mt-2">Shop Now</a>' +
                    '</div>';
                totalSection.style.display = 'none';
                cartActions.style.display = 'none';
                return;
            }

            var total = 0;
            var html = '';

            for (var i = 0; i < cart.length; i++) {
                var item = cart[i];
                var qty = item.quantity || 1;
                var lineTotal = item.price * qty;
                total += lineTotal;

                html += '<div class="cart-item">' +
                    '<div class="item-info">' +
                        '<div class="item-name">' + item.name + '</div>' +
                        '<div class="item-meta">$' + Number(item.price).toLocaleString() + ' each</div>' +
                    '</div>' +
                    '<div class="qty-controls">' +
                        '<button onclick="changeQty(' + i + ', -1)">−</button>' +
                        '<span class="qty-value">' + qty + '</span>' +
                        '<button onclick="changeQty(' + i + ', 1)">+</button>' +
                    '</div>' +
                    '<div class="item-price">$' + Number(lineTotal).toLocaleString() + '</div>' +
                    '<div class="item-actions">' +
                        '<button class="btn btn-danger btn-sm" onclick="removeItem(' + i + ')">Remove</button>' +
                    '</div>' +
                '</div>';
            }

            cartDiv.innerHTML = html;
            totalSpan.textContent = Number(total).toLocaleString();
            totalSection.style.display = 'flex';
            cartActions.style.display = 'flex';
        }

        function changeQty(index, delta) {
            cart[index].quantity = (cart[index].quantity || 1) + delta;
            if (cart[index].quantity < 1) {
                cart.splice(index, 1);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartBadge();
            renderCart();
        }

        function removeItem(index) {
            var name = cart[index].name;
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartBadge();
            renderCart();
            showToast(name + ' removed from cart', 'error');
        }

        function goToCheckout() {
            if (cart.length === 0) {
                showToast('Your cart is empty!', 'error');
                return;
            }
            window.location.href = 'checkout.php';
        }

        renderCart();
    </script>

<?php include 'includes/footer.php'; ?>
