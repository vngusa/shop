<?php 
require_once "config.php";
include "header.php";
?>
    <section class="our-tovars">
        <h3>Наши товары</h3>
        <div class="tovar-list">
            <?php foreach ($products as $product): ?>
            <div class="tovar-card">
                <div class="tovar-img">
                    <img src="<?php echo $product['img']; ?>" alt="<?php echo $product['name']; ?>">
                </div>
                <div class="tovar-info">
                    <p><?php echo $product["name"]; ?></p>
                    <a href="product.php?id=<?php echo $product['id']; ?>">Подробнее</a>
                </div>
            </div>    
            <?php endforeach; ?>
        </div>
    </section>
<?php 
include "footer.php";
?>