<?php

include 'includes/db.php';
include 'includes/header.php';

if($_SESSION['role'] == 'admin'){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$cart = mysqli_query(
    $conn,
    "SELECT cart.*,
    products.name,
    products.price,
    products.sale_price,
    products.image
    FROM cart
    JOIN products
    ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'"
);

$total = 0;

?>

<h2 class="admin-title">
    🛒 Кошик
</h2>

<div class="cart-container">

<?php while($item = mysqli_fetch_assoc($cart)){ ?>

<?php
$actual_price = (!empty($item['sale_price']) && $item['sale_price'] > 0)
    ? $item['sale_price']
    : $item['price'];

$total += $actual_price * $item['quantity'];
?>

<div class="cart-item">

    <img
        src="images/<?php echo $item['image']; ?>"
        class="cart-image"
    >

    <div class="cart-content">

        <h3>
            <?php echo $item['name']; ?>
        </h3>

        <?php if(!empty($item['sale_price']) && $item['sale_price'] > 0){ ?>

    <div class="sale-box">

        <span class="old-price">
            <?php echo $item['price']; ?> грн
        </span>

        <span class="new-price">
            <?php echo $item['sale_price']; ?> грн
        </span>

    </div>

<?php } else { ?>

    <p class="cart-price">
        <?php echo $item['price']; ?> грн
    </p>

<?php } ?>

        <div class="cart-qty">

            <a href="update_cart.php?id=<?php echo $item['id']; ?>&action=minus">
                −
            </a>

            <span>
                <?php echo $item['quantity']; ?>
            </span>

            <a href="update_cart.php?id=<?php echo $item['id']; ?>&action=plus">
                +
            </a>

        </div>

    </div>

    <div class="cart-right">

        <p class="cart-total">
            <?php echo $actual_price * $item['quantity']; ?> грн
        </p>

       <a
    href="remove_from_cart.php?id=<?php echo $item['id']; ?>"
    class="remove-cart"
>
    🗑️
</a>

    </div>

</div>

<?php } ?>

</div>

<div class="cart-summary">

    <h2>
        Разом: <?php echo $total; ?> грн
    </h2>

   <a href="checkout.php" class="order-btn">
    Оформити замовлення
</a>

</div>

<?php include 'includes/footer.php'; ?>
