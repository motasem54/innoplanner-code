<?php
require_once 'config.php';

$conn = getDBConnection();
$session_id = $_SESSION['cart_session_id'];

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.stock
               FROM cart c
               JOIN products p ON c.product_id = p.id
               WHERE c.session_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("s", $session_id);
$stmt->execute();
$cart_result = $stmt->get_result();

$cart_items = [];
$subtotal = 0;
while ($item = $cart_result->fetch_assoc()) {
    $item['total'] = $item['price'] * $item['quantity'];
    $subtotal += $item['total'];
    $cart_items[] = $item;
}

if (count($cart_items) == 0) {
    redirect('cart.php');
}

$shipping = 50;
$total = $subtotal + $shipping;

$errors = [];
$success = false;

// Process order
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');

    // Validation
    if (empty($name)) $errors[] = "الاسم مطلوب";
    if (empty($email)) $errors[] = "البريد الإلكتروني مطلوب";
    if (empty($phone)) $errors[] = "رقم الهاتف مطلوب";
    if (empty($address)) $errors[] = "العنوان مطلوب";

    if (empty($errors)) {
        $conn->begin_transaction();

        try {
            // Create order
            $order_query = "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount)
                           VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($order_query);
            $stmt->bind_param("ssssd", $name, $email, $phone, $address, $total);
            $stmt->execute();
            $order_id = $conn->insert_id;

            // Add order items
            foreach ($cart_items as $item) {
                $item_query = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
                              VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($item_query);
                $stmt->bind_param("iisid", $order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price']);
                $stmt->execute();

                // Update stock
                $stock_query = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $conn->prepare($stock_query);
                $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $stmt->execute();
            }

            // Clear cart
            $clear_query = "DELETE FROM cart WHERE session_id = ?";
            $stmt = $conn->prepare($clear_query);
            $stmt->bind_param("s", $session_id);
            $stmt->execute();

            $conn->commit();
            $success = true;
            $_SESSION['order_id'] = $order_id;
            redirect('order-success.php');
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "حدث خطأ أثناء معالجة الطلب. الرجاء المحاولة مرة أخرى.";
        }
    }
}

$cart_count = array_sum(array_column($cart_items, 'quantity'));
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الطلب - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo"><a href="index.php"><?php echo SITE_NAME; ?></a></h1>
                <nav class="nav">
                    <a href="index.php">الرئيسية</a>
                    <a href="cart.php">السلة (<?php echo $cart_count; ?>)</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">إتمام الطلب</h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="checkout-layout">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <h2>معلومات الشحن</h2>
                    <form method="POST" action="checkout.php">
                        <div class="form-group">
                            <label for="name">الاسم الكامل *</label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">البريد الإلكتروني *</label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="phone">رقم الهاتف *</label>
                            <input type="tel" id="phone" name="phone" required
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="address">العنوان الكامل *</label>
                            <textarea id="address" name="address" rows="4" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">
                            تأكيد الطلب
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="checkout-summary">
                    <h2>ملخص الطلب</h2>

                    <div class="checkout-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="checkout-item">
                                <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                                <span><?php echo formatPrice($item['total']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-row">
                        <span>المجموع الفرعي:</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>الشحن:</span>
                        <span><?php echo formatPrice($shipping); ?></span>
                    </div>

                    <div class="summary-row total">
                        <span>المجموع الكلي:</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
</body>
</html>
