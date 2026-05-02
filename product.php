<?php
// product.php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect('index.php');

$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status = 'active'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container'><h2>Product not found</h2></div>";
    require_once 'includes/footer.php';
    exit;
}

$product = $result->fetch_assoc();
$images = json_decode($product['images'], true);
$main_image = (!empty($images) && is_array($images)) ? $images[0] : 'assets/images/placeholder.png';
$in_stock = $product['stock_quantity'] > 0;

$spec_rows = get_product_spec_rows($product);
$has_specs = !empty($spec_rows);
?>

<div class="container mt-2">
    <div class="product-layout">
        
        <div style="flex: 1; min-width: 300px;">
            <div class="card" style="padding: 1rem;">
                <img id="main-product-image" src="<?= htmlspecialchars($main_image) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: auto; max-height: 400px; object-fit: contain; border-radius: 8px;">
            </div>
            
            <?php if (!empty($images) && is_array($images) && count($images) > 1): ?>
            <div style="display: flex; gap: 10px; margin-top: 1rem; overflow-x: auto;">
                <?php foreach($images as $img): ?>
                    <img src="<?= htmlspecialchars($img) ?>" alt="Thumbnail" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer; border: 1px solid var(--border-color); border-radius: 4px;" onclick="document.getElementById('main-product-image').src=this.src;">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div style="flex: 1.5; min-width: 300px;">
            <span style="color: var(--text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;"><?= htmlspecialchars($product['category_name']) ?></span>
            <h1 style="font-size: 2.5rem; margin-top: 0.5rem;"><?= htmlspecialchars($product['name']) ?></h1>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin: 1rem 0;">
                ₹<?= number_format($product['price'], 2) ?>
            </div>
            
            <div style="margin-bottom: 2rem;">
                <?php if ($in_stock): ?>
                    <span class="stock-status in-stock">In Stock (<?= $product['stock_quantity'] ?> left)</span>
                <?php else: ?>
                    <span class="stock-status out-of-stock">Out of Stock</span>
                <?php endif; ?>
            </div>

            <div style="margin-bottom: 2rem;">
                <h3>Description</h3>
                <p style="color: var(--text-main); line-height: 1.6;"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>

            <?php if ($has_specs): ?>
            <div style="margin-bottom: 2rem;">
                <h3>Specifications</h3>
                <table class="spec-table">
                    <?php foreach ($spec_rows as [$k, $v]): ?>
                        <tr>
                            <td><?= htmlspecialchars($k) ?></td>
                            <td><?= htmlspecialchars($v) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php endif; ?>

            <?php if ($in_stock): ?>
                <button class="btn btn-primary add-to-cart" style="padding: 1rem 2rem; font-size: 1.1rem; width: 100%; max-width: 300px;"
                    data-id="<?= $product['id'] ?>" 
                    data-name="<?= htmlspecialchars($product['name']) ?>" 
                    data-price="<?= $product['price'] ?>" 
                    data-image="<?= htmlspecialchars($main_image) ?>"
                    data-max="<?= $product['stock_quantity'] ?>">
                    Add to Cart
                </button>
            <?php else: ?>
                <button class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1.1rem; width: 100%; max-width: 300px;" disabled>Out of Stock</button>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
