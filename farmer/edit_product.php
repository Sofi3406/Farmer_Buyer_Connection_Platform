<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'farmer') {
    header('Location: /login.php');
    exit;
}

$farmer_id = $_SESSION['user_id'];
$product_id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get product details
$query = $conn->prepare("SELECT * FROM products WHERE id = ? AND farmer_id = ?");
$query->bind_param("ii", $product_id, $farmer_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    header('Location: /farmer/products.php');
    exit;
}

$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (!$name || !$category || $price <= 0 || $quantity <= 0 || !$description) {
        $error = 'All fields are required and price/quantity must be positive';
    } else {
        $update = $conn->prepare("UPDATE products SET name = ?, category = ?, price = ?, quantity = ?, description = ? WHERE id = ? AND farmer_id = ?");
        $update->bind_param("ssdisii", $name, $category, $price, $quantity, $description, $product_id, $farmer_id);

        if ($update->execute()) {
            $success = 'Product updated successfully!';
            $product = ['id' => $product_id, 'name' => $name, 'category' => $category, 'price' => $price, 'quantity' => $quantity, 'description' => $description];
        } else {
            $error = 'Failed to update product.';
        }
        $update->close();
    }
}

$categories = ['Vegetables', 'Fruits', 'Grains', 'Dairy', 'Meat', 'Organic', 'Other'];
?>

<main>
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="color: var(--primary); margin-bottom: 2rem; text-align: center;">Edit Product</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" class="form-container">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $product['category'] === $cat ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Price per Unit ($)</label>
                <input type="number" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
            </div>

            <div class="form-group">
                <label>Quantity Available</label>
                <input type="number" name="quantity" min="0" value="<?php echo $product['quantity']; ?>" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Update Product</button>
        </form>

        <p style="text-align: center; margin-top: 2rem;">
            <a href="/farmer/products.php" style="color: var(--primary); text-decoration: none;">← Back to Products</a>
        </p>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
