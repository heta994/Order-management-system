<?php
// index.php
require_once 'includes/header.php';

// Fetch active products
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active'";

if ($search) {
    $sql .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}
if ($category_id > 0) {
    $sql .= " AND p.category_id = $category_id";
}

$sql .= " ORDER BY p.created_at DESC";

$result = $conn->query($sql);
?>

<div class="container">
    <div style="margin-bottom: 2rem;">
        <h1>Our Products</h1>
        <div class="card" style="padding: 1rem; margin-top: 1rem; background: #fff;">
            <form method="GET" action="index.php" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 150px;">
                    <label style="font-size: 0.85rem;">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Keywords..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 150px;">
                    <label style="font-size: 0.85rem;">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="0">All Categories</option>
                        <?php
                        $cat_res = $conn->query("SELECT id, name FROM categories ORDER BY FIELD(name, 'Boards & microcontrollers', 'Prototyping, ICs & modules', 'Sensors & environmental', 'Displays, LEDs & audio', 'Motors, wheels & robotics', 'Power supplies & wireless', 'Tools & workshop'), name ASC");
                        if ($cat_res) {
                            while ($cat = $cat_res->fetch_assoc()) {
                                $selected = ($category_id === (int)$cat['id']) ? 'selected' : '';
                                echo '<option value="' . (int)$cat['id'] . '" ' . $selected . '>' . htmlspecialchars($cat['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="search-actions">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="index.php" class="btn btn-outline">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="products-grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): 
                $images = json_decode($row['images'], true);
                $main_image = (!empty($images) && is_array($images)) ? $images[0] : 'assets/images/placeholder.png';
                $in_stock = $row['stock_quantity'] > 0;
            ?>
                <div class="card product-card">
                    <a href="product.php?id=<?= $row['id'] ?>">
                        <img src="<?= htmlspecialchars($main_image) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="product-image" onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIiB2aWV3Qm94PSIwIDAgMzAwIDMwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iI2Y1ZjVmNSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZm9udC1zaXplPSIxOHB4IiBmaWxsPSIjYWFhIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4='">
                    </a>
                    <div class="product-info">
                        <div class="d-flex justify-between">
                            <span style="font-size: 0.8rem; color: var(--text-muted);"><?= htmlspecialchars($row['category_name'] ?? 'Uncategorized') ?></span>
                        </div>
                        <a href="product.php?id=<?= $row['id'] ?>" class="product-title"><?= htmlspecialchars($row['name']) ?></a>
                        <div class="product-price">₹<?= number_format($row['price'], 2) ?></div>
                        
                        <?php if ($in_stock): ?>
                            <div class="stock-status in-stock">In Stock (<?= $row['stock_quantity'] ?> left)</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                <button class="btn btn-primary add-to-cart"
                                    data-id="<?= $row['id'] ?>"
                                    data-name="<?= htmlspecialchars($row['name']) ?>"
                                    data-price="<?= $row['price'] ?>"
                                    data-image="<?= htmlspecialchars($main_image) ?>"
                                    data-max="<?= $row['stock_quantity'] ?>">
                                    Add to Cart
                                </button>
                                <a class="btn btn-outline" href="product.php?id=<?= $row['id'] ?>">View</a>
                            </div>
                        <?php else: ?>
                            <div class="stock-status out-of-stock">Out of Stock</div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                <button class="btn btn-outline" disabled>Out of Stock</button>
                                <a class="btn btn-outline" href="product.php?id=<?= $row['id'] ?>">View</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
