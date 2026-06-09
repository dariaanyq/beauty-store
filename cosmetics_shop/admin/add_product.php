<?php

include '../includes/db.php';

if($_SESSION['role'] != 'admin'){
    die("Доступ заборонено");
}

if(isset($_POST['add'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$details = mysqli_real_escape_string($conn, $_POST['details']);
$image = mysqli_real_escape_string($conn, $_POST['image']);

$price = $_POST['price'];
$sale_price = $_POST['sale_price'];
$brand = mysqli_real_escape_string($conn,$_POST['brand']);

$category = $_POST['category'];
$subcategory = $_POST['subcategory'];

    mysqli_query(
    $conn,
    "INSERT INTO products
    (name,description,details,price,sale_price,image,brand,category,subcategory)
    VALUES
    (
'$name',
'$description',
'$details',
'$price',
'$sale_price',
'$image',
'$brand',
'$category',
'$subcategory'
)"
);

   if(mysqli_error($conn)){
    die(mysqli_error($conn));
}
}
?>

<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">

<title>Додати товар</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-form">

    <h2>Додати товар</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Назва товару"
            required
        >

        <textarea
            name="description"
            placeholder="Короткий опис"
        ></textarea>

        <textarea
            name="details"
            placeholder="Повний опис, склад, спосіб використання, об'єм, особливості..."
            style="height:200px;"
        ></textarea>

        <input
            type="number"
            name="price"
            placeholder="Ціна"
            required
        >
		<input
    type="number"
    step="0.01"
    name="sale_price"
    placeholder="Акційна ціна"
>

        <input
            type="text"
            name="image"
            placeholder="Назва фото (наприклад cream.jpg)"
        >
<input
    type="text"
    name="brand"
    placeholder="Бренд"
>
        <select name="category">

            <option value="face">Догляд за обличчям</option>
            <option value="makeup">Макіяж</option>
            <option value="hair">Волосся</option>
            <option value="perfume">Парфуми</option>
            <option value="body">Догляд за тілом</option>

        </select>


<select name="subcategory">

    <option value="Помади">Помади</option>
    <option value="Туш">Туш для вій</option>
    <option value="Підводки">Підводки</option>
    <option value="Тіні">Тіні</option>
    <option value="Пудра">Пудра</option>
    <option value="Тональний крем">Тональний крем</option>
    <option value="Рум'яна">Рум'яна</option>
    <option value="Блиск для губ">Блиск для губ</option>
    <option value="Крем">Крем</option>
    <option value="Сироватка">Сироватка</option>
    <option value="Маска для обличчя">Маска для обличчя</option>
    <option value="Пінка для вмивання">Пінка для вмивання</option>
    <option value="Тонік">Тонік</option>
    <option value="Скраб">Скраб</option>
    <option value="Шампунь">Шампунь</option>
    <option value="Бальзам">Бальзам</option>
    <option value="Кондиціонер">Кондиціонер</option>
    <option value="Маска для волосся">Маска для волосся</option>
    <option value="Олія для волосся">Олія для волосся</option>
    <option value="Спрей для волосся">Спрей для волосся</option>
    <option value="Термозахист">Термозахист</option>
    <option value="Жіночі парфуми">Жіночі парфуми</option>
    <option value="Чоловічі парфуми">Чоловічі парфуми</option>
    <option value="Унісекс парфуми">Унісекс парфуми</option>
    <option value="Гель для душу">Гель для душу</option>
    <option value="Лосьйон для тіла">Лосьйон для тіла</option>
    <option value="Скраб для тіла">Скраб для тіла</option>
    <option value="Крем для тіла">Крем для тіла</option>

</select>

</select>

        <button type="submit" name="add">
            Додати товар
        </button>

    </form>

</div>

</body>

</html>

