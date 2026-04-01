<?php

require_once __DIR__ .'/helpers.php';

$login = $_POST['login'];
$password = $_POST['password'];

$connect = getDB();
$sqlGetUser = "SELECT * FROM `users` WHERE `login` = ('$login')";
$sqlCreateUser = "INSERT INTO `users` (login, password) VALUES ('$login', '$password')";

if ($connect->query($sqlGetUser)->num_rows>0) {
    echo "Данный пользователь уже зарегистрирован";
    } else {
        $connect->query($sqlCreateUser);
    echo "Регистрация прошла успешно";
};


