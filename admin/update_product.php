<?php
require_once "../config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Неверный ID");

$name = $_POST['name'];
$price = (int)$_POST['price'];
$description = $_POST['description'];
$specs = $_POST['specs'] ?? '';
$popular = isset($_POST['popular']) ? 1 : 0;

// Если загружено новое изображение
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image = $_FILES['image'];
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid() . '.' . $ext;
    $uploadPath = "../images/" . $newFileName;
    
    if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
        // Обновляем с новым фото
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, specs=?, img=?, popular=? WHERE id=?");
        $stmt->bind_param("sisssii", $name, $price, $description, $specs, $newFileName, $popular, $id);
    } else {
        die("Ошибка загрузки фото");
    }
} else {
    // Обновляем без изменения фото
    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, specs=?, popular=? WHERE id=?");
    $stmt->bind_param("sissii", $name, $price, $description, $specs, $popular, $id);
}

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Ошибка: " . $stmt->error;
}
exit;
?>