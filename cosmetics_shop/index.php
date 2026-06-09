<?php

include 'includes/db.php';
include 'includes/header.php';

?>

<h2>Ласкаво просимо в Beauty Store</h2>

<div class="slider">

    <div class="slide active">
        <img src="images/banner1.jpg">
    </div>

    <div class="slide">
        <img src="images/banner2.jpg">
    </div>

    <div class="slide">
        <img src="images/banner3.jpg">
    </div>

    <button class="prev" onclick="prevSlide()">‹</button>
    <button class="next" onclick="nextSlide()">›</button>

</div>

<h2 class="section-title">
    🔥 Акційні товари
</h2>

<div class="products-grid">

<?php

$sale_products = mysqli_query(
    $conn,
    "SELECT * FROM products
    WHERE sale_price IS NOT NULL
    AND sale_price > 0"
);

while($product = mysqli_fetch_assoc($sale_products)){
?>

<div class="product">

    <a
        href="product.php?id=<?php echo $product['id']; ?>"
        style="text-decoration:none;color:inherit;"
    >

        <img src="images/<?php echo $product['image']; ?>">

        <h3>
            <?php echo $product['name']; ?>
        </h3>

        <p>
            <?php echo $product['description']; ?>
        </p>

        <div class="sale-price-box">

            <span class="old-price">
                <?php echo $product['price']; ?> грн
            </span>

            <span class="new-price">
                <?php echo $product['sale_price']; ?> грн
            </span>

        </div>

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

<script>

let currentSlide = 0;

const slides = document.querySelectorAll('.slide');

function showSlide(index){

    slides.forEach(slide=>{
        slide.classList.remove('active');
    });

    slides[index].classList.add('active');
}

function nextSlide(){

    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide = 0;
    }

    showSlide(currentSlide);
}

function prevSlide(){

    currentSlide--;

    if(currentSlide < 0){
        currentSlide = slides.length - 1;
    }

    showSlide(currentSlide);
}

setInterval(nextSlide,5000);

</script>

<?php include 'includes/footer.php'; ?>