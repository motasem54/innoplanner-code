<?php
require_once '../config.php';

if (!isAdmin()) {
    redirect('login.php');
}

$conn = getDBConnection();

// Handle category actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $image = sanitize($_POST['image']);

                $query = "INSERT INTO categories (name, description, image) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sss", $name, $description, $image);
                $stmt->execute();
                break;

            case 'edit':
                $id = intval($_POST['id']);
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $image = sanitize($_POST['image']);

                $query = "UPDATE categories SET name = ?, description = ?, image = ? WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssi", $name, $description, $image, $id);
                $stmt->execute();
                break;

            case 'delete':
                $id = intval($_POST['id']);
                $query = "DELETE FROM categories WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id);
                $stmt->execute();
                break;
        }
        redirect('categories.php');
    }
}

// Get all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة التصنيفات - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <h2>لوحة التحكم</h2>
            <nav class="admin-nav">
                <a href="index.php">الرئيسية</a>
                <a href="products.php">المنتجات</a>
                <a href="categories.php" class="active">التصنيفات</a>
                <a href="orders.php">الطلبات</a>
                <a href="../index.php" target="_blank">عرض المتجر</a>
                <a href="logout.php">تسجيل الخروج</a>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="admin-header">
                <h1>إدارة التصنيفات</h1>
                <button onclick="showAddForm()" class="btn btn-primary">إضافة تصنيف جديد</button>
            </div>

            <div id="categoryForm" class="admin-form" style="display: none;">
                <h2 id="formTitle">إضافة تصنيف جديد</h2>
                <form method="POST" action="categories.php" id="mainForm">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="categoryId">

                    <div class="form-group">
                        <label for="name">اسم التصنيف *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="description">الوصف</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">اسم ملف الصورة</label>
                        <input type="text" id="image" name="image" placeholder="category.jpg">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        <button type="button" onclick="hideForm()" class="btn btn-secondary">إلغاء</button>
                    </div>
                </form>
            </div>

            <div class="admin-section">
                <?php if ($categories->num_rows > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>الوصف</th>
                                <th>عدد المنتجات</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($category = $categories->fetch_assoc()):
                                $count_query = "SELECT COUNT(*) as count FROM products WHERE category_id = " . $category['id'];
                                $count = $conn->query($count_query)->fetch_assoc()['count'];
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td><?php echo $count; ?></td>
                                    <td class="actions">
                                        <button onclick='editCategory(<?php echo json_encode($category); ?>)' class="btn btn-small">تعديل</button>
                                        <form method="POST" action="categories.php" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                            <button type="submit" class="btn btn-small btn-danger"
                                                    onclick="return confirm('هل أنت متأكد؟ سيتم حذف جميع المنتجات التابعة لهذا التصنيف.')">
                                                حذف
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>لا توجد تصنيفات بعد</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('categoryForm').style.display = 'block';
            document.getElementById('formTitle').textContent = 'إضافة تصنيف جديد';
            document.getElementById('formAction').value = 'add';
            document.getElementById('mainForm').reset();
            window.scrollTo(0, 0);
        }

        function hideForm() {
            document.getElementById('categoryForm').style.display = 'none';
        }

        function editCategory(category) {
            document.getElementById('categoryForm').style.display = 'block';
            document.getElementById('formTitle').textContent = 'تعديل التصنيف';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('categoryId').value = category.id;
            document.getElementById('name').value = category.name;
            document.getElementById('description').value = category.description;
            document.getElementById('image').value = category.image;
            window.scrollTo(0, 0);
        }
    </script>
</body>
</html>
