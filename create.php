<?php

require_once 'config.php';
require_once 'categories.php';

$categories = getCategories();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $category_id = $_POST['category_id'] ?? '';

    if (
        $name === '' ||
        $price === '' ||
        $quantity === '' ||
        $category_id === ''
    ) {
        $error = 'Please complete all required fields.';
    } else {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO products
                (
                    name,
                    description,
                    price,
                    quantity,
                    category_id
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $description,
                $price,
                $quantity,
                $category_id
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            $error = 'Unable to save product: ' . $e->getMessage();
        }
    }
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

    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <h1>Add Product</h1>

    <?php if ($error !== ''): ?>

        <p style="color: red;">
            <?= htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <?php if (empty($categories)): ?>

        <p style="color: red;">
            Unable to load categories from the Microservice API.
        </p>

    <?php endif; ?>

    <form method="POST">

        <label>
            Product Name:
        </label>

        <br>

        <input
            type="text"
            name="name"
            required
        >

        <br><br>

        <label>
            Description:
        </label>

        <br>

        <textarea
            name="description"
            rows="4"
            cols="40"
        ></textarea>

        <br><br>

        <label>
            Price:
        </label>

        <br>

        <input
            type="number"
            name="price"
            step="0.01"
            min="0"
            required
        >

        <br><br>

        <label>
            Quantity:
        </label>

        <br>

        <input
            type="number"
            name="quantity"
            min="0"
            required
        >

        <br><br>

        <label>
            Category:
        </label>

        <br>

        <select
            name="category_id"
            required
        >

            <option value="">
                -- Select Category --
            </option>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?= htmlspecialchars($category['id']); ?>"
                >
                    <?= htmlspecialchars($category['name']); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">
            Save Product
        </button>

    </form>

    <br>

    <a href="index.php">
        Back to Product List
    </a>

</body>

</html>