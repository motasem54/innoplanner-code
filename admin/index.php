<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$conn = getDBConnection();

// Get statistics
$stats_query = "SELECT
    (SELECT COUNT(*) FROM products) as total_products,
    (SELECT COUNT(*) FROM categories) as total_categories,
    (SELECT COUNT(*) FROM orders) as total_orders,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') as pending_orders,
    (SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'completed') as total_revenue";
$stats = $conn->query($stats_query)->fetch_assoc();

// Get recent orders
$orders_query = "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10";
$recent_orders = $conn->query($orders_query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php" class="active">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="categories.php">التصنيفات</a>
                <a href="orders.php">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php">تسجيل الخروج</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>مرحباً، <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>المنتجات</h3>
                    <p class="stat-number"><?php echo $stats['total_products']; ?></p>
                </div>

                <div class="stat-card">
                    <h3>التصنيفات</h3>
                    <p class="stat-number"><?php echo $stats['total_categories']; ?></p>
                </div>

                <div class="stat-card">
                    <h3>إجمالي الطلبات</h3>
                    <p class="stat-number"><?php echo $stats['total_orders']; ?></p>
                </div>

                <div class="stat-card highlight">
                    <h3>الطلبات المعلقة</h3>
                    <p class="stat-number"><?php echo $stats['pending_orders']; ?></p>
                </div>

                <div class="stat-card success">
                    <h3>إجمالي الإيرادات</h3>
                    <p class="stat-number"><?php echo formatPrice($stats['total_revenue']); ?></p>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="admin-section">
                <div class="section-header">
                    <h2>الطلبات الأخيرة</h2>
                    <a href="orders.php" class="btn btn-primary">عرض الكل</a>
                </div>

                <?php if ($recent_orders->num_rows > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>العميل</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php
                                            $status_labels = [
                                                'pending' => 'معلق',
                                                'processing' => 'قيد المعالجة',
                                                'completed' => 'مكتمل',
                                                'cancelled' => 'ملغى'
                                            ];
                                            echo $status_labels[$order['status']] ?? $order['status'];
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-small">
                                            عرض
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>لا توجد طلبات بعد</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
