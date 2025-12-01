<?php
session_start();
include 'config.php'; // فایل اتصال به دیتابیس

// اگر کاربر قبلاً لاگین کرده بود، هدایت به home
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// پردازش فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // اعتبارسنجی ساده
    if ($email === '' || $password === '') {
        $error = 'لطفاً ایمیل و رمز عبور را وارد کنید.';
    } else {
        // prepared statement برای جلوگیری از SQL Injection
        $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email = ?");
        if (!$stmt) {
            $error = 'خطای داخلی سرور.';
        } else {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $hash = $user['password'];
                //salaaaam
                //hamigi salam
                
//salaaam
                // بررسی پسورد با password_verify
                if (password_verify($password, $hash)) {
                    // لاگین موفق — مقداردهی session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    // ریدایرکت به صفحه اصلی یا داشبورد
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'ایمیل یا رمز عبور اشتباه است.';
                }
            } else {
                $error = 'ایمیل یا رمز عبور اشتباه است.';
            }

            $stmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="fa">
<head>
  <meta charset="utf-8">
  <title>Login - MoodMix</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { background:#2b2222; color:#fff; font-family: Arial, sans-serif; display:flex; align-items:center; justify-content:center; height:100vh; }
    .card { background:#3a2f2f; padding:24px; border-radius:12px; width:320px; }
    input { width:100%; padding:10px; margin:8px 0; border-radius:8px; border:1px solid #555; background:#2f2323; color:#fff; }
    button { width:100%; padding:10px; border-radius:8px; border:none; background: linear-gradient(90deg,#ff4d6d,#a64ac9); color:#fff; font-weight:600; }
    .error { color:#ffd1d1; margin-bottom:8px; }
  </style>
</head>
<body>
  <div class="card">
    <h3>ورود به MoodMix</h3>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" novalidate>
      <input type="email" name="email" placeholder="ایمیل" required>
      <input type="password" name="password" placeholder="رمز عبور" required>
      <button type="submit">ورود</button>
    </form>
    <p style="font-size:12px; opacity:0.8; margin-top:10px;">اگر اکانت ندارید، از create_user.php استفاده کنید.</p>
  </div>
  <div\>
</body>
</html>
