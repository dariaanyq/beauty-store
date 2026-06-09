<?php

include 'includes/db.php';

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($query) == 1){

        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit();

        }else{

            $message = "Невірний пароль";

        }

    }else{

        $message = "Користувача не знайдено";

    }

}

include 'includes/header.php';

?>

<div class="login-form">

    <h2>Вхід</h2>

    <?php if($message != ""): ?>

        <p class="error-message">
            <?php echo $message; ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Пароль"
            required
        >

        <button
            type="submit"
            name="login"
        >
            Увійти
        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>