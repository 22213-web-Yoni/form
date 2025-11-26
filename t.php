<?php
// КРАТЪК PHP КОД ЗА РЕГИСТРАЦИЯ

// Връзка към базата
$pdo = new PDO("mysql:host=localhost;dbname=test;charset=utf8mb4", "root", "");

// Ако е изпратена форма
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $pass     = $_POST["password"] ?? "";

    // Проверки
    if (strlen($username) < 3) die("Грешка: кратко потребителско име.");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die("Грешка: невалиден имейл.");
    if (strlen($pass) < 6) die("Грешка: паролата е кратка.");

    // Проверка дали съществува
    $q = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $q->execute([$email]);
    if ($q->fetch()) die("Имейлът вече е зает.");

    // Запазване
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?,?,?)");
    $stmt->execute([$username, $email, password_hash($pass, PASSWORD_DEFAULT)]);

    echo "Регистрация успешна!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="bg">
<head><meta charset="utf-8"><title>Регистрация</title></head>
<body>
<h2>Регистрация</h2>
<form method="post">
    <label>Потребителско име:<br><input name="username"></label><br>
    <label>Имейл:<br><input name="email"></label><br>
    <label>Парола:<br><input type="password" name="password"></label><br><br>
    <button>Регистрация</button>
</form>
</body>
</html>
