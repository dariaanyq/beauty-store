<?php

include 'includes/db.php';

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(fullname,email,password)
            VALUES('$fullname','$email','$password')";



    $result = mysqli_query($conn, $sql);

    if($result){

   header("Location: index.php");
    exit();

}else{

    die(
        "Помилка SQL: " .
        mysqli_error($conn)
    );

}
}

include 'includes/header.php';
?>

<div class="login-form">

    <h2>Реєстрація</h2>

    <form method="POST">

        <input
            type="text"
            name="fullname"
            placeholder="Ім'я та прізвище"
            required
        >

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
            name="register"
        >
            Зареєструватися
        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>