<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير صحيحة']);
    exit;
}

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    exit;
}

$conn = getDBConnection();
$session_id = $_SESSION['cart_session_id'];

// Check if product exists and has stock
$product_query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($product_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product_result = $stmt->get_result();

if ($product_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
    exit;
}

$product = $product_result->fetch_assoc();

// Check if item already in cart
$check_query = "SELECT * FROM cart WHERE session_id = ? AND product_id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("si", $session_id, $product_id);
$stmt->execute();
$check_result = $stmt->get_result();

if ($check_result->num_rows > 0) {
    // Update quantity
    $cart_item = $check_result->fetch_assoc();
    $new_quantity = $cart_item['quantity'] + $quantity;

    if ($new_quantity > $product['stock']) {
        echo json_encode([
            'success' => false,
            'message' => 'الكمية المطلوبة غير متوفرة. المتوفر: ' . $product['stock']
        ]);
        exit;
    }

    $update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ii", $new_quantity, $cart_item['id']);
    $stmt->execute();
} else {
    // Insert new item
    if ($quantity > $product['stock']) {
        echo json_encode([
            'success' => false,
            'message' => 'الكمية المطلوبة غير متوفرة. المتوفر: ' . $product['stock']
        ]);
        exit;
    }

    $insert_query = "INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("sii", $session_id, $product_id, $quantity);
    $stmt->execute();
}

// Get updated cart count
$count_query = "SELECT SUM(quantity) as total FROM cart WHERE session_id = ?";
$stmt = $conn->prepare($count_query);
$stmt->bind_param("s", $session_id);
$stmt->execute();
$count_result = $stmt->get_result();
$cart_count = $count_result->fetch_assoc()['total'] ?? 0;

echo json_encode([
    'success' => true,
    'message' => 'تمت إضافة المنتج إلى السلة',
    'cart_count' => $cart_count
]);
?>
