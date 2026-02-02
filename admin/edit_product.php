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

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors = [];

$name = $product['name'];
$category_id = $product['category_id'];
$price = $product['price'];
$quantity = $product['quantity'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';

    if ($name === '') $errors[] = "Name is required.";
    if ($category_id === '') $errors[] = "Category is required.";
    if ($price === '' || !is_numeric($price)) $errors[] = "Valid price is required.";
    if ($quantity === '' || !is_numeric($quantity)) $errors[] = "Valid quantity is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, category_id = ?, price = ?, quantity = ? WHERE id = ?");
        $stmt->execute([$name, $category_id, $price, $quantity, $id]);
        header("Location: products.php?msg=updated");
        exit;
    }
}
?>
<?php include '../includes/header.php'; ?>

<h2>Edit Product</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($price); ?>" required>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>" required>
        </div>
        <button type="submit" class="btn">Update Product</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>

