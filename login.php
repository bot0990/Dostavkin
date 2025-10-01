<?php
session_start();
require_once '../config/database.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $login = $_POST['login'];
    $password = $_POST['password'];
    
    $query = "SELECT user_id, login, email, password_hash, first_name, last_name FROM users WHERE login = :login AND is_active = 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":login", $login);
    $stmt->execute();
    
    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['login'] = $row['login'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name'] = $row['last_name'];
            header("Location: ../лк.html");
            exit();
        } else {
            echo "<script>alert('Неверный пароль!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Пользователь не найден!'); window.history.back();</script>";
    }
}
?>