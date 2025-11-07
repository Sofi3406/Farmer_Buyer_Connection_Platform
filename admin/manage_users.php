<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

// Get all users
$query = "SELECT * FROM users ORDER BY created_at DESC";
$users = $conn->query($query);
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    <h1 style="color: var(--primary); margin-bottom: 2rem;">Manage Users</h1>

    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: var(--radius); box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <thead>
            <tr style="background-color: var(--primary); color: white;">
                <th style="padding: 1rem; text-align: left;">Name</th>
                <th style="padding: 1rem; text-align: left;">Email</th>
                <th style="padding: 1rem; text-align: left;">Phone</th>
                <th style="padding: 1rem; text-align: left;">Role</th>
                <th style="padding: 1rem; text-align: left;">Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $users->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($user['name']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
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
