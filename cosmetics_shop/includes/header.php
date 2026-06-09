<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

?>
<!DOCTYPE html>
<html lang="uk">

<head>

<meta charset="UTF-8">

<title>Beauty Store</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/cosmetics_shop/css/style.css">

</head>

<body>

<header>

    <h1 class="logo">Beauty Store</h1>

    <div class="top-bar">

        <div class="dropdown">

            <button class="catalog-btn">
                ☰ Каталог
            </button>

            <div class="dropdown-menu">

                <a href="catalog.php?category=face">
                    Догляд за обличчям
                </a>

                <a href="catalog.php?category=makeup">
                    Макіяж
                </a>

                <a href="catalog.php?category=hair">
                    Волосся
                </a>

                <a href="catalog.php?category=perfume">
                    Парфуми
                </a>

                <a href="catalog.php?category=body">
                    Догляд за тілом
                </a>
				<hr>

<a href="catalog.php?subcategory=Помади">💄 Помади</a>
<a href="catalog.php?subcategory=Туш">👁️ Туш для вій</a>
<a href="catalog.php?subcategory=Підводки">✏️ Підводки</a>
<a href="catalog.php?subcategory=Тіні">🎨 Тіні</a>
<a href="catalog.php?subcategory=Пудра">🌸 Пудра</a>
<a href="catalog.php?subcategory=Тональний крем">🧴 Тональний крем</a>
<a href="catalog.php?subcategory=Шампунь">🧴 Шампуні</a>
<a href="catalog.php?subcategory=Бальзам">✨ Бальзами</a>
<a href="catalog.php?subcategory=Маска для волосся">💆 Маски для волосся</a>
<a href="catalog.php?subcategory=Кондиціонер">🌿 Кондиціонери</a>
<a href="catalog.php?subcategory=Крем">🧴 Креми</a>
<a href="catalog.php?subcategory=Сироватка">💧 Сироватки</a>
<a href="catalog.php?subcategory=Маска для обличчя">🎭 Маски для обличчя</a>
<a href="catalog.php?subcategory=Тонік">🍃 Тоніки</a>
<a href="catalog.php?subcategory=Скраб">✨ Скраби</a>
<a href="catalog.php?subcategory=Олія для волосся">💧 Олія для волосся</a>
<a href="catalog.php?subcategory=Спрей для волосся">🌿 Спрей для волосся</a>
<a href="catalog.php?subcategory=Термозахист">🔥 Термозахист</a>

<a href="catalog.php?subcategory=Жіночі парфуми">🌸 Жіночі парфуми</a>
<a href="catalog.php?subcategory=Чоловічі парфуми">🖤 Чоловічі парфуми</a>
<a href="catalog.php?subcategory=Унісекс парфуми">✨ Унісекс парфуми</a>

<a href="catalog.php?subcategory=Гель для душу">🚿 Гель для душу</a>
<a href="catalog.php?subcategory=Лосьйон для тіла">🧴 Лосьйон для тіла</a>
<a href="catalog.php?subcategory=Скраб для тіла">🧂 Скраб для тіла</a>
<a href="catalog.php?subcategory=Крем для тіла">🤍 Крем для тіла</a>

            </div>

        </div>
<a href="/cosmetics_shop/index.php" class="home-btn">
    Головна
</a>
       <form action="catalog.php" method="GET" class="search-form">

    <input
        type="text"
        name="search"
        placeholder="Пошук товарів..."
    >

    <button type="submit" class="search-btn">
        🔍
    </button>

</form>

        <div class="header-icons">

        <?php if(isset($_SESSION['user_id'])): ?>

            <a href="profile.php">
                👤 <?php echo $_SESSION['fullname']; ?>
            </a>

            <?php if($_SESSION['role'] != 'admin'): ?>

<a href="cart.php">
    🛒 Кошик
</a>

<?php endif; ?>

            <?php if($_SESSION['role'] == 'admin'): ?>

                <a href="admin/index.php">
                    ⚙ Адмін-панель
                </a>

            <?php endif; ?>

        <?php else: ?>

            <a href="login.php">
                👤 Увійти
            </a>

            <a href="register.php">
                Реєстрація
            </a>

        <?php endif; ?>

        </div>

    </div>

</header>

<div class="container">