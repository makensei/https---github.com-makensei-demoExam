<?php

require_once __DIR__ .'/helpers.php';
session_start();
$login = $_POST['login'];
$password = $_POST['password'];

$connect = getDB();
$sqlLogin = "SELECT * FROM `users` WHERE `login` = ('$login') AND `password` = ('$password')";
 
$result = $connect->query($sqlLogin);

if ($result->num_rows>0) {
    while($row = $result->fetch_assoc()) {
        $_SESSION['user']['id'] = $row['id'];
        $_SESSION['user']['login'] = $row['login'];
        $_SESSION['user']['role'] = $row['role'];
        header("Location: /profile.php");
    }
} else {
    echo "Пользователь не существует";
};