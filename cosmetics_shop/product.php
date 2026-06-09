<?php

include 'includes/db.php';
include 'includes/header.php';

$id = $_GET['id'];

$product = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE id=$id"
);

$product = mysqli_fetch_assoc($product);
$isFavorite = false;

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

    $checkFavorite = mysqli_query(
        $conn,
        "SELECT * FROM favorites
        WHERE user_id='$user_id'
        AND product_id='$id'"
    );

    if(mysqli_num_rows($checkFavorite) > 0){
        $isFavorite = true;
    }
}
if(isset($_POST['add_review'])){

    $user_name = $_SESSION['fullname'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];

    mysqli_query(
        $conn,
        "INSERT INTO reviews(product_id,user_name,review,rating)
        VALUES('$id','$user_name','$review','$rating')"
    );

    header("Location: product.php?id=$id");
    exit();
}

$reviews = mysqli_query(
    $conn,
    "SELECT * FROM reviews
    WHERE product_id='$id'
    ORDER BY created_at DESC"
);

?>

<div class="product-page">

    <img
        src="images/<?php echo $product['image']; ?>"
        class="product-page-image"
    >

    <div class="product-info">

        <h2>
            <?php echo $product['name']; ?>
        </h2>
<p class="subcategory">
    <?php echo $product['subcategory']; ?>
</p>
        <p>
            <?php echo $product['description']; ?>
        </p>

        <?php if(!empty($product['sale_price']) && $product['sale_price'] > 0){ ?>

    <h3>
        <br>
<?php
$discount = round(
    (($product['price'] - $product['sale_price']) / $product['price']) * 100
);
?>
        <div class="sale-box">

    <span class="discount-badge">
        -<?php echo $discount; ?>%
    </span>

    <span class="old-price">
        <?php echo $product['price']; ?> грн
    </span>

    <span class="new-price">
        <?php echo $product['sale_price']; ?> грн
    </span>

</div>

    </h3>

<?php } else { ?>

    <h3>
        <?php echo $product['price']; ?> грн
    </h3>

<?php } ?>

        <div class="quantity-row">

            <div class="quantity-box">

                <button type="button" onclick="minusQty()" class="qty-btn">
                    −
                </button>

                <input
                    type="text"
                    id="qty"
                    value="1"
                    readonly
                >

                <button type="button" onclick="plusQty()" class="qty-btn">
                    +
                </button>

            </div>

    <a
    href="add_favorite.php?id=<?php echo $product['id']; ?>"
    class="favorite-heart"
>
    <?php echo $isFavorite ? '❤️' : '♡'; ?>
</a>
        </div>

<a
    href="add_to_cart.php?id=<?php echo $product['id']; ?>"
    class="buy-btn"
>
    🛒 Додати в кошик
</a>


    </div>

</div>

<div class="product-details">
    <h2>Опис товару</h2>
    <div class="details-text">
        <?php
        if(isset($product['details']) && !empty($product['details'])){
            echo nl2br($product['details']);
        } else {
            echo "Опис для цього товару поки не додано.";
        }
        ?>

    </div>

</div>

<div class="reviews-section">

    <h2>⭐ Відгуки</h2>


<form method="POST" class="review-form">

    <div class="rating-box">

        <input
            type="hidden"
            name="rating"
            id="rating"
            value="5"
        >

        <span class="star" onclick="setRating(1)">☆</span>
        <span class="star" onclick="setRating(2)">☆</span>
        <span class="star" onclick="setRating(3)">☆</span>
        <span class="star" onclick="setRating(4)">☆</span>
        <span class="star" onclick="setRating(5)">☆</span>

    </div>

    <textarea
        name="review"
        placeholder="Напишіть відгук..."
        required
    ></textarea>


        <button type="submit" name="add_review">
            Надіслати відгук
        </button>

    </form>

    <?php while($row = mysqli_fetch_assoc($reviews)){ ?>

        <div class="review-card">

            <h4>
                <?php echo $row['user_name']; ?>
            </h4>
<div class="review-stars">
<?php
for($i=1; $i<=5; $i++){

    if($i <= $row['rating']){
        echo "⭐";
    }else{
        echo "☆";
    }

}
?>
</div>
            <p>
                <?php echo nl2br($row['review']); ?>
            </p>

        </div>

    <?php } ?>

</div>

<script>

function setRating(rating){

    document.getElementById("rating").value = rating;

    let stars =
        document.querySelectorAll(".star");

    stars.forEach((star,index)=>{

        if(index < rating){
            star.innerHTML = "★";
        }else{
            star.innerHTML = "☆";
        }

    });

}

setRating(5);

</script>

<?php include 'includes/footer.php'; ?>



