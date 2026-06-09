<?php

include 'includes/db.php';
include 'includes/header.php';

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $products = mysqli_query(
        $conn,
        "SELECT * FROM products
        WHERE name LIKE '%$search%'
        OR description LIKE '%$search%'"
    );

}
elseif(isset($_GET['subcategory'])){

    $subcategory = mysqli_real_escape_string(
        $conn,
        $_GET['subcategory']
    );

    $products = mysqli_query(
        $conn,
        "SELECT * FROM products
        WHERE subcategory='$subcategory'"
    );

}
elseif(isset($_GET['category'])){

    $category = $_GET['category'];

    $products = mysqli_query(
        $conn,
        "SELECT * FROM products
        WHERE category='$category'"
    );

}
else{

    $products = mysqli_query(
        $conn,
        "SELECT * FROM products"
    );

}

?>

<div class="products-grid">

<?php while($product = mysqli_fetch_assoc($products)){ ?>

    <div class="product">

        <a
            href="product.php?id=<?php echo $product['id']; ?>"
            style="text-decoration:none;color:inherit;"
        >

            <img
                src="images/<?php echo $product['image']; ?>"
                alt="<?php echo $product['name']; ?>"
            >

            <h3>
                <?php echo $product['name']; ?>
            </h3>

            <p>
                <?php echo $product['description']; ?>
            </p>

            <?php if(!empty($product['sale_price']) && $product['sale_price'] > 0){ ?>

                <?php
                $discount = round(
                    (
                        ($product['price'] - $product['sale_price'])
                        / $product['price']
                    ) * 100
                );
                ?>

                <div class="sale-box">

                    <span class="discount-badge">
                        -<?php echo $discount; ?>%
                    </span>

                    <span class="old-price">
                        <?php echo $product['price']; ?> грн
                    </span>

                    <span style="color:dark;font-size:15px;font-weight:bold;">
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

<?php

include 'includes/footer.php';

?>