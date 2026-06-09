<?php

include '../includes/db.php';

if($_SESSION['role'] != 'admin'){
    die("Доступ заборонено");
}

$id = $_GET['id'];

$product = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE id=$id"
);

$product = mysqli_fetch_assoc($product);

if(isset($_POST['save'])){


    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $price = $_POST['price'];
$sale_price = $_POST['sale_price'];
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
$subcategory = mysqli_real_escape_string($conn, $_POST['subcategory']);
	$brand = mysqli_real_escape_string($conn, $_POST['brand']);

 mysqli_query(
    $conn,
   "UPDATE products SET
name='$name',
description='$description',
details='$details',
price='$price',
sale_price='$sale_price',
image='$image',
category='$category',
brand='$brand',
subcategory='$subcategory'
WHERE id=$id"
);
if(mysqli_error($conn)){
    die(mysqli_error($conn));
}

header("Location: edit_product.php?id=$id");
exit();

}
?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">

<title>Редагування товару</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-form">

<h2>Редагування товару</h2>

<form method="POST">

<input
type="text"
name="name"
value="<?php echo $product['name']; ?>"
required
>

<textarea name="description"><?php echo $product['description']; ?></textarea>

<textarea
name="details"
style="height:200px;"
><?php echo $product['details']; ?></textarea>

<input
type="number"
name="price"
value="<?php echo $product['price']; ?>"
required
>
<input
    type="number"
    step="0.01"
    name="sale_price"
    value="<?php echo $product['sale_price']; ?>"
    placeholder="Акційна ціна"
>

<input
type="text"
name="image"
value="<?php echo $product['image']; ?>"
>
<input
    type="text"
    name="brand"
    placeholder="Введіть бренд"
    value="<?php echo $product['brand']; ?>"
>
<select name="category">

<option value="face">Догляд за обличчям</option>
<option value="makeup">Макіяж</option>
<option value="hair">Волосся</option>
<option value="perfume">Парфуми</option>
<option value="body">Догляд за тілом</option>

</select>


<select name="subcategory">
<option value="Помади" <?php if($product['subcategory']=='Помади') echo 'selected'; ?>>Помади</option>
<option value="Туш" <?php if($product['subcategory']=='Туш') echo 'selected'; ?>>Туш для вій</option>
<option value="Підводки" <?php if($product['subcategory']=='Підводки') echo 'selected'; ?>>Підводки</option>
<option value="Тіні" <?php if($product['subcategory']=='Тіні') echo 'selected'; ?>>Тіні</option>
<option value="Пудра" <?php if($product['subcategory']=='Пудра') echo 'selected'; ?>>Пудра</option>
<option value="Тональний крем" <?php if($product['subcategory']=='Тональний крем') echo 'selected'; ?>>Тональний крем</option>
<option value="Рум'яна" <?php if($product['subcategory']=="Рум'яна") echo 'selected'; ?>>Рум'яна</option>
<option value="Крем" <?php if($product['subcategory']=='Крем') echo 'selected'; ?>>Крем</option>
<option value="Сироватка" <?php if($product['subcategory']=='Сироватка') echo 'selected'; ?>>Сироватка</option>
<option value="Маска для обличчя" <?php if($product['subcategory']=='Маска для обличчя') echo 'selected'; ?>>Маска для обличчя</option>
<option value="Пінка для вмивання" <?php if($product['subcategory']=='Пінка для вмивання') echo 'selected'; ?>>Пінка для вмивання</option>
<option value="Шампунь" <?php if($product['subcategory']=='Шампунь') echo 'selected'; ?>>
    Шампунь для волосся
</option>
<option value="Бальзам" <?php if($product['subcategory']=='Бальзам') echo 'selected'; ?>>Бальзам</option>
<option value="Кондиціонер" <?php if($product['subcategory']=='Кондиціонер') echo 'selected'; ?>>Кондиціонер</option>
<option value="Маска для волосся" <?php if($product['subcategory']=='Маска для волосся') echo 'selected'; ?>>Маска для волосся</option>
<option value="Олія для волосся" <?php if($product['subcategory']=='Олія для волосся') echo 'selected'; ?>>Олія для волосся</option>
<option value="Спрей для волосся" <?php if($product['subcategory']=='Спрей для волосся') echo 'selected'; ?>>Спрей для волосся</option>
<option value="Термозахист" <?php if($product['subcategory']=='Термозахист') echo 'selected'; ?>>Термозахист</option>
<option value="Жіночі парфуми" <?php if($product['subcategory']=='Жіночі парфуми') echo 'selected'; ?>>Жіночі парфуми</option>
<option value="Чоловічі парфуми" <?php if($product['subcategory']=='Чоловічі парфуми') echo 'selected'; ?>>Чоловічі парфуми</option>
<option value="Унісекс парфуми" <?php if($product['subcategory']=='Унісекс парфуми') echo 'selected'; ?>>Унісекс парфуми</option>
<option value="Гель для душу" <?php if($product['subcategory']=='Гель для душу') echo 'selected'; ?>>Гель для душу</option>
<option value="Лосьйон для тіла" <?php if($product['subcategory']=='Лосьйон для тіла') echo 'selected'; ?>>Лосьйон для тіла</option>
<option value="Скраб для тіла" <?php if($product['subcategory']=='Скраб для тіла') echo 'selected'; ?>>Скраб для тіла</option>
<option value="Крем для тіла" <?php if($product['subcategory']=='Крем для тіла') echo 'selected'; ?>>Крем для тіла</option>

</select>

<button type="submit" name="save">
Зберегти зміни
</button>

</form>

</div>

</body>
</html>

