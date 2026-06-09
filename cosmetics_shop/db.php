<?php

session_start();

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "cosmetics_shop"
);

if($conn->connect_error){
    die("Помилка підключення до бази даних");
}
?>