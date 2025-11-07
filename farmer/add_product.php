<?php
$css_path = '/../assets/css/style.css';
$js_path = '/../assets/js/script.js';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'farmer') {
    header('Location: /login.php');
    exit;
}

$farmer_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if (!$name || !$category || $price <= 0 || $quantity <= 0 || !$description) {
        $error = 'All fields are required and price/quantity must be positive';
    } else {
        $stmt = $conn->prepare("INSERT INTO products (farmer_id, name, category, price, quantity, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdis", $farmer_id, $name, $category, $price, $quantity, $description);

        if ($stmt->execute()) {
            $success = 'Product added successfully!';
            // Clear form
            $_POST = [];
        } else {
            $error = 'Failed to add product. Please try again.';
        }
        $stmt->close();
    }
}

$categories = ['Vegetables', 'Fruits', 'Grains', 'Dairy', 'Meat', 'Organic', 'Other'];
?>

<main>
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="color: var(--primary); margin-bottom: 2rem; text-align: center;">Add New Product</h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" id="addProductForm" class="form-container">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo ($_POST['category'] ?? '') === $cat ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Price per Unit ($)</label>
                <input type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Quantity Available</label>
                <input type="number" name="quantity" min="0" value="<?php echo htmlspecialchars($_POST['quantity'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Add Product</button>
        </form>

        <p style="text-align: center; margin-top: 2rem;">
            <a href="/farmer/dashboard.php" style="color: var(--primary); text-decoration: none;">← Back to Dashboard</a>
        </p>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
