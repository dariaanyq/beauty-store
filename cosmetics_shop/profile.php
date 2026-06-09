<?php

session_start();
include 'includes/header.php';

?>

<div class="profile-card">

    <div class="profile-avatar">
        👤
    </div>

    <h2><?php echo $_SESSION['fullname']; ?></h2>

    <p class="profile-role">
        Роль: <?php echo $_SESSION['role']; ?>
    </p>

    <div class="profile-buttons">

        <?php if($_SESSION['role'] != 'admin'): ?>

<a href="favorites.php" class="profile-btn">
    ❤️ Обране
</a>

<?php endif; ?>

       <?php if($_SESSION['role'] != 'admin'): ?>

<a href="cart.php" class="profile-btn">
    🛒 Кошик
</a>

<?php endif; ?>

        <a href="logout.php" class="profile-btn logout-btn">
            🚪 Вийти
        </a>

    </div>

</div>

<?php

include 'includes/footer.php';

?>