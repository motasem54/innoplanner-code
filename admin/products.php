<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$conn = getDBConnection();

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $category_id = intval($_POST['category_id']);
                $price = floatval($_POST['price']);
                $stock = intval($_POST['stock']);
                $image = sanitize($_POST['image']);
                $is_featured = isset($_POST['is_featured']) ? 1 : 0;

                $query = "INSERT INTO products (category_id, name, description, price, stock, image, is_featured)
                         VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("issdiis", $category_id, $name, $description, $price, $stock, $image, $is_featured);
                $stmt->execute();
                break;

            case 'edit':
                $id = intval($_POST['id']);
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $category_id = intval($_POST['category_id']);
                $price = floatval($_POST['price']);
                $stock = intval($_POST['stock']);
                $image = sanitize($_POST['image']);
                $is_featured = isset($_POST['is_featured']) ? 1 : 0;

                $query = "UPDATE products SET category_id = ?, name = ?, description = ?,
                         price = ?, stock = ?, image = ?, is_featured = ? WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("issdisii", $category_id, $name, $description, $price, $stock, $image, $is_featured, $id);
                $stmt->execute();
                break;

            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM products WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                break;
        }
        redirect('products.php');
    }
}

// Get all products
$products_query = "SELECT p.*, c.name as category_name
                   FROM products p
                   JOIN categories c ON p.category_id = c.id
                   ORDER BY p.created_at DESC";
$products = $conn->query($products_query);

// Get all categories for the form
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php">الرئيسية</a>
                <a href="products.php" class="active">المنتجات</a>
                <a href="categories.php">التصنيفات</a>
                <a href="orders.php">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php">تسجيل الخروج</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>إدارة المنتجات</h1>
                <button onclick="showAddForm()" class="btn btn-primary">إضافة منتج جديد</button>
            </div>

            <!-- Add/Edit Form (Hidden by default) -->
            <div id="productForm" class="admin-form" style="display: none;">
                <h2 id="formTitle">إضافة منتج جديد</h2>
                <form method="POST" action="products.php" id="mainForm">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="productId">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">اسم المنتج *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">التصنيف *</label>
                            <select id="category_id" name="category_id" required>
                                <option value="">اختر التصنيف</option>
                                <?php
                                $categories->data_seek(0);
                                while ($cat = $categories->fetch_assoc()):
                                ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">الوصف</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">السعر *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="stock">الكمية المتوفرة *</label>
                            <input type="number" id="stock" name="stock" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="image">اسم ملف الصورة</label>
                        <input type="text" id="image" name="image" placeholder="product.jpg">
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="is_featured" name="is_featured">
                            منتج مميز
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        <button type="button" onclick="hideForm()" class="btn btn-secondary">إلغاء</button>
                    </div>
                </form>
            </div>

            <!-- Products Table -->
            <div class="admin-section">
                <?php if ($products->num_rows > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>الصورة</th>
                                <th>الاسم</th>
                                <th>التصنيف</th>
                                <th>السعر</th>
                                <th>المخزون</th>
                                <th>مميز</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $products->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="../images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="product-thumb" onerror="this.src='../images/no-image.jpg'">
                                    </td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                    <td><?php echo formatPrice($product['price']); ?></td>
                                    <td><?php echo $product['stock']; ?></td>
                                    <td><?php echo $product['is_featured'] ? '✓' : '-'; ?></td>
                                    <td class="actions">
                                        <button onclick='editProduct(<?php echo json_encode($product); ?>)'
                                                class="btn btn-small">تعديل</button>
                                        <form method="POST" action="products.php" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-small btn-danger"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                                حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>لا توجد منتجات بعد</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('productForm').style.display = 'block';
            document.getElementById('formTitle').textContent = 'إضافة منتج جديد';
            document.getElementById('formAction').value = 'add';
            document.getElementById('mainForm').reset();
            window.scrollTo(0, 0);
        }

        function hideForm() {
            document.getElementById('productForm').style.display = 'none';
        }

        function editProduct(product) {
            document.getElementById('productForm').style.display = 'block';
            document.getElementById('formTitle').textContent = 'تعديل المنتج';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('productId').value = product.id;
            document.getElementById('name').value = product.name;
            document.getElementById('description').value = product.description;
            document.getElementById('category_id').value = product.category_id;
            document.getElementById('price').value = product.price;
            document.getElementById('stock').value = product.stock;
            document.getElementById('image').value = product.image;
            document.getElementById('is_featured').checked = product.is_featured == 1;
            window.scrollTo(0, 0);
        }
    </script>
</body>
</html>
