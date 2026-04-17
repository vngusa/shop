<?php 
require_once "config.php";
include "header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
} else {
    $product = null;
}

if (!$product) {
    echo "<p>Товар не найден.</p>";
    include "footer.php";
    exit;
}
?>
<section class="product-page">
    <div class="tovar-img-page">
        <img src="<?php echo $product['img']; ?>" alt="<?php echo $product['name']; ?>" width="400px">
    </div>
    <div class="tovar-info-page">
        <h1><?php echo $product['name']; ?></h1>
        <p><b>Описание</b></p>
        <p><?php echo $product['description']; ?></p>
        
        <div class="specs">
            <h3>Характеристики</h3>
            <?php echo $product['specs']; ?>
        </div>

        <div class="price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</div>
        <button id="buyBtn">Купить</button>   
    </div>
</section>
<?php 
include "footer.php";
?>