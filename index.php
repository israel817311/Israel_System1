<?php

require_once 'config.php';
require_once 'categories.php';

// Get all products from System 1 database
$stmt = $pdo->query("
    SELECT *
    FROM products
    ORDER BY id DESC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories from System 2 Microservice API
$categories = getCategories();

// Convert category list into:
// category_id => category_name
$categoryMap = [];

foreach ($categories as $category) {
    $categoryMap[$category['id']] = $category['name'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Product Inventory System</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <h1>Product Inventory System</h1>

    <p>
        Main CRUD Application - System 1
    </p>

    <a href="create.php">
        Add New Product
    </a>

    <br><br>

    <table
        border="1"
        cellpadding="10"
        cellspacing="0"
    >

        <thead>

            <tr>

                <th>ID</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Category</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

            <?php if (empty($products)): ?>

                <tr>

                    <td colspan="7">
                        No products found.
                    </td>

                </tr>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($product['id']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['description']); ?>
                        </td>

                        <td>
                            ₱<?= number_format($product['price'], 2); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($product['quantity']); ?>
                        </td>

                        <td>

                            <?php

                            $categoryId = $product['category_id'];

                            echo htmlspecialchars(
                                $categoryMap[$categoryId]
                                ?? 'Unknown Category'
                            );

                            ?>

                        </td>

                        <td>

                            <a
                                href="edit.php?id=<?= $product['id']; ?>"
                            >
                                Edit
                            </a>

                            |

                            <a
                                href="delete.php?id=<?= $product['id']; ?>"
                                onclick="return confirm('Are you sure you want to delete this product?');"
                            >
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</body>

</html>