<?php
include 'config.php';

$name = 'Saeed';
$email = 'saeed@example.com';
$passwordPlain = 'password123'; // پسورد تستی
$hash = password_hash($passwordPlain, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $name, $email, $hash);
if ($stmt->execute()) {
    echo "کاربر ساخته شد. ایمیل: $email  رمز: $passwordPlain";
} else {
    echo "خطا در ایجاد کاربر: " . $stmt->error;
}
$stmt->close();
