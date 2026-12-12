<?php
// ============================================================
// Process Order — Multi-table transactional insert
// CCP: CREATE operation across customers, orders, order_items, payments
// CCP: UPDATE operation on products (stock decrement)
// ============================================================
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect('checkout.php');
}

// ---- Collect & Validate Customer Data ----
$full_name      = trim($_POST['full_name'] ?? '');
$email          = trim($_POST['email'] ?? '');
$phone          = trim($_POST['phone'] ?? '');
$address        = trim($_POST['address'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');
$total_amount   = floatval($_POST['total_amount'] ?? 0);
$items          = $_POST['items'] ?? [];

// Validate required fields
if (empty($full_name) || empty($email) || empty($phone) || empty($address) || empty($payment_method)) {
    redirect('checkout.php?error=1');
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect('checkout.php?error=2');
}

// Validate cart has items
if (empty($items) || !is_array($items)) {
    redirect('checkout.php?error=4');
}

// ---- Begin Transaction ----
$conn = getDBConnection();
$conn->begin_transaction();

try {
    // ---- Step 1: INSERT or UPDATE customer ----
    // Check if customer with this email exists
    $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Existing customer — update their info
        $customer_id = $result->fetch_assoc()['customer_id'];
        $stmt->close();

        $stmt = $conn->prepare("UPDATE customers SET full_name = ?, phone = ?, address = ? WHERE customer_id = ?");
        $stmt->bind_param("sssi", $full_name, $phone, $address, $customer_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // New customer — insert
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $phone, $address);
        $stmt->execute();
        $customer_id = $conn->insert_id;
        $stmt->close();
    }

    // ---- Step 2: INSERT into orders ----
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, status) VALUES (?, ?, 'Pending')");
    $stmt->bind_param("id", $customer_id, $total_amount);
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();

    // ---- Step 3: INSERT each item into order_items ----
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");

    foreach ($items as $item) {
        $product_id = intval($item['product_id'] ?? 0);
        $quantity   = intval($item['quantity'] ?? 1);
        $unit_price = floatval($item['price'] ?? 0);

        if ($product_id <= 0 || $quantity <= 0 || $unit_price <= 0) {
            throw new Exception("Invalid item data");
        }

        $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $unit_price);
        $stmt->execute();

        // ---- Step 4: UPDATE product stock ----
        $updateStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ? AND stock >= ?");
        $updateStock->bind_param("iii", $quantity, $product_id, $quantity);
        $updateStock->execute();

        if ($updateStock->affected_rows === 0) {
            throw new Exception("Insufficient stock for product ID: " . $product_id);
        }
        $updateStock->close();
    }
    $stmt->close();

    // ---- Step 5: INSERT into payments ----
    $stmt = $conn->prepare("INSERT INTO payments (order_id, payment_method, amount, payment_status) VALUES (?, ?, ?, 'Completed')");
    $stmt->bind_param("isd", $order_id, $payment_method, $total_amount);
    $stmt->execute();
    $stmt->close();

    // ---- Commit Transaction ----
    $conn->commit();
    $conn->close();

    redirect('checkout.php?success=1');

} catch (Exception $ex) {
    // ---- Rollback on any failure ----
    $conn->rollback();
    $conn->close();

    redirect('checkout.php?error=3');
}
?>