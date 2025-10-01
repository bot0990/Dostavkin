<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$message = '';
$error = '';

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_user'])) {
        // Добавление пользователя
        $login = $_POST['login'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone = $_POST['phone'];
        
        $query = "INSERT INTO users (login, email, password_hash, first_name, last_name, phone) 
                  VALUES (:login, :email, :password, :first_name, :last_name, :phone)";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':login' => $login,
                ':email' => $email,
                ':password' => $password,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':phone' => $phone
            ]);
            $message = "Пользователь успешно добавлен";
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении пользователя: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['edit_user'])) {
        // Редактирование пользователя
        $user_id = $_POST['user_id'];
        $login = $_POST['login'];
        $email = $_POST['email'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone = $_POST['phone'];
        
        $query = "UPDATE users SET login = :login, email = :email, first_name = :first_name, 
                  last_name = :last_name, phone = :phone WHERE user_id = :user_id";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':login' => $login,
                ':email' => $email,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':phone' => $phone,
                ':user_id' => $user_id
            ]);
            $message = "Пользователь успешно обновлен";
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении пользователя: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['add_service'])) {
        // Добавление услуги
        $service_name = $_POST['service_name'];
        $description = $_POST['description'];
        $price_per_kg = $_POST['price_per_kg'];
        $price_per_km = $_POST['price_per_km'];
        $min_price = $_POST['min_price'];
        
        $query = "INSERT INTO services (service_name, description, price_per_kg, price_per_km, min_price) 
                  VALUES (:service_name, :description, :price_per_kg, :price_per_km, :min_price)";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':service_name' => $service_name,
                ':description' => $description,
                ':price_per_kg' => $price_per_kg,
                ':price_per_km' => $price_per_km,
                ':min_price' => $min_price
            ]);
            $message = "Услуга успешно добавлена";
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении услуги: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['edit_service'])) {
        // Редактирование услуги
        $service_id = $_POST['service_id'];
        $service_name = $_POST['service_name'];
        $description = $_POST['description'];
        $price_per_kg = $_POST['price_per_kg'];
        $price_per_km = $_POST['price_per_km'];
        $min_price = $_POST['min_price'];
        
        $query = "UPDATE services SET service_name = :service_name, description = :description, 
                  price_per_kg = :price_per_kg, price_per_km = :price_per_km, min_price = :min_price 
                  WHERE service_id = :service_id";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':service_name' => $service_name,
                ':description' => $description,
                ':price_per_kg' => $price_per_kg,
                ':price_per_km' => $price_per_km,
                ':min_price' => $min_price,
                ':service_id' => $service_id
            ]);
            $message = "Услуга успешно обновлена";
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении услуги: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['add_department'])) {
        // Добавление отделения
        $city = $_POST['city'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $work_hours = $_POST['work_hours'];
        
        $query = "INSERT INTO departments (city, address, phone, work_hours) 
                  VALUES (:city, :address, :phone, :work_hours)";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':city' => $city,
                ':address' => $address,
                ':phone' => $phone,
                ':work_hours' => $work_hours
            ]);
            $message = "Отделение успешно добавлено";
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении отделения: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['edit_department'])) {
        // Редактирование отделения
        $department_id = $_POST['department_id'];
        $city = $_POST['city'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $work_hours = $_POST['work_hours'];
        
        $query = "UPDATE departments SET city = :city, address = :address, 
                  phone = :phone, work_hours = :work_hours WHERE department_id = :department_id";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':city' => $city,
                ':address' => $address,
                ':phone' => $phone,
                ':work_hours' => $work_hours,
                ':department_id' => $department_id
            ]);
            $message = "Отделение успешно обновлено";
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении отделения: " . $e->getMessage();
        }
    }
    elseif (isset($_POST['update_ticket_status'])) {
        // Обновление статуса тикета
        $ticket_id = $_POST['ticket_id'];
        $status = $_POST['status'];
        
        $query = "UPDATE support_tickets SET status = :status WHERE ticket_id = :ticket_id";
        $stmt = $db->prepare($query);
        
        try {
            $stmt->execute([
                ':status' => $status,
                ':ticket_id' => $ticket_id
            ]);
            $message = "Статус тикета обновлен";
        } catch (PDOException $e) {
            $error = "Ошибка при обновлении статуса: " . $e->getMessage();
        }
    }
}

// Обработка удаления
if (isset($_GET['action']) && isset($_GET['table']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $table = $_GET['table'];
    $id = $_GET['id'];
    
    if ($action === 'delete') {
        $allowed_tables = ['users', 'orders', 'services', 'departments', 'support_tickets'];
        if (in_array($table, $allowed_tables)) {
            $query = "DELETE FROM $table WHERE " . $table . "_id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $id);
            
            try {
                if ($stmt->execute()) {
                    $message = "Запись успешно удалена";
                }
            } catch (PDOException $e) {
                $error = "Ошибка при удалении: " . $e->getMessage();
            }
        }
    }
}

// Получение данных для форм редактирования
$edit_user = null;
$edit_service = null;
$edit_department = null;
$edit_ticket = null;

if (isset($_GET['edit_user'])) {
    $query = "SELECT * FROM users WHERE user_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $_GET['edit_user']);
    $stmt->execute();
    $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['edit_service'])) {
    $query = "SELECT * FROM services WHERE service_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $_GET['edit_service']);
    $stmt->execute();
    $edit_service = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['edit_department'])) {
    $query = "SELECT * FROM departments WHERE department_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $_GET['edit_department']);
    $stmt->execute();
    $edit_department = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['edit_ticket'])) {
    $query = "SELECT * FROM support_tickets WHERE ticket_id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $_GET['edit_ticket']);
    $stmt->execute();
    $edit_ticket = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора - DOSTAVKIN</title>
    <style>
        /* ... существующие стили ... */
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Georama', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .admin-header {
            background: #ff9844;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .tabs {
            display: flex;
            background: white;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .tab {
            padding: 15px 25px;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: 600;
        }
        
        .tab:hover {
            background: #e9ecef;
        }
        
        .tab.active {
            background: #ff9844;
            color: white;
        }
        
        .tab-content {
            display: none;
            background: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .tab-content.active {
            display: block;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        .table th {
            background-color: #ff9844;
            color: white;
            font-weight: 600;
        }
        
        .table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table tr:hover {
            background-color: #e9ecef;
        }
        
        .btn {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            cursor: pointer;
            border-radius: 3px;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-add {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            margin-bottom: 15px;
        }
        
        .btn-logout {
            background: #6c757d;
            color: white;
            padding: 8px 15px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #ff9844;
        }
        
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        
        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ff9844;
        }
        
        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #666;
        }
        
        .close:hover {
            color: #000;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-full-width {
            grid-column: 1 / -1;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-open { background: #ffeb3b; color: #000; }
        .status-in_progress { background: #2196f3; color: white; }
        .status-resolved { background: #4caf50; color: white; }
        .status-closed { background: #9e9e9e; color: white; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>Панель администратора DOSTAVKIN</h1>
        <div>
            <span>Администратор: <?php echo $_SESSION['admin_username']; ?></span>
            <a href="login.php?logout=true" class="btn btn-logout">Выйти</a>
        </div>
    </div>

    <div class="admin-container">
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Статистика -->
        <div class="stats">
            <?php
            $users_count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $orders_count = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
            $active_orders = $db->query("SELECT COUNT(*) FROM orders o JOIN order_statuses os ON o.order_id = os.order_id WHERE os.status != 'delivered' AND os.status != 'cancelled'")->fetchColumn();
            $revenue = $db->query("SELECT SUM(total_price) FROM orders")->fetchColumn();
            ?>
            
            <div class="stat-card">
                <div class="stat-number"><?php echo $users_count; ?></div>
                <div class="stat-label">Пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $orders_count; ?></div>
                <div class="stat-label">Всего заказов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $active_orders; ?></div>
                <div class="stat-label">Активных заказов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($revenue, 0, ',', ' '); ?> ₽</div>
                <div class="stat-label">Общий доход</div>
            </div>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="openTab('users')">Пользователи</button>
            <button class="tab" onclick="openTab('orders')">Заказы</button>
            <button class="tab" onclick="openTab('services')">Услуги</button>
            <button class="tab" onclick="openTab('departments')">Отделения</button>
            <button class="tab" onclick="openTab('support')">Поддержка</button>
            <button class="tab" onclick="openTab('analytics')">Аналитика</button>
            <button class="tab" onclick="window.location.href='queries.php'">Аналитика SQL</button>
        </div>

        <!-- Таблица пользователей -->
        <div id="users" class="tab-content active">
            <button class="btn btn-add" onclick="openModal('addUserModal')">+ Добавить пользователя</button>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Логин</th>
                        <th>Email</th>
                        <th>Имя</th>
                        <th>Телефон</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM users ORDER BY user_id DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$row['user_id']}</td>
                            <td>{$row['login']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['first_name']} {$row['last_name']}</td>
                            <td>{$row['phone']}</td>
                            <td>" . date('d.m.Y H:i', strtotime($row['created_at'])) . "</td>
                            <td>
                                <button class='btn btn-edit' onclick=\"editUser({$row['user_id']})\">Изменить</button>
                                <button class='btn btn-delete' onclick=\"deleteRecord('users', {$row['user_id']})\">Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Таблица заказов -->
        <div id="orders" class="tab-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID заказа</th>
                        <th>Пользователь</th>
                        <th>Откуда</th>
                        <th>Куда</th>
                        <th>Вес</th>
                        <th>Стоимость</th>
                        <th>Дата заказа</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT o.*, u.login, u.first_name, u.last_name, 
                             fd.city as from_city, td.city as to_city,
                             (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) as last_status
                             FROM orders o 
                             JOIN users u ON o.user_id = u.user_id
                             JOIN departments fd ON o.from_department_id = fd.department_id
                             JOIN departments td ON o.to_department_id = td.department_id
                             ORDER BY o.order_id DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$row['order_id']}</td>
                            <td>{$row['first_name']} {$row['last_name']} ({$row['login']})</td>
                            <td>{$row['from_city']}</td>
                            <td>{$row['to_city']}</td>
                            <td>{$row['total_weight']} кг</td>
                            <td>{$row['total_price']} ₽</td>
                            <td>" . date('d.m.Y H:i', strtotime($row['order_date'])) . "</td>
                            <td>{$row['last_status']}</td>
                            <td>
                                <button class='btn btn-edit' onclick=\"editOrder({$row['order_id']})\">Изменить</button>
                                <button class='btn btn-delete' onclick=\"deleteRecord('orders', {$row['order_id']})\">Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Таблица услуг -->
        <div id="services" class="tab-content">
            <button class="btn btn-add" onclick="openModal('addServiceModal')">+ Добавить услугу</button>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название услуги</th>
                        <th>Описание</th>
                        <th>Цена за кг</th>
                        <th>Цена за км</th>
                        <th>Мин. цена</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM services";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$row['service_id']}</td>
                            <td>{$row['service_name']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['price_per_kg']} ₽</td>
                            <td>{$row['price_per_km']} ₽</td>
                            <td>{$row['min_price']} ₽</td>
                            <td>
                                <button class='btn btn-edit' onclick=\"editService({$row['service_id']})\">Изменить</button>
                                <button class='btn btn-delete' onclick=\"deleteRecord('services', {$row['service_id']})\">Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Таблица отделений -->
        <div id="departments" class="tab-content">
            <button class="btn btn-add" onclick="openModal('addDepartmentModal')">+ Добавить отделение</button>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Город</th>
                        <th>Адрес</th>
                        <th>Телефон</th>
                        <th>Часы работы</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM departments";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$row['department_id']}</td>
                            <td>{$row['city']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['work_hours']}</td>
                            <td>
                                <button class='btn btn-edit' onclick=\"editDepartment({$row['department_id']})\">Изменить</button>
                                <button class='btn btn-delete' onclick=\"deleteRecord('departments', {$row['department_id']})\">Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Таблица поддержки -->
        <div id="support" class="tab-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID тикета</th>
                        <th>Пользователь</th>
                        <th>Тема</th>
                        <th>Сообщение</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT t.*, u.login, u.first_name, u.last_name 
                             FROM support_tickets t 
                             JOIN users u ON t.user_id = u.user_id 
                             ORDER BY t.created_at DESC";
                    $stmt = $db->prepare($query);
                    $stmt->execute();
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $message = strlen($row['message']) > 50 ? substr($row['message'], 0, 50) . '...' : $row['message'];
                        $status_class = 'status-' . $row['status'];
                        echo "<tr>
                            <td>{$row['ticket_id']}</td>
                            <td>{$row['first_name']} {$row['last_name']} ({$row['login']})</td>
                            <td>{$row['subject']}</td>
                            <td title='{$row['message']}'>{$message}</td>
                            <td><span class='status-badge {$status_class}'>{$row['status']}</span></td>
                            <td>" . date('d.m.Y H:i', strtotime($row['created_at'])) . "</td>
                            <td>
                                <button class='btn btn-edit' onclick=\"editTicket({$row['ticket_id']})\">Изменить</button>
                                <button class='btn btn-delete' onclick=\"deleteRecord('support_tickets', {$row['ticket_id']})\">Удалить</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Модальные окна для добавления/редактирования -->
    
    <!-- Модальное окно добавления пользователя -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Добавить пользователя</h2>
                <span class="close" onclick="closeModal('addUserModal')">&times;</span>
            </div>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Логин *</label>
                        <input type="text" name="login" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль *</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Имя *</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Фамилия *</label>
                        <input type="text" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="text" name="phone">
                    </div>
                </div>
                <button type="submit" name="add_user" class="btn btn-add" style="margin-top: 20px;">Добавить пользователя</button>
            </form>
        </div>
    </div>

    <!-- Модальное окно редактирования пользователя -->
    <?php if ($edit_user): ?>
    <div id="editUserModal" class="modal" style="display: block;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Редактировать пользователя</h2>
                <span class="close" onclick="closeModal('editUserModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id']; ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Логин *</label>
                        <input type="text" name="login" value="<?php echo $edit_user['login']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo $edit_user['email']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Имя *</label>
                        <input type="text" name="first_name" value="<?php echo $edit_user['first_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Фамилия *</label>
                        <input type="text" name="last_name" value="<?php echo $edit_user['last_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="text" name="phone" value="<?php echo $edit_user['phone']; ?>">
                    </div>
                </div>
                <button type="submit" name="edit_user" class="btn btn-edit" style="margin-top: 20px;">Обновить пользователя</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Модальное окно добавления услуги -->
    <div id="addServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Добавить услугу</h2>
                <span class="close" onclick="closeModal('addServiceModal')">&times;</span>
            </div>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group form-full-width">
                        <label>Название услуги *</label>
                        <input type="text" name="service_name" required>
                    </div>
                    <div class="form-group form-full-width">
                        <label>Описание</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Цена за кг (₽)</label>
                        <input type="number" name="price_per_kg" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label>Цена за км (₽)</label>
                        <input type="number" name="price_per_km" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label>Минимальная цена (₽) *</label>
                        <input type="number" name="min_price" step="0.01" min="0" required>
                    </div>
                </div>
                <button type="submit" name="add_service" class="btn btn-add" style="margin-top: 20px;">Добавить услугу</button>
            </form>
        </div>
    </div>

    <!-- Модальное окно редактирования услуги -->
    <?php if ($edit_service): ?>
    <div id="editServiceModal" class="modal" style="display: block;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Редактировать услугу</h2>
                <span class="close" onclick="closeModal('editServiceModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="service_id" value="<?php echo $edit_service['service_id']; ?>">
                <div class="form-grid">
                    <div class="form-group form-full-width">
                        <label>Название услуги *</label>
                        <input type="text" name="service_name" value="<?php echo $edit_service['service_name']; ?>" required>
                    </div>
                    <div class="form-group form-full-width">
                        <label>Описание</label>
                        <textarea name="description" rows="3"><?php echo $edit_service['description']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Цена за кг (₽)</label>
                        <input type="number" name="price_per_kg" step="0.01" min="0" value="<?php echo $edit_service['price_per_kg']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Цена за км (₽)</label>
                        <input type="number" name="price_per_km" step="0.01" min="0" value="<?php echo $edit_service['price_per_km']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Минимальная цена (₽) *</label>
                        <input type="number" name="min_price" step="0.01" min="0" value="<?php echo $edit_service['min_price']; ?>" required>
                    </div>
                </div>
                <button type="submit" name="edit_service" class="btn btn-edit" style="margin-top: 20px;">Обновить услугу</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
        <div id="analytics" class="tab-content">
    <h3>Статистика по услугам</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Услуга</th>
                <th>Кол-во заказов</th>
                <th>Общая выручка</th>
                <th>Средний чек</th>
                <th>Доля рынка</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM popular_services";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                    <td>{$row['service_name']}</td>
                    <td>{$row['usage_count']}</td>
                    <td>{$row['total_revenue']} ₽</td>
                    <td>" . round($row['total_revenue'] / $row['usage_count'], 2) . " ₽</td>
                    <td>{$row['market_share']}%</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <h3>Ежемесячная статистика</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Месяц</th>
                <th>Заказы</th>
                <th>Выручка</th>
                <th>Средний заказ</th>
                <th>Общий вес</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM monthly_order_stats";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                    <td>{$row['month']}/{$row['year']}</td>
                    <td>{$row['orders_count']}</td>
                    <td>{$row['total_revenue']} ₽</td>
                    <td>{$row['avg_order_value']} ₽</td>
                    <td>{$row['total_weight']} кг</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
    <!-- Аналогичные модальные окна для отделений и тикетов -->

    <script>
        function openTab(tabName) {
            var tabcontent = document.getElementsByClassName("tab-content");
            for (var i = 0; i < tabcontent.length; i++) {
                tabcontent[i].className = tabcontent[i].className.replace(" active", "");
            }
            
            var tablinks = document.getElementsByClassName("tab");
            for (var i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            
            document.getElementById(tabName).className += " active";
            event.currentTarget.className += " active";
        }
        
        function deleteRecord(table, id) {
            if (confirm('Вы уверены, что хотите удалить эту запись?')) {
                window.location.href = `index.php?action=delete&table=${table}&id=${id}`;
            }
        }
        
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Закрытие модального окна при клике вне его
        window.onclick = function(event) {
            var modals = document.getElementsByClassName('modal');
            for (var i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = 'none';
                }
            }
        }
        
        function editUser(id) {
            window.location.href = `index.php?edit_user=${id}`;
        }
        
        function editService(id) {
            window.location.href = `index.php?edit_service=${id}`;
        }
        
        function editDepartment(id) {
            window.location.href = `index.php?edit_department=${id}`;
        }
        
        function editTicket(id) {
            window.location.href = `index.php?edit_ticket=${id}`;
        }
        
        function editOrder(id) {
            alert('Редактирование заказов будет реализовано в следующей версии');
        }
    </script>
</body>
</html>