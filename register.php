<?php
require_once '../config/database.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $login = $_POST['login'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password2'];
    
    // Проверка совпадения паролей
    if ($password !== $password_confirm) {
        echo "<script>alert('Пароли не совпадают!'); window.history.back();</script>";
        exit();
    }
    
    // Проверка существования пользователя
    $query = "SELECT user_id FROM users WHERE login = :login OR email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":login", $login);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Пользователь с таким логином или email уже существует!'); window.history.back();</script>";
        exit();
    }
    
    // Создание пользователя
    $query = "INSERT INTO users (login, email, password_hash, first_name, last_name) 
              VALUES (:login, :email, :password_hash, :first_name, :last_name)";
    $stmt = $db->prepare($query);
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $first_name = "Имя"; // Можно добавить поля в форму
    $last_name = "Фамилия";
    
    $stmt->bindParam(":login", $login);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":password_hash", $password_hash);
    $stmt->bindParam(":first_name", $first_name);
    $stmt->bindParam(":last_name", $last_name);
    
    if ($stmt->execute()) {
        echo "<script>alert('Регистрация успешна! Теперь войдите в систему.'); window.location.href = '../авторизация.html';</script>";
    } else {
        echo "<script>alert('Ошибка регистрации!'); window.history.back();</script>";
    }
}
?>