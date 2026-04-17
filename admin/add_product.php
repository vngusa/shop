<?php
require_once "../config.php"; // используем ваше подключение $conn

// Проверяем, что данные отправлены
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form_add_product.php");
    exit;
}

$name = $_POST['name'];
$price = (int)$_POST['price'];
$description = $_POST['description'];
$specs = $_POST['specs'] ?? '';
$popular = isset($_POST['popular']) ? 1 : 0;

// Обработка изображения
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    die("Ошибка загрузки изображения");
}

$image = $_FILES['image'];
$ext = pathinfo($image['name'], PATHINFO_EXTENSION);
$newFileName = uniqid() . '.' . $ext; // уникальное имя, чтобы избежать конфликтов
$uploadPath = "../images/" . $newFileName;

if (!move_uploaded_file($image['tmp_name'], $uploadPath)) {
    die("Не удалось сохранить изображение");
}

// Вставляем в БД (поле img, а не photo)
$stmt = $conn->prepare("INSERT INTO products (name, price, description, specs, img, popular) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sisssi", $name, $price, $description, $specs, $newFileName, $popular);

if ($stmt->execute()) {
    header("Location: index.php"); // создайте index.php со списком товаров
} else {
    echo "Ошибка: " . $stmt->error;
}
exit;
?>