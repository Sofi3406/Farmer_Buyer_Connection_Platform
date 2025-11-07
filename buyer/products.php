<?php
$css_path = '/../assets/css/style.css';
$js_path = '/../assets/js/script.js';
include '../includes/header.php';
include '../includes/db_connect.php';

if (!$_SESSION['user_id'] || $_SESSION['user_role'] !== 'buyer') {
    header('Location: /login.php');
    exit;
}

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT p.*, u.name as farmer_name FROM products p JOIN users u ON p.farmer_id = u.id WHERE 1=1";
$params = [];

if ($category) {
    $query .= " AND p.category = ?";
    $params[] = $category;
}

if ($search) {
    $query .= " AND p.name LIKE ?";
    $params[] = '%' . $search . '%';
}

$query .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($query);
if ($params) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get unique categories
$categories_query = $conn->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = [];
while ($row = $categories_query->fetch_assoc()) {
    $categories[] = $row['category'];
}
?>

<main>
    <h1 style="color: var(--primary); margin-bottom: 2rem;">Browse Products</h1>

    <div style="background: white; padding: 1.5rem; border-radius: var(--radius); margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
        <input type="text" id="searchInput" placeholder="Search products..." style="flex: 1; min-width: 200px; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius);">
        
        <select id="categoryFilter" style="padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius);">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($products->num_rows > 0): ?>
        <div class="products-grid">
            <?php while ($product = $products->fetch_assoc()): ?>
                <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                    <div class="product-image">🥕</div>
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                        <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-farmer">By: <?php echo htmlspecialchars($product['farmer_name']); ?></div>
                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="product-quantity">Available: <?php echo $product['quantity']; ?> units</div>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?>
                        </p>
                        <div class="product-actions">
                            <a href="/buyer/product_details.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No products found. Try adjusting your search or filters.</div>
    <?php endif; ?>
</main>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const search = this.value;
    const category = document.getElementById('categoryFilter').value;
    window.location.href = `/buyer/products.php?search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`;
});

document.getElementById('categoryFilter').addEventListener('change', function() {
    const search = document.getElementById('searchInput').value;
    const category = this.value;
    window.location.href = `/buyer/products.php?search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}`;
});
</script>

<?php include '../includes/footer.php'; ?>
