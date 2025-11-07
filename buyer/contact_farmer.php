<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'buyer') {
    header('Location: /login.php');
    exit;
}

// Get product and farmer info
$product_id = $_GET['product_id'] ?? 0;
$stmt = $conn->prepare("SELECT p.*, u.id as farmer_id, u.full_name as farmer_name FROM products p JOIN users u ON p.farmer_id = u.id WHERE p.id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: /buyer/products.php');
    exit;
}

$product = $result->fetch_assoc();
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    
    if (empty($message) || $quantity <= 0) {
        $error_message = 'Please fill all fields correctly.';
    } else if ($quantity > $product['quantity']) {
        $error_message = 'Requested quantity exceeds available stock.';
    } else {
        // Insert message
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, subject, message) VALUES (?, ?, ?, ?)");
        $subject = "Inquiry: " . htmlspecialchars($product['name']);
        $full_message = "Quantity: $quantity units\n\nMessage: $message";
        $stmt->bind_param("iiss", $_SESSION['user_id'], $product['farmer_id'], $subject, $full_message);
        
        if ($stmt->execute()) {
            $success_message = 'Your inquiry has been sent successfully!';
        } else {
            $error_message = 'Error sending inquiry. Please try again.';
        }
    }
}
?>

<main>
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="color: var(--primary); margin-bottom: 2rem;">Contact Farmer</h1>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div style="background: white; padding: 2rem; border-radius: var(--radius); box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: 150px 1fr; gap: 1.5rem; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border);">
                <div style="background-color: var(--secondary); width: 150px; height: 150px; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; font-size: 3rem;">🥬</div>
                <div>
                    <h2 style="color: var(--primary); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Farmer: <strong><?php echo htmlspecialchars($product['farmer_name']); ?></strong></p>
                    <p style="color: #6b7280; margin-bottom: 1rem;">Available: <strong><?php echo $product['quantity']; ?> units</strong></p>
                    <p style="font-size: 1.5rem; color: var(--accent); font-weight: bold;">$<?php echo number_format($product['price'], 2); ?>/unit</p>
                </div>
            </div>

            <form method="POST" class="form-container" style="background: transparent; padding: 0; box-shadow: none; max-width: 100%;">
                <div class="form-group">
                    <label for="quantity">Quantity (units):</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" required style="border: 1px solid var(--border); padding: 0.75rem;">
                </div>

                <div class="form-group">
                    <label for="message">Your Message:</label>
                    <textarea id="message" name="message" placeholder="Tell the farmer more about your inquiry..." required style="border: 1px solid var(--border); padding: 0.75rem; min-height: 150px;"></textarea>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Send Inquiry</button>
                    <a href="/buyer/products.php" class="btn btn-secondary" style="flex: 1; text-align: center;">Back to Products</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
