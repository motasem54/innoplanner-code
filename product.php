<?php
require_once 'config.php';

$conn = getDBConnection();

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id == 0) {
    redirect('index.php');
}

// Get product details
$query = "SELECT p.*, c.name as category_name
          FROM products p
          JOIN categories c ON p.category_id = c.id
          WHERE p.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    redirect('index.php');
}

$product = $result->fetch_assoc();

// Get related products from same category
$related_query = "SELECT * FROM products
                  WHERE category_id = ? AND id != ?
                  LIMIT 4";
$related_stmt = $conn->prepare($related_query);
$related_stmt->bind_param("ii", $product['category_id'], $product_id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();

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
    <title><?php echo htmlspecialchars($product['name']); ?> - <?php echo SITE_NAME; ?></title>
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
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php">لوحة التحكم</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">الرئيسية</a>
            <span>/</span>
            <a href="index.php?category=<?php echo $product['category_id']; ?>">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a>
            <span>/</span>
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
    </div>

    <!-- Product Details -->
    <main class="main-content">
        <div class="container">
            <div class="product-details">
                <div class="product-image-large">
                    <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='images/no-image.jpg'">
                    <?php if ($product['is_featured']): ?>
                        <span class="featured-badge-large">مميز</span>
                    <?php endif; ?>
                </div>

                <div class="product-details-info">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                    <div class="product-meta">
                        <span class="category-tag">
                            <?php echo htmlspecialchars($product['category_name']); ?>
                        </span>
                        <?php if ($product['stock'] > 0): ?>
                            <span class="stock-available">متوفر في المخزون</span>
                        <?php else: ?>
                            <span class="stock-unavailable">غير متوفر</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-price-large">
                        <?php echo formatPrice($product['price']); ?>
                    </div>

                    <div class="product-description">
                        <h3>الوصف</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <?php if ($product['stock'] > 0): ?>
                        <div class="quantity-selector">
                            <label for="quantity">الكمية:</label>
                            <div class="quantity-input">
                                <button onclick="decreaseQuantity()" class="qty-btn">-</button>
                                <input type="number" id="quantity" value="1" min="1"
                                       max="<?php echo $product['stock']; ?>" readonly>
                                <button onclick="increaseQuantity(<?php echo $product['stock']; ?>)" class="qty-btn">+</button>
                            </div>
                        </div>

                        <button onclick="addToCartWithQuantity(<?php echo $product['id']; ?>)" class="btn btn-primary btn-large">
                            أضف إلى السلة
                        </button>
                    <?php else: ?>
                        <button class="btn btn-disabled btn-large" disabled>
                            غير متوفر حالياً
                        </button>
                    <?php endif; ?>

                    <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                        <p class="stock-warning">تبقى <?php echo $product['stock']; ?> قطعة فقط</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Related Products -->
            <?php if ($related_result->num_rows > 0): ?>
                <section class="related-products">
                    <h2>منتجات مشابهة</h2>
                    <div class="products-grid">
                        <?php while ($related = $related_result->fetch_assoc()): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="images/products/<?php echo htmlspecialchars($related['image']); ?>"
                                         alt="<?php echo htmlspecialchars($related['name']); ?>"
                                         onerror="this.src='images/no-image.jpg'">
                                </div>

                                <div class="product-info">
                                    <h3 class="product-title">
                                        <a href="product.php?id=<?php echo $related['id']; ?>">
                                            <?php echo htmlspecialchars($related['name']); ?>
                                        </a>
                                    </h3>

                                    <p class="product-price">
                                        <?php echo formatPrice($related['price']); ?>
                                    </p>

                                    <div class="product-actions">
                                        <a href="product.php?id=<?php echo $related['id']; ?>" class="btn btn-primary">
                                            عرض التفاصيل
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </section>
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
