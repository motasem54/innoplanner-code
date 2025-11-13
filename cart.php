<?php
require_once 'config.php';

$conn = getDBConnection();
$session_id = $_SESSION['cart_session_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update':
                $cart_id = intval($_POST['cart_id']);
                $quantity = intval($_POST['quantity']);

                if ($quantity > 0) {
                    $update_query = "UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?";
                    $stmt = $conn->prepare($update_query);
                    $stmt->bind_param("iis", $quantity, $cart_id, $session_id);
                    $stmt->execute();
                }
                break;

            case 'remove':
                $cart_id = intval($_POST['cart_id']);
                $delete_query = "DELETE FROM cart WHERE id = ? AND session_id = ?";
                $stmt = $conn->prepare($delete_query);
                $stmt->bind_param("is", $cart_id, $session_id);
                $stmt->execute();
                break;

            case 'clear':
                $clear_query = "DELETE FROM cart WHERE session_id = ?";
                $stmt = $conn->prepare($clear_query);
                $stmt->bind_param("s", $session_id);
                $stmt->execute();
                break;
        }
        redirect('cart.php');
    }
}

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.image, p.stock
               FROM cart c
               JOIN products p ON c.product_id = p.id
               WHERE c.session_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("s", $session_id);
$stmt->execute();
$cart_result = $stmt->get_result();

// Calculate totals
$subtotal = 0;
$cart_items = [];
while ($item = $cart_result->fetch_assoc()) {
    $item['total'] = $item['price'] * $item['quantity'];
    $subtotal += $item['total'];
    $cart_items[] = $item;
}

$shipping = $subtotal > 0 ? 50 : 0; // Flat shipping rate
$total = $subtotal + $shipping;

// Get cart count
$cart_count = array_sum(array_column($cart_items, 'quantity'));
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سلة التسوق - <?php echo SITE_NAME; ?></title>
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
                    <a href="cart.php" class="active">السلة (<?php echo $cart_count; ?>)</a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php">لوحة التحكم</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">سلة التسوق</h1>

            <?php if (count($cart_items) > 0): ?>
                <div class="cart-layout">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <img src="images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         onerror="this.src='images/no-image.jpg'">
                                </div>

                                <div class="cart-item-details">
                                    <h3>
                                        <a href="product.php?id=<?php echo $item['product_id']; ?>">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </a>
                                    </h3>
                                    <p class="cart-item-price"><?php echo formatPrice($item['price']); ?></p>

                                    <?php if ($item['quantity'] > $item['stock']): ?>
                                        <p class="stock-error">
                                            المتوفر فقط: <?php echo $item['stock']; ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="cart-item-quantity">
                                    <form method="POST" action="cart.php" class="quantity-form">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>"
                                               min="1" max="<?php echo $item['stock']; ?>" class="quantity-input-cart">
                                        <button type="submit" class="btn btn-small">تحديث</button>
                                    </form>
                                </div>

                                <div class="cart-item-total">
                                    <p class="item-total"><?php echo formatPrice($item['total']); ?></p>
                                </div>

                                <div class="cart-item-remove">
                                    <form method="POST" action="cart.php">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn-remove" title="حذف">×</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="cart-actions">
                            <form method="POST" action="cart.php" style="display: inline;">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('هل أنت متأكد من إفراغ السلة؟')">
                                    إفراغ السلة
                                </button>
                            </form>
                            <a href="index.php" class="btn btn-outline">متابعة التسوق</a>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="cart-summary">
                        <h2>ملخص الطلب</h2>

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

                        <a href="checkout.php" class="btn btn-primary btn-large">
                            إتمام الطلب
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <p>سلة التسوق فارغة</p>
                    <a href="index.php" class="btn btn-primary">تصفح المنتجات</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
