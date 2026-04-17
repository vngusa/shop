<?php
require_once "./config.php";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление товара</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <?php include "./header.php"; ?>

    <div class="admin-form-container">
        <h2>Добавление товара</h2>
        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Название товара *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Цена (₽) *</label>
                <input type="number" name="price" step="1" required>
            </div>
            <div class="form-group">
                <label>Краткое описание *</label>
                <textarea name="description" required placeholder="iPhone 16, 128GB, розовый..."></textarea>
            </div>
            <div class="form-group">
                <label>Характеристики (HTML)</label>
                <textarea name="specs" placeholder="<ul><li>Дисплей: 6.1″</li><li>Память: 128 ГБ</li></ul>"></textarea>
            </div>
            <div class="form-group">
                <label>Изображение *</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <div class="form-check">
                <input type="checkbox" name="popular" value="1" id="popular">
                <label for="popular">Популярный товар (показывать на главной)</label>
            </div>
            <button type="submit" class="admin-submit">Добавить товар</button>
        </form>
        <a href="index.php" class="admin-back-link">← Вернуться к списку</a>
    </div>

    <?php include "./footer.php"; ?>
</body>
</html>