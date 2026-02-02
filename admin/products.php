<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/database.php';

$name = $_GET['name'] ?? '';
$category_id = $_GET['category_id'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($name !== '') {
    $sql .= " AND p.name LIKE ?";
    $params[] = "%$name%";
}
if ($category_id !== '') {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
}
if ($min_price !== '') {
    $sql .= " AND p.price >= ?";
    $params[] = $min_price;
}
if ($max_price !== '') {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php include '../includes/header.php'; ?>

<h2>Products</h2>

<?php if ($msg === 'added'): ?>
    <div class="alert alert-success">Product added successfully.</div>
<?php elseif ($msg === 'updated'): ?>
    <div class="alert alert-success">Product updated successfully.</div>
<?php elseif ($msg === 'deleted'): ?>
    <div class="alert alert-success">Product deleted successfully.</div>
<?php endif; ?>

<div class="card">
    <h3>Search & Filter</h3>
    <form method="GET" action="">
        <div class="form-row">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Search...">
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Min Price</label>
                <input type="number" step="0.01" name="min_price" value="<?php echo htmlspecialchars($min_price); ?>">
            </div>
            <div class="form-group">
                <label>Max Price</label>
                <input type="number" step="0.01" name="max_price" value="<?php echo htmlspecialchars($max_price); ?>">
            </div>
        </div>
        <button type="submit" class="btn">Search</button>
        <a href="products.php" class="btn btn-secondary">Reset</a>
        <a href="add_product.php" class="btn" style="float: right;">+ Add Product</a>
    </form>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="8" style="text-align: center;">No products found.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <?php
                    if ($p['quantity'] == 0) {
                        $status = '<span class="badge badge-danger">Out of Stock</span>';
                    } elseif ($p['quantity'] <= 10) {
                        $status = '<span class="badge badge-warning">Low Stock</span>';
                    } else {
                        $status = '<span class="badge badge-success">In Stock</span>';
                    }
                    ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                        <td>$<?php echo number_format($p['price'], 2); ?></td>
                        <td><?php echo $p['quantity']; ?></td>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $p['created_at']; ?></td>
                        <td class="actions">
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="delete">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

