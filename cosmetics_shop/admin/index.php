<?php

include '../includes/db.php';

if($_SESSION['role'] != 'admin'){
    die("Доступ заборонено");
}

$products = mysqli_query(
    $conn,
    "SELECT * FROM products"
);

?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">

<title>Адмін-панель</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<h2 class="admin-title">
    Адмін-панель
</h2>

<div class="admin-top-buttons">

    <a href="add_product.php" class="add-btn">
        + Додати товар
    </a>

    <a href="orders.php" class="admin-orders-btn">
        Замовлення
    </a>

</div>

<div class="admin-products">

<?php while($product = mysqli_fetch_assoc($products)){ ?>

    <div class="admin-card">

        <h3>
            <?php echo $product['name']; ?>
        </h3>

        <p>
            <?php echo $product['price']; ?> грн
        </p>
<a
    href="edit_product.php?id=<?php echo $product['id']; ?>"
    class="edit-btn"
>
    Редагувати
</a>
        <a
            href="delete_product.php?id=<?php echo $product['id']; ?>"
            class="delete-btn"
            onclick="return confirm('Видалити товар?')"
        >
            Видалити
        </a>

    </div>

<?php } ?>

</div>

</body>

</html>


