<?php

include 'includes/db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$favorites = mysqli_query(
    $conn,
    "SELECT products.*
    FROM favorites
    JOIN products
    ON favorites.product_id = products.id
    WHERE favorites.user_id='$user_id'"
);

?>

<h2 style="margin:30px 0;">
    ❤️ Обране
</h2>

<div class="products-grid favorites-grid">

<?php while($product = mysqli_fetch_assoc($favorites)){ ?>

<div class="product">

    <a
        href="product.php?id=<?php echo $product['id']; ?>"
        style="text-decoration:none;color:inherit;"
    >

        <img
            src="images/<?php echo $product['image']; ?>"
            alt=""
        >

        <h3>
            <?php echo $product['name']; ?>
        </h3>

        <p>
            <?php echo $product['description']; ?>
        </p>

        <?php if(!empty($product['sale_price']) && $product['sale_price'] > 0){ ?>

    <div class="sale-box">

        <span class="old-price">
            <?php echo $product['price']; ?> грн
        </span>

        <span class="new-price">
            <?php echo $product['sale_price']; ?> грн
        </span>

    </div>

<?php } else { ?>

    <h4>
        <?php echo $product['price']; ?> грн
    </h4>

<?php } ?>
    </a>

    <a
        href="add_to_cart.php?id=<?php echo $product['id']; ?>"
        class="card-cart-btn"
    >
        🛒 До кошика
    </a>

</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>