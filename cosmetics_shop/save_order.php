<?php

include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$city = mysqli_real_escape_string($conn,$_POST['city']);
$address = mysqli_real_escape_string($conn,$_POST['address']);

$cart = mysqli_query(
    $conn,
    "SELECT
    cart.*,
    products.id as product_id,
    products.name,
    products.price,
    products.sale_price
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'"
);
if(mysqli_error($conn)){
    die(mysqli_error($conn));
}

$total = 0;

while($item = mysqli_fetch_assoc($cart)){

    $price = $item['sale_price'] > 0
        ? $item['sale_price']
        : $item['price'];

    $total += $price * $item['quantity'];
}

mysqli_query(
    $conn,
    "INSERT INTO orders(
    user_id,
    fullname,
    phone,
    city,
    address,
    total
    )
    VALUES(
    '$user_id',
    '$fullname',
    '$phone',
    '$city',
    '$address',
    '$total'
    )"
);
if(mysqli_error($conn)){
    die(mysqli_error($conn));
}

$order_id = mysqli_insert_id($conn);

$cart = mysqli_query(
    $conn,
    "SELECT
    cart.*,
    products.id as product_id,
    products.name,
    products.price,
    products.sale_price
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'"
);

while($item = mysqli_fetch_assoc($cart)){
    $price = $item['sale_price'] > 0
        ? $item['sale_price']
        : $item['price'];

    mysqli_query(
        $conn,
        "INSERT INTO order_items(
        order_id,
        product_id,
        product_name,
        price,
        quantity
        )
        VALUES(
        '$order_id',
        '{$item['product_id']}',
        '{$item['name']}',
        '$price',
        '{$item['quantity']}'
        )"
    );
	if(mysqli_error($conn)){
    die("Помилка order_items: ".mysqli_error($conn));
}
}
mysqli_query(
    $conn,
    "DELETE FROM cart
    WHERE user_id='$user_id'"
);

header("Location:index.php");
exit();