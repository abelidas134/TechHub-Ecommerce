<?php
require_once "inventory_functions.php";

$message = $_SESSION["inventory_message"] ?? "";
$error = $_SESSION["inventory_error"] ?? "";
unset($_SESSION["inventory_message"], $_SESSION["inventory_error"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $action = $_POST["action"] ?? "";

        switch ($action) {
            case "add_product":
                $image = $_FILES["image"] ?? null;
                $id = addProduct($_POST["name"] ?? "", $_POST["description"] ?? "", $_POST["price"] ?? "", $_POST["category_id"] ?? "", $image, $_POST["stock_quantity"] ?? "");
                $message = "Product added successfully. Product ID: " . $id;
                break;
            case "edit_product":
                $image = $_FILES["image"] ?? null;
                $updated = editProduct($_POST["product_id"] ?? 0, $_POST["name"] ?? "", $_POST["description"] ?? "", $_POST["price"] ?? "", $_POST["category_id"] ?? "", $_POST["stock_quantity"] ?? "", $image);
                $message = $updated ? "Product information updated." : "Product not found.";
                break;
            case "delete_product":
                $deleted = deleteProduct($_POST["product_id"] ?? 0);
                $message = $deleted ? "Product deleted." : "Product not found.";
                break;
            case "update_price":
                $updated = updateProductPrice($_POST["product_id"] ?? 0, $_POST["new_price"] ?? "");
                $message = $updated ? "Product price updated." : "Product not found.";
                break;
            case "add_category":
                $id = addCategory($_POST["category_name"] ?? "");
                $message = "Category added. Category ID: " . $id;
                break;
            case "edit_category":
                $updated = editCategory($_POST["category_id"] ?? 0, $_POST["new_category_name"] ?? "");
                $message = $updated ? "Category updated." : "Category not found.";
                break;
            case "delete_category":
                $deleted = deleteCategory($_POST["category_id"] ?? 0);
                $message = $deleted ? "Category deleted." : "Category could not be deleted.";
                break;
            case "update_stock":
                $updated = updateStockQuantity($_POST["product_id"] ?? 0, $_POST["new_quantity"] ?? "");
                $message = $updated ? "Stock quantity updated." : "Product not found.";
                break;
            case "update_availability":
                $updated = updateStockAvailability($_POST["product_id"] ?? 0, $_POST["is_available"] ?? "0");
                $message = $updated ? "Stock availability updated." : "Product not found.";
                break;
            default:
                $error = "Unknown action.";
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }

    $_SESSION["inventory_message"] = $message;
    $_SESSION["inventory_error"] = $error;
    $redirect = "inventory_admin.php";
    if (isset($_GET["threshold"]) && is_numeric($_GET["threshold"])) {
        $redirect .= "?threshold=" . rawurlencode((string) max(0, (int) $_GET["threshold"]));
    }
    header("Location: " . $redirect);
    exit;
}

$products = getAllProducts();
$categories = getAllCategories();
$lowStockThreshold = isset($_GET["threshold"]) && is_numeric($_GET["threshold"]) ? max(0, (int) $_GET["threshold"]) : 5;
$lowStockProducts = getLowStockProducts($lowStockThreshold);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Admin | TechHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="../../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock Admin</a>
        <div>
            <a href="../../admin_dashboard/index.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
            <a href="../../public_catalog/index.php" class="btn btn-outline-light btn-sm me-2">View Store</a>
            <a href="../../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
		</div>
	</header>

    <div class="container pb-5">
        <h2 class="mb-4 fw-bold">Inventory & Product Management</h2>

        <?php if ($message !== ""): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="card-oc p-4">
                    <h4 class="mb-3">Add New Product</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add_product">
                        <div class="mb-2">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label">Price (₱)</label>
                                <input type="number" name="price" class="form-control" min="0" step="0.01" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Stock</label>
                                <input type="number" name="stock_quantity" class="form-control" min="0" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category["id"]) ?>"><?= e($category["name"]) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Product</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-oc p-4 mb-4">
                    <h4 class="mb-3">Low-Stock Monitoring</h4>
                    <form method="GET" class="d-flex align-items-center gap-2 mb-3">
                        <label class="form-label mb-0 text-nowrap">Threshold:</label>
                        <input type="number" name="threshold" class="form-control form-control-sm" style="width:80px" value="<?= e($lowStockThreshold) ?>">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Check</button>
                    </form>
                    <?php if (empty($lowStockProducts)): ?>
                        <p class="text-muted mb-0">No products at or below this threshold.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($lowStockProducts as $lsp): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= e($lsp["name"]) ?>
                                    <span class="badge bg-danger rounded-pill"><?= e($lsp["stock_quantity"]) ?> left</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="card-oc p-4">
                    <h4 class="mb-3">Manage Categories</h4>
                    <form method="POST" class="d-flex gap-2 mb-3">
                        <input type="hidden" name="action" value="add_category">
                        <input type="text" name="category_name" class="form-control" placeholder="New category name" required>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </form>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($categories as $cat): ?>
                            <div class="border rounded p-2 d-flex align-items-center gap-2 bg-white">
                                <span><?= e($cat["name"]) ?></span>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="delete_category">
                                    <input type="hidden" name="category_id" value="<?= e($cat["id"]) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="bi bi-x-circle"></i></button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-oc p-4">
            <h4 class="mb-4">Product List</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= e($p["name"]) ?></strong><br>
                                    <small class="text-muted">ID: <?= e($p["id"]) ?></small>
                                </td>
                                <td>₱<?= number_format((float)$p["price"], 2) ?></td>
                                <td><?= e($p["stock"]) ?></td>
                                <td>
                                    <span class="badge <?= $p["visible"] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= $p["visible"] ? 'Visible' : 'Hidden' ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">Edit</button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="product_id" value="<?= e($p["id"]) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Product</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="edit_product">
                                                <input type="hidden" name="product_id" value="<?= e($p["id"]) ?>">
                                                <div class="mb-2">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" name="name" class="form-control" value="<?= e($p["name"]) ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Price</label>
                                                    <input type="number" name="price" class="form-control" value="<?= e($p["price"]) ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label">Stock</label>
                                                    <input type="number" name="stock_quantity" class="form-control" value="<?= e($p["stock"]) ?>" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>