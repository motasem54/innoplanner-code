<?php
require_once 'config.php';

if (!isset($_SESSION['order_id'])) {
    redirect('index.php');
}

$order_id = $_SESSION['order_id'];
unset($_SESSION['order_id']);

$conn = getDBConnection();

// Get order details
$query = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم الطلب بنجاح - <?php echo SITE_NAME; ?></title>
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
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="success-page">
                <div class="success-icon">✓</div>
                <h1>تم استلام طلبك بنجاح!</h1>
                <p class="order-number">رقم الطلب: #<?php echo $order_id; ?></p>
                <p>شكراً لك على طلبك. سنتواصل معك قريباً لتأكيد التفاصيل.</p>

                <div class="order-details">
                    <h2>تفاصيل الطلب</h2>
                    <p><strong>الاسم:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                    <p><strong>الهاتف:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                    <p><strong>العنوان:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
                    <p><strong>المبلغ الإجمالي:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
                </div>

                <a href="index.php" class="btn btn-primary">العودة إلى المتجر</a>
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
