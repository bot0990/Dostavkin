<?php
session_start();
// Проверка прав администратора
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../авторизация.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора - DOSTAVKIN</title>
    <style>
        /* Стили для админки */
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #ff9844; color: white; }
        .btn { padding: 5px 10px; margin: 2px; border: none; cursor: pointer; border-radius: 3px; }
        .btn-edit { background: #4CAF50; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .btn-add { background: #2196F3; color: white; padding: 10px 15px; }
        .tabs { margin: 20px 0; }
        .tab { padding: 10px 20px; background: #f1f1f1; border: none; cursor: pointer; }
        .tab.active { background: #ff9844; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>Панель администратора DOSTAVKIN</h1>
        
        <div class="tabs">
            <button class="tab active" onclick="openTab('users')">Пользователи</button>
            <button class="tab" onclick="openTab('orders')">Заказы</button>
            <button class="tab" onclick="openTab('services')">Услуги</button>
            <button class="tab" onclick="openTab('departments')">Отделения</button>
            <button class="tab" onclick="openTab('support')">Поддержка</button>
        </div>

        <!-- Таблица пользователей -->
        <div id="users" class="tab-content active">
            <button class="btn-add" onclick="addUser()">Добавить пользователя</button>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th><th>Логин</th><th>Email</th><th>Имя</th><th>Телефон</th><th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM users";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$row['user_id']}</td>
                            <td>{$row['login']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['first_name']} {$row['last_name']}</td>
                            <td>{$row['phone']}</td>
                            <td>
                                <button class='btn btn-edit' onclick='editUser({$row['user_id']})'>Изменить</button>
                                <button class='btn btn-delete' onclick='deleteUser({$row['user_id']})'>Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Аналогичные блоки для других таблиц -->
        
    </div>

    <script>
        function openTab(tabName) {
            // Логика переключения вкладок
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].className = tabcontent[i].className.replace(" active", "");
            }
            tablinks = document.getElementsByClassName("tab");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).className += " active";
            event.currentTarget.className += " active";
        }
    </script>
</body>
</html>