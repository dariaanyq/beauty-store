<?php

include '../includes/db.php';
include '../includes/header.php';

$orders = mysqli_query(
    $conn,
    "SELECT * FROM orders
    ORDER BY id DESC"
);

?>

<h1 class="admin-title">
📦 Замовлення
</h1>

<?php while($order = mysqli_fetch_assoc($orders)){ ?>

<div class="order-card">

<h3>
Замовлення №<?php echo $order['id']; ?>
</h3>

<p>
<b>ПІБ:</b>
<?php echo $order['fullname']; ?>
</p>

<p>
<b>Телефон:</b>
<?php echo $order['phone']; ?>
</p>

<p>
<b>Місто:</b>
<?php echo $order['city']; ?>
</p>

<p>
<b>Адреса:</b>
<?php echo $order['address']; ?>
</p>

<p>
<b>Сума:</b>
<?php echo $order['total']; ?> грн
</p>

<h4>Товари:</h4>
<a
    href="delete_order.php?id=<?php echo $order['id']; ?>"
    class="delete-order-btn"
    onclick="return confirm('Видалити це замовлення?')"
>
    🗑️ Видалити замовлення
</a>
<?php

$items = mysqli_query(
    $conn,
    "SELECT * FROM order_items
    WHERE order_id='{$order['id']}'"
);

while($item = mysqli_fetch_assoc($items)){

echo "
<p>
{$item['product_name']}
 × {$item['quantity']}
 — {$item['price']} грн
</p>
";

}

?>

<hr>

</div>

<?php } ?>

<?php include '../includes/footer.php'; ?>