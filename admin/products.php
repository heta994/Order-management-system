<?php
// admin/products.php
require_once 'includes/header.php';

// Handle Add / Update Product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock_quantity'];
    $gst_percent = (float)$_POST['gst_percent'];
    $hsn_code = sanitize_input($_POST['hsn_code']);
    $description = sanitize_input($_POST['description']);
    $details = sanitize_input($_POST['details']);
    
    // New Electronic Component Fields
    $component_type = sanitize_input($_POST['component_type'] ?? '');
    $value = sanitize_input($_POST['value'] ?? '');
    $unit = sanitize_input($_POST['unit'] ?? '');
    $tolerance = sanitize_input($_POST['tolerance'] ?? '');
    $voltage_rating = sanitize_input($_POST['voltage_rating'] ?? '');
    $current_rating = sanitize_input($_POST['current_rating'] ?? '');
    $package_type = sanitize_input($_POST['package_type'] ?? '');
    
    // Simple image array format handling for brevity
    // In production, implement proper file upload logic
    $images = '["assets/images/placeholder.png"]'; 

    $stmt = $conn->prepare("INSERT INTO products (name, description, details, price, stock_quantity, gst_percent, hsn_code, images, component_type, value, unit, tolerance, voltage_rating, current_rating, package_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdidsssssssss", $name, $description, $details, $price, $stock, $gst_percent, $hsn_code, $images, $component_type, $value, $unit, $tolerance, $voltage_rating, $current_rating, $package_type);
    $stmt->execute();
    redirect('products.php');
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Products</h1>
    <button onclick="document.getElementById('add-modal').style.display='block'" class="btn btn-primary">Add Product</button>
</div>

<div class="card" style="padding: 1.5rem;">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>GST %</th>
                <th>HSN</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $products->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>₹<?= number_format($row['price'], 2) ?></td>
                <td>
                    <?php if($row['stock_quantity'] < 5): ?>
                        <span style="color: var(--danger); font-weight: bold;"><?= $row['stock_quantity'] ?></span>
                    <?php else: ?>
                        <?= $row['stock_quantity'] ?>
                    <?php endif; ?>
                </td>
                <td><?= (float)$row['gst_percent'] ?>%</td>
                <td><?= htmlspecialchars($row['hsn_code']) ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <button class="btn btn-outline" style="padding: 0.2rem 0.5rem; font-size: 0.8rem;">Edit</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Simple Add Modal -->
<div id="add-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 100;">
    <div class="card" style="width: 500px; margin: 50px auto; padding: 2rem; max-height: 90vh; overflow-y: auto;">
        <h3>Add New Product</h3>
        <form method="POST">
            <div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label>Price *</label><input type="number" step="0.01" name="price" class="form-control" required></div>
            <div class="form-group"><label>Stock *</label><input type="number" name="stock_quantity" class="form-control" required></div>
            <div class="form-group"><label>GST % *</label><input type="number" step="0.1" name="gst_percent" class="form-control" required></div>
            <div class="form-group"><label>HSN Code</label><input type="text" name="hsn_code" class="form-control"></div>
            
            <h4 style="margin: 1.5rem 0 0.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">Technical Specifications</h4>
            <div class="form-group">
                <label>Component Type</label>
                <select name="component_type" class="form-control">
                    <option value="">None / General Product</option>
                    <option value="Resistor">Resistor</option>
                    <option value="Capacitor">Capacitor</option>
                    <option value="Inductor">Inductor</option>
                    <option value="Diode">Diode</option>
                    <option value="Transistor">Transistor</option>
                    <option value="Microcontroller">Microcontroller</option>
                    <option value="IC Chip">IC Chip</option>
                    <option value="Relay Module">Relay Module</option>
                    <option value="Sensor Module">Sensor Module</option>
                    <option value="Battery">Battery</option>
                    <option value="Power Supply">Power Supply</option>
                    <option value="Wire">Wire</option>
                    <option value="Display">Display</option>
                    <option value="Motor">Motor</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex:1;"><label>Value</label><input type="text" name="value" class="form-control" placeholder="e.g. 220"></div>
                <div class="form-group" style="flex:1;"><label>Unit</label><input type="text" name="unit" class="form-control" placeholder="e.g. Ohm, uF"></div>
            </div>
            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex:1;"><label>Voltage</label><input type="text" name="voltage_rating" class="form-control" placeholder="e.g. 25V"></div>
                <div class="form-group" style="flex:1;"><label>Current</label><input type="text" name="current_rating" class="form-control" placeholder="e.g. 2A"></div>
            </div>
            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex:1;"><label>Tolerance</label><input type="text" name="tolerance" class="form-control" placeholder="e.g. ±5%"></div>
                <div class="form-group" style="flex:1;"><label>Package/Size</label><input type="text" name="package_type" class="form-control" placeholder="e.g. SMD 0805"></div>
            </div>

            <h4 style="margin: 1.5rem 0 0.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">Description</h4>
            <div class="form-group"><label>Short description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <h4 style="margin: 1.5rem 0 0.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">Specifications</h4>
            <div class="form-group"><label>Specifications (Label: value per line, tab-separated pairs, or a JSON object)</label><textarea name="details" class="form-control" rows="4" placeholder="Voltage: 5V&#10;Current: 2A"></textarea></div>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('add-modal').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
