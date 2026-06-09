<?php

include '../includes/db.php';

if($_SESSION['role'] != 'admin'){
    die("Доступ заборонено");
}

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM products WHERE id=$id"
);

header("Location: index.php");
exit();