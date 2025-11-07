<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

// Get platform statistics
$user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$farmer_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'farmer'")->fetch_assoc()['count'];
$buyer_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'buyer'")->fetch_assoc()['count'];
$product_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$inquiry_count = $conn->query("SELECT COUNT(*) as count FROM inquiries")->fetch_assoc()['count'];

// Get recent users
$recent_users = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5");
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    <h1 style="color: var(--primary); margin-bottom: 2rem;">Admin Dashboard</h1>

    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-value"><?php echo $user_count; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Farmers</div>
            <div class="stat-value"><?php echo $farmer_count; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Buyers</div>
            <div class="stat-value"><?php echo $buyer_count; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Products Listed</div>
            <div class="stat-value"><?php echo $product_count; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Inquiries</div>
            <div class="stat-value"><?php echo $inquiry_count; ?></div>
        </div>
    </div>

    <h2 style="color: var(--primary); margin: 2rem 0 1rem;">Recent Users</h2>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: var(--radius); box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: var(--primary); color: white;">
                <th style="padding: 1rem; text-align: left;">Name</th>
                <th style="padding: 1rem; text-align: left;">Email</th>
                <th style="padding: 1rem; text-align: left;">Role</th>
                <th style="padding: 1rem; text-align: left;">Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $recent_users->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($user['name']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td style="padding: 1rem;">
                        <span style="background-color: var(--secondary); color: white; padding: 0.4rem 0.8rem; border-radius: 5px; font-size: 0.875rem; font-weight: 600;">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </td>
                    <td style="padding: 1rem; color: #6b7280;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>
