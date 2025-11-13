<?php
require_once 'config.php';

$conn = getDBConnection();

// Get selected category
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

// Build products query
$products_query = "SELECT p.*, c.name as category_name
                   FROM products p
                   JOIN categories c ON p.category_id = c.id
                   WHERE 1=1";

if ($category_id > 0) {
    $products_query .= " AND p.category_id = " . $category_id;
}

if (!empty($search)) {
    $products_query .= " AND (p.name LIKE '%" . $conn->real_escape_string($search) . "%'
                         OR p.description LIKE '%" . $conn->real_escape_string($search) . "%')";
}

$products_query .= " ORDER BY p.is_featured DESC, p.created_at DESC";
$products_result = $conn->query($products_query);

// Get cart count
$cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE session_id = '" . $_SESSION['cart_session_id'] . "'";
$cart_count_result = $conn->query($cart_count_query);
$cart_count = $cart_count_result->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - الصفحة الرئيسية</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <h1 class="logo"><?php echo SITE_NAME; ?></h1>
                <nav class="nav">
                    <a href="index.php">الرئيسية</a>
                    <a href="cart.php">السلة (<?php echo $cart_count; ?>)</a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php">لوحة التحكم</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>أفضل الاكسسوارات بأسعار مميزة</h2>
            <p>اكتشف تشكيلة واسعة من الاكسسوارات العصرية</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="content-wrapper">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <div class="sidebar-section">
                        <h3>التصنيفات</h3>
                        <ul class="category-list">
                            <li>
                                <a href="index.php" class="<?php echo $category_id == 0 ? 'active' : ''; ?>">
                                    جميع المنتجات
                                </a>
                            </li>
                            <?php while ($category = $categories_result->fetch_assoc()): ?>
                                <li>
                                    <a href="index.php?category=<?php echo $category['id']; ?>"
                                       class="<?php echo $category_id == $category['id'] ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <div class="sidebar-section">
                        <h3>البحث</h3>
                        <form method="GET" action="index.php" class="search-form">
                            <?php if ($category_id > 0): ?>
                                <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                            <?php endif; ?>
                            <input type="text" name="search" placeholder="ابحث عن منتج..."
                                   value="<?php echo htmlspecialchars($search); ?>" class="search-input">
                            <button type="submit" class="search-btn">بحث</button>
                        </form>
                    </div>
                </aside>

                <!-- Products Grid -->
                <section class="products-section">
                    <h2 class="section-title">
                        <?php
                        if ($category_id > 0) {
                            $categories_result->data_seek(0);
                            while ($cat = $categories_result->fetch_assoc()) {
                                if ($cat['id'] == $category_id) {
                                    echo htmlspecialchars($cat['name']);
                                    break;
                                }
                            }
                        } else {
                            echo "جميع المنتجات";
                        }
                        ?>
                    </h2>

                    <?php if ($products_result->num_rows > 0): ?>
                        <div class="products-grid">
                            <?php while ($product = $products_result->fetch_assoc()): ?>
                                <div class="product-card <?php echo $product['is_featured'] ? 'featured' : ''; ?>">
                                    <?php if ($product['is_featured']): ?>
                                        <span class="featured-badge">مميز</span>
                                    <?php endif; ?>

                                    <div class="product-image">
                                        <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             onerror="this.src='images/no-image.jpg'">
                                    </div>

                                    <div class="product-info">
                                        <h3 class="product-title">
                                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                                <?php echo htmlspecialchars($product['name']); ?>
                                            </a>
                                        </h3>

                                        <p class="product-category">
                                            <?php echo htmlspecialchars($product['category_name']); ?>
                                        </p>

                                        <p class="product-price">
                                            <?php echo formatPrice($product['price']); ?>
                                        </p>

                                        <div class="product-actions">
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                                                عرض التفاصيل
                                            </a>
                                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-secondary">
                                                أضف للسلة
                                            </button>
                                        </div>

                                        <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                                            <p class="stock-warning">متبقي <?php echo $product['stock']; ?> فقط</p>
                                        <?php elseif ($product['stock'] == 0): ?>
                                            <p class="out-of-stock">غير متوفر</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-products">
                            <p>لا توجد منتجات متاحة حالياً</p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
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
