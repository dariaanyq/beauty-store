<?php

include 'includes/db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$cart = mysqli_query(
    $conn,
    "SELECT cart.*, products.*
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'"
);

$total = 0;

while($item = mysqli_fetch_assoc($cart)){

    $price = $item['sale_price'] > 0
        ? $item['sale_price']
        : $item['price'];

    $total += $price * $item['quantity'];
}

?>

<div class="admin-form">

<h2>Оформлення замовлення</h2>

<form method="POST" action="save_order.php">

<input
type="text"
name="fullname"
placeholder="ПІБ"
required
>

<input
type="text"
name="phone"
placeholder="Телефон"
required
>

<input
type="text"
name="city"
placeholder="Місто"
required
>

<textarea
name="address"
placeholder="Адреса"
required
></textarea>

<h3>До сплати: <?php echo $total; ?> грн</h3>

<button type="submit">
Оформити замовлення
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>