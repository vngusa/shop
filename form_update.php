<?php
require_once "./config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Неверный ID товара.");

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) die("Товар не найден.");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование товара</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <?php include "./header.php"; ?>

    <div class="admin-form-container">
        <h2>Редактирование товара</h2>
        <form action="update_product.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Название товара</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Цена (₽)</label>
                <input type="number" name="price" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>Краткое описание</label>
                <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Характеристики (HTML)</label>
                <textarea name="specs"><?= htmlspecialchars($product['specs']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Текущее изображение</label>
                <div class="current-image">
                    <img src="../<?= $product['img'] ?>" alt="">
                    <br><small><?= $product['img'] ?></small>
                </div>
                <label>Новое изображение (оставьте пустым, если не хотите менять)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-check">
                <input type="checkbox" name="popular" value="1" id="popular" <?= $product['popular'] ? 'checked' : '' ?>>
                <label for="popular">Популярный товар</label>
            </div>
            <button type="submit" class="admin-submit">Сохранить изменения</button>
        </form>
        <a href="index.php" class="admin-back-link">← Вернуться к списку</a>
    </div>

    <?php include "./footer.php"; ?>
</body>
</html>