<?php
$css_path = '/../assets/css/style.css';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'farmer') {
    header('Location: /login.php');
    exit;
}

$farmer_id = $_SESSION['user_id'];

// Mark as read if viewing
if (isset($_GET['mark_read'])) {
    $inquiry_id = intval($_GET['mark_read']);
    $update = $conn->prepare("UPDATE inquiries SET status = 'read' WHERE id = ? AND farmer_id = ?");
    $update->bind_param("ii", $inquiry_id, $farmer_id);
    $update->execute();
    $update->close();
    header('Location: /farmer/view_inquiries.php');
    exit;
}

// Get all inquiries for this farmer
$query = $conn->prepare("
    SELECT i.*, p.name as product_name, u.name as buyer_name, u.email as buyer_email
    FROM inquiries i
    JOIN products p ON i.product_id = p.id
    JOIN users u ON i.buyer_id = u.id
    WHERE i.farmer_id = ?
    ORDER BY i.created_at DESC
");
$query->bind_param("i", $farmer_id);
$query->execute();
$inquiries = $query->get_result();
?>

<main>
    <h1 style="color: var(--primary); margin-bottom: 2rem;">Buyer Inquiries</h1>

    <?php if ($inquiries->num_rows > 0): ?>
        <?php while ($inq = $inquiries->fetch_assoc()): ?>
            <div class="message-item">
                <div class="message-header">
                    <div>
                        <div class="message-from"><?php echo htmlspecialchars($inq['buyer_name']); ?></div>
                        <div style="color: #6b7280; font-size: 0.875rem;">
                            Product: <?php echo htmlspecialchars($inq['product_name']); ?> | Email: <?php echo htmlspecialchars($inq['buyer_email']); ?>
                        </div>
                    </div>
                    <span class="message-status status-<?php echo $inq['status']; ?>"><?php echo ucfirst($inq['status']); ?></span>
                </div>
                <p style="color: #374151; margin-bottom: 1rem;"><?php echo htmlspecialchars($inq['message']); ?></p>
                <small style="color: #9ca3af; display: block; margin-bottom: 1rem;">
                    <?php echo date('M d, Y H:i', strtotime($inq['created_at'])); ?>
                </small>
                <?php if ($inq['status'] !== 'read'): ?>
                    <a href="/farmer/view_inquiries.php?mark_read=<?php echo $inq['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Mark as Read</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No inquiries yet</div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
