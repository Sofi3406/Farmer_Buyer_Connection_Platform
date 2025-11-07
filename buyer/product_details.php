<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'buyer') {
    header('Location: /login.php');
    exit;
}

$product_id = intval($_GET['id'] ?? 0);
$buyer_id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT p.*, u.name as farmer_name, u.email as farmer_email, u.phone as farmer_phone FROM products p JOIN users u ON p.farmer_id = u.id WHERE p.id = ?");
$query->bind_param("i", $product_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    header('Location: /buyer/products.php');
    exit;
}

$product = $result->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');

    if (!$message) {
        $error = 'Message cannot be empty';
    } else {
        $stmt = $conn->prepare("INSERT INTO inquiries (product_id, buyer_id, farmer_id, message) VALUES (?, ?, ?, ?)");
        $farmer_id = $product['farmer_id'];
        $stmt->bind_param("iiis", $product_id, $buyer_id, $farmer_id, $message);

        if ($stmt->execute()) {
            $success = 'Inquiry sent successfully! The farmer will respond soon.';
            $_POST = [];
        } else {
            $error = 'Failed to send inquiry.';
        }
        $stmt->close();
    }
}
?>

<main>
    <a href="/buyer/products.php" style="color: var(--primary); text-decoration: none; margin-bottom: 2rem; display: inline-block;">← Back to Products</a>

    <div style="background: white; padding: 2rem; border-radius: var(--radius); display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 2rem;">
        <div>
            <div style="background-color: var(--secondary); padding: 3rem; border-radius: var(--radius); font-size: 5rem; text-align: center; margin-bottom: 2rem;">🥕</div>
            <h1 style="color: var(--primary); margin-bottom: 1rem;"><?php echo htmlspecialchars($product['name']); ?></h1>
            <div style="background: var(--primary); color: white; padding: 1rem; border-radius: var(--radius); margin-bottom: 2rem;">
                <div style="font-size: 2.5rem; font-weight: bold;">$<?php echo number_format($product['price'], 2); ?></div>
                <div>per unit</div>
            </div>
            <p style="color: #374151; line-height: 1.8; margin-bottom: 2rem;"><?php echo htmlspecialchars($product['description']); ?></p>
            <div style="background: #f3f4f6; padding: 1.5rem; border-radius: var(--radius);">
                <div style="margin-bottom: 1rem;">
                    <strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?>
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong>Available:</strong> <?php echo $product['quantity']; ?> units
                </div>
                <div style="margin-bottom: 1rem;">
                    <strong>Posted:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
                </div>
            </div>
        </div>

        <div>
            <h2 style="color: var(--primary); margin-bottom: 2rem;">Farmer Information</h2>
            <div style="background: #f3f4f6; padding: 2rem; border-radius: var(--radius); margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($product['farmer_name']); ?></h3>
                <p style="margin-bottom: 0.5rem;"><strong>Email:</strong> <?php echo htmlspecialchars($product['farmer_email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($product['farmer_phone']); ?></p>
            </div>

            <h2 style="color: var(--primary); margin-bottom: 2rem;">Send Inquiry</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" class="form-container" style="box-shadow: none; padding: 0;">
                <div class="form-group">
                    <label>Your Message</label>
                    <textarea name="message" placeholder="e.g., How much quantity can you provide? When can you deliver?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Send Inquiry</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
