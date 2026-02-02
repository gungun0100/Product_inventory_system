<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: products.php?msg=deleted");
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<h2>Delete Product</h2>

<div class="card">
    <p>Are you sure you want to delete this product?</p>
    <table style="margin: 20px 0;">
        <tr><th>Name</th><td><?php echo htmlspecialchars($product['name']); ?></td></tr>
        <tr><th>Price</th><td>$<?php echo number_format($product['price'], 2); ?></td></tr>
        <tr><th>Quantity</th><td><?php echo $product['quantity']; ?></td></tr>
    </table>
    <form method="POST" action="">
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>

