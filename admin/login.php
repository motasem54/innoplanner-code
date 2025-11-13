<?php
require_once '../config.php';

// Redirect if already logged in
if (isLoggedIn() && isAdmin()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $conn = getDBConnection();
        $query = "SELECT * FROM users WHERE username = ? AND is_admin = 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                redirect('index.php');
            } else {
                $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
            }
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    } else {
        $error = 'الرجاء إدخال اسم المستخدم وكلمة المرور';
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <h1>لوحة التحكم</h1>
            <h2>تسجيل الدخول</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="login-form">
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-large">
                    تسجيل الدخول
                </button>
            </form>

            <div class="login-footer">
                <a href="../index.php">العودة إلى المتجر</a>
            </div>

            <div class="login-hint">
                <p><strong>البيانات الافتراضية:</strong></p>
                <p>اسم المستخدم: admin</p>
                <p>كلمة المرور: admin123</p>
            </div>
        </div>
    </div>
</body>
</html>
