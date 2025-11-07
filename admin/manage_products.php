<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

// Check if user is admin
if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

$success_message = '';
$error_message = '';

// Handle product approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $product_id = intval($_POST['product_id']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE products SET is_available = TRUE WHERE id = ?");
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    } else {
        $error_message = 'Invalid action.';
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $product_id);
        if ($stmt->execute()) {
            $success_message = 'Product ' . ($action === 'approve' ? 'approved' : 'rejected') . ' successfully.';
        } else {
            $error_message = 'Error processing product.';
        }
    }
}

// Get all products
$products_query = $conn->query("SELECT p.*, u.full_name FROM products p JOIN users u ON p.farmer_id = u.id ORDER BY p.created_at DESC");
$products = $products_query->fetch_all(MYSQLI_ASSOC);

// Get statistics
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$available_products = $conn->query("SELECT COUNT(*) as count FROM products WHERE is_available = TRUE")->fetch_assoc()['count'];
?>

<main>
    <div class="dashboard-container">
        <div class="sidebar" style="background-color: var(--primary); width: 250px;">
            <h3 style="color: white; padding: 0 1.5rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.2);">Admin Panel</h3>
            <ul class="sidebar-menu">
                <li><a href="/admin/dashboard.php" style="color: white;">Dashboard</a></li>
                <li><a href="/admin/users.php" style="color: white;">Manage Users</a></li>
                <li><a href="/admin/manage_products.php" style="color: white; background-color: rgba(0,0,0,0.2);">Manage Products</a></li>
                <li><a href="/logout.php" style="color: white;">Logout</a></li>
            </ul>
        </div>

        <div style="flex: 1; padding: 2rem;">
            <h1 style="color: var(--primary); margin-bottom: 1.5rem;">Manage Products</h1>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value"><?php echo $total_products; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Available</div>
                    <div class="stat-value"><?php echo $available_products; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pending Review</div>
                    <div class="stat-value"><?php echo $total_products - $available_products; ?></div>
                </div>
            </div>

            <div style="background: white; border-radius: var(--radius); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: var(--primary); color: white;">
                            <th style="padding: 1rem; text-align: left;">Product Name</th>
                            <th style="padding: 1rem; text-align: left;">Farmer</th>
                            <th style="padding: 1rem; text-align: left;">Category</th>
                            <th style="padding: 1rem; text-align: left;">Price</th>
                            <th style="padding: 1rem; text-align: left;">Quantity</th>
                            <th style="padding: 1rem; text-align: left;">Status</th>
                            <th style="padding: 1rem; text-align: left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 1rem;"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td style="padding: 1rem;"><?php echo htmlspecialchars($product['full_name']); ?></td>
                                <td style="padding: 1rem;"><?php echo htmlspecialchars($product['category']); ?></td>
                                <td style="padding: 1rem;">$<?php echo number_format($product['price'], 2); ?></td>
                                <td style="padding: 1rem;"><?php echo $product['quantity']; ?></td>
                                <td style="padding: 1rem;">
                                    <span class="message-status <?php echo $product['is_available'] ? 'status-replied' : 'status-new'; ?>" style="padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
                                        <?php echo $product['is_available'] ? 'Available' : 'Pending'; ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;">
                                    <?php if (!$product['is_available']): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" name="action" value="approve" class="btn btn-view" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Approve</button>
                                            <button type="submit" name="action" value="reject" class="btn btn-delete" style="padding: 0.5rem 1rem;">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" name="action" value="reject" class="btn btn-delete" style="padding: 0.5rem 1rem;">Remove</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (count($products) === 0): ?>
                <div class="alert alert-info" style="margin-top: 1rem;">No products found in the system.</div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
