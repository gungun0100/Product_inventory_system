<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/database.php';

$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$low_stock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity <= 10")->fetchColumn();
$out_of_stock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity = 0")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>

<h2>Dashboard</h2>

<div class="card">
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_email']); ?></strong></p>
</div>

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin: 20px 0;">
    <div class="card" style="text-align: center;">
        <h3 style="font-size: 36px; color: #1e3a5f;"><?php echo $total_products; ?></h3>
        <p>Total Products</p>
    </div>
    <div class="card" style="text-align: center;">
        <h3 style="font-size: 36px; color: #1e3a5f;"><?php echo $total_categories; ?></h3>
        <p>Categories</p>
    </div>
    <div class="card" style="text-align: center;">
        <h3 style="font-size: 36px; color: #ffc107;"><?php echo $low_stock; ?></h3>
        <p>Low Stock</p>
    </div>
    <div class="card" style="text-align: center;">
        <h3 style="font-size: 36px; color: #dc3545;"><?php echo $out_of_stock; ?></h3>
        <p>Out of Stock</p>
    </div>
</div>

<div class="card">
    <h3>Quick Actions</h3>
    <div style="margin-top: 15px;">
        <a href="products.php" class="btn">View Products</a>
        <a href="add_product.php" class="btn">Add Product</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

