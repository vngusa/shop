<?php
require_once "./config.php";
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление товарами</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <?php include "./header.php"; ?>

    <div class="admin-container">
        <h2 class="admin-title">Управление товарами</h2>
        <div style="text-align: center;">
            <a href="form_add_product.php" class="admin-add-btn">+ Добавить товар</a>
        </div>

        <div class="tovar-list">
            <?php foreach ($products as $product): ?>
            <div class="tovar-card">
                <div class="tovar-img">
                    <img src="../<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <div class="tovar-info">
                    <p><?= htmlspecialchars($product['name']) ?></p>
                    <p style="font-size: 18px; margin: 5px 0;"><?= number_format($product['price'], 0, '', ' ') ?> ₽</p>
                    <p style="font-size: 14px; color: gray;">
                        <?= $product['popular'] ? 'Популярный' : 'Обычный' ?>
                    </p>
                </div>
                <div class="admin-actions">
                    <a href="form_update.php?id=<?= $product['id'] ?>" class="admin-edit">Редактировать</a>
                    <a href="delete.php?id=<?= $product['id'] ?>" class="admin-delete" onclick="return confirm('Удалить товар?')">Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include "./footer.php"; ?>
</body>
</html>