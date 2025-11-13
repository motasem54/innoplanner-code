<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$conn = getDBConnection();

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);

    $query = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    redirect('orders.php');
}

// Get all orders
$orders_query = "SELECT * FROM orders ORDER BY created_at DESC";
$orders = $conn->query($orders_query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلبات - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="categories.php">التصنيفات</a>
                <a href="orders.php" class="active">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php">تسجيل الخروج</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>إدارة الطلبات</h1>
            </div>

            <div class="admin-section">
                <?php if ($orders->num_rows > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>العميل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الهاتف</th>
                                <th>المبلغ</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td>
                                        <form method="POST" action="orders.php" style="display: inline;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="status" onchange="this.form.submit()" class="status-select">
                                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>معلق</option>
                                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>قيد المعالجة</option>
                                                <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>مكتمل</option>
                                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>ملغى</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <button onclick="viewOrder(<?php echo $order['id']; ?>)" class="btn btn-small">
                                            عرض التفاصيل
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>لا توجد طلبات بعد</p>
                <?php endif; ?>
            </div>

            <!-- Order Details Modal -->
            <div id="orderModal" class="modal" style="display: none;">
                <div class="modal-content">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <div id="orderDetails"></div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function viewOrder(orderId) {
            fetch('api/get-order.php?id=' + orderId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = '<h2>تفاصيل الطلب #' + data.order.id + '</h2>';
                        html += '<div class="order-info">';
                        html += '<p><strong>العميل:</strong> ' + data.order.customer_name + '</p>';
                        html += '<p><strong>البريد:</strong> ' + data.order.customer_email + '</p>';
                        html += '<p><strong>الهاتف:</strong> ' + data.order.customer_phone + '</p>';
                        html += '<p><strong>العنوان:</strong> ' + data.order.customer_address + '</p>';
                        html += '</div>';

                        html += '<h3>المنتجات</h3>';
                        html += '<table class="admin-table">';
                        html += '<tr><th>المنتج</th><th>الكمية</th><th>السعر</th><th>المجموع</th></tr>';

                        data.items.forEach(item => {
                            html += '<tr>';
                            html += '<td>' + item.product_name + '</td>';
                            html += '<td>' + item.quantity + '</td>';
                            html += '<td>' + item.price + ' ر.س</td>';
                            html += '<td>' + (item.quantity * item.price).toFixed(2) + ' ر.س</td>';
                            html += '</tr>';
                        });

                        html += '</table>';
                        html += '<p class="total"><strong>المجموع الكلي: ' + data.order.total_amount + ' ر.س</strong></p>';

                        document.getElementById('orderDetails').innerHTML = html;
                        document.getElementById('orderModal').style.display = 'block';
                    }
                });
        }

        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
    </script>
</body>
</html>
