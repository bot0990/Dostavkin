<?php
session_start();
require_once '../config/database.php';

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$query_results = [];
$current_query = '';
$error = '';

// Обработка выполнения запроса
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['execute_query'])) {
    $query_number = $_POST['query_number'];
    $current_query = $query_number;
    
    try {
        switch($query_number) {
            case 1:
                $start_date = $_POST['start_date'] ?? '2024-01-01';
                $end_date = $_POST['end_date'] ?? '2024-12-31';
                $query = "SELECT o.order_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name, 
                                 o.total_price, o.order_date, o.estimated_delivery_date,
                                 (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) as current_status
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          WHERE o.order_date BETWEEN :start_date AND :end_date
                          ORDER BY o.order_date DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':start_date' => $start_date, ':end_date' => $end_date]);
                break;
                
            case 2:
                $user_id = $_POST['user_id'] ?? 1;
                $query = "SELECT o.order_id, o.total_price, o.total_weight, o.order_date,
                                 fd.city as from_city, td.city as to_city,
                                 (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) as current_status
                          FROM orders o
                          JOIN departments fd ON o.from_department_id = fd.department_id
                          JOIN departments td ON o.to_department_id = td.department_id
                          WHERE o.user_id = :user_id
                          ORDER BY o.order_date DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':user_id' => $user_id]);
                break;
                
            case 3:
                $courier_id = $_POST['courier_id'] ?? 1;
                $query = "SELECT o.order_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 o.total_price, o.order_date, o.actual_delivery_date,
                                 CONCAT(fd.city, ' -> ', td.city) as route
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          JOIN departments fd ON o.from_department_id = fd.department_id
                          JOIN departments td ON o.to_department_id = td.department_id
                          WHERE o.courier_id = :courier_id
                          AND EXISTS (
                              SELECT 1 FROM order_statuses os 
                              WHERE os.order_id = o.order_id AND os.status = 'delivered'
                          )
                          ORDER BY o.actual_delivery_date DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':courier_id' => $courier_id]);
                break;
                
            case 4:
                $query = "SELECT o.order_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 o.total_price, o.order_date, o.estimated_delivery_date,
                                 CONCAT(fd.city, ' -> ', td.city) as route,
                                 (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) as current_status
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          JOIN departments fd ON o.from_department_id = fd.department_id
                          JOIN departments td ON o.to_department_id = td.department_id
                          WHERE NOT EXISTS (
                              SELECT 1 FROM order_statuses os 
                              WHERE os.order_id = o.order_id AND os.status = 'delivered'
                          )
                          AND (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) != 'cancelled'
                          ORDER BY o.estimated_delivery_date ASC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                break;
                
            case 5:
                $min_price = $_POST['min_price'] ?? 1000;
                $query = "SELECT o.order_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 o.total_price, o.total_weight, o.order_date,
                                 CONCAT(fd.city, ' -> ', td.city) as route
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          JOIN departments fd ON o.from_department_id = fd.department_id
                          JOIN departments td ON o.to_department_id = td.department_id
                          WHERE o.total_price > :min_price
                          ORDER BY o.total_price DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':min_price' => $min_price]);
                break;
                
            case 6:
                $query = "SELECT u.user_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 u.email, u.phone, o.order_id, o.order_date,
                                 oi.item_name, oi.quantity, oi.weight, oi.price as item_price,
                                 s.service_name
                          FROM users u
                          JOIN orders o ON u.user_id = o.user_id
                          JOIN order_items oi ON o.order_id = oi.order_id
                          JOIN services s ON oi.service_id = s.service_id
                          ORDER BY u.user_id, o.order_date DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                break;
                
            case 7:
                $min_reviews = $_POST['min_reviews'] ?? 1;
                $query = "SELECT c.courier_id, CONCAT(c.first_name, ' ', c.last_name) as courier_name,
                                 c.phone, c.vehicle_type,
                                 COUNT(cr.review_id) as total_reviews,
                                 ROUND(AVG(cr.rating), 2) as avg_rating,
                                 COUNT(CASE WHEN cr.rating = 5 THEN 1 END) as five_star_reviews
                          FROM couriers c
                          LEFT JOIN courier_reviews cr ON c.courier_id = cr.courier_id
                          WHERE c.is_active = TRUE
                          GROUP BY c.courier_id, courier_name, c.phone, c.vehicle_type
                          HAVING total_reviews >= :min_reviews
                          ORDER BY avg_rating DESC, total_reviews DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':min_reviews' => $min_reviews]);
                break;
                
            case 8:
                $gender = $_POST['gender'] ?? 'male';
                $min_age = $_POST['min_age'] ?? 25;
                $max_age = $_POST['max_age'] ?? 40;
                $query = "SELECT oi.item_name, s.service_name,
                                 COUNT(oi.item_id) as times_ordered,
                                 SUM(oi.quantity) as total_quantity,
                                 AVG(oi.price) as avg_price,
                                 CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 u.gender,
                                 TIMESTAMPDIFF(YEAR, u.birth_date, CURDATE()) as age
                          FROM order_items oi
                          JOIN orders o ON oi.order_id = o.order_id
                          JOIN users u ON o.user_id = u.user_id
                          JOIN services s ON oi.service_id = s.service_id
                          WHERE u.gender = :gender
                          AND TIMESTAMPDIFF(YEAR, u.birth_date, CURDATE()) BETWEEN :min_age AND :max_age
                          GROUP BY oi.item_name, s.service_name, customer_name, u.gender, age
                          ORDER BY times_ordered DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([
                    ':gender' => $gender,
                    ':min_age' => $min_age,
                    ':max_age' => $max_age
                ]);
                break;
                
            case 9:
                $postal_code = $_POST['postal_code'] ?? '101000';
                $query = "SELECT o.order_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 a.postal_code, o.total_price, o.order_date,
                                 CONCAT(fd.city, ' -> ', td.city) as route,
                                 (SELECT status FROM order_statuses WHERE order_id = o.order_id ORDER BY status_date DESC LIMIT 1) as current_status
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          JOIN addresses a ON u.user_id = a.user_id AND a.is_primary = TRUE
                          JOIN departments fd ON o.from_department_id = fd.department_id
                          JOIN departments td ON o.to_department_id = td.department_id
                          WHERE a.postal_code = :postal_code
                          ORDER BY o.order_date DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([':postal_code' => $postal_code]);
                break;
                
            case 10:
                $query = "SELECT u.user_id, CONCAT(u.first_name, ' ', u.last_name) as customer_name,
                                 u.email, u.phone, u.created_at as registration_date
                          FROM users u
                          LEFT JOIN orders o ON u.user_id = o.user_id
                          WHERE o.order_id IS NULL
                          ORDER BY u.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                break;
        }
        
        $query_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        $error = "Ошибка выполнения запроса: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>SQL Запросы - Админ панель</title>
    <style>
        .admin-header {
            background: #ff9844;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .query-container { 
            margin: 20px 0; 
            padding: 20px; 
            background: #f8f9fa; 
            border-radius: 5px; 
            border-left: 4px solid #ff9844;
        }
        .query-form { 
            margin-bottom: 15px; 
            padding: 15px;
            background: white;
            border-radius: 5px;
        }
        .results-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 14px;
        }
        .results-table th, .results-table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        .results-table th { 
            background-color: #ff9844; 
            color: white; 
            position: sticky;
            top: 0;
        }
        .results-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .param-input { 
            margin: 5px; 
            padding: 8px; 
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 16px;
            background: #ff9844;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 5px;
        }
        .btn:hover {
            background: #e07d34;
        }
        .btn-logout {
            background: #6c757d;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        h3 {
            color: #333;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>SQL Запросы - Админ панель DOSTAVKIN</h1>
        <div>
            <a href="index.php" class="btn">Назад к панели</a>
            <a href="logout.php" class="btn btn-logout">Выйти</a>
        </div>
    </div>

    <div class="admin-container">
        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <h2>10 SQL Запросов для анализа данных доставки</h2>

        <!-- Запрос 1 -->
        <div class="query-container">
            <h3>1. Заказы за определенный период</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="1">
                Период: 
                <input type="date" name="start_date" value="2024-01-01" class="param-input">
                - 
                <input type="date" name="end_date" value="2024-12-31" class="param-input">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 1</button>
            </form>
            <?php if ($current_query == 1) displayResults($query_results); ?>
        </div>

        <!-- Запрос 2 -->
        <div class="query-container">
            <h3>2. Заказы определенного клиента</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="2">
                ID клиента: 
                <input type="number" name="user_id" value="1" class="param-input" min="1">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 2</button>
            </form>
            <?php if ($current_query == 2) displayResults($query_results); ?>
        </div>

        <!-- Запрос 3 -->
        <div class="query-container">
            <h3>3. Заказы доставленные курьером</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="3">
                Курьер: 
                <select name="courier_id" class="param-input">
                    <option value="1">Алексей Петров (ID: 1)</option>
                    <option value="2">Ирина Сидорова (ID: 2)</option>
                    <option value="3">Дмитрий Козлов (ID: 3)</option>
                </select>
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 3</button>
            </form>
            <?php if ($current_query == 3) displayResults($query_results); ?>
        </div>

        <!-- Запрос 4 -->
        <div class="query-container">
            <h3>4. Незавершенные заказы</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="4">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 4</button>
            </form>
            <?php if ($current_query == 4) displayResults($query_results); ?>
        </div>

        <!-- Запрос 5 -->
        <div class="query-container">
            <h3>5. Заказы дороже указанной суммы</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="5">
                Минимальная сумма: 
                <input type="number" name="min_price" value="1000" class="param-input" min="0" step="100">
                ₽
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 5</button>
            </form>
            <?php if ($current_query == 5) displayResults($query_results); ?>
        </div>

        <!-- Запрос 6 -->
        <div class="query-container">
            <h3>6. Клиенты с составом заказов</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="6">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 6</button>
            </form>
            <?php if ($current_query == 6) displayResults($query_results); ?>
        </div>

        <!-- Запрос 7 -->
        <div class="query-container">
            <h3>7. Лучшие курьеры по отзывам</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="7">
                Минимальное количество отзывов: 
                <input type="number" name="min_reviews" value="1" class="param-input" min="0">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 7</button>
            </form>
            <?php if ($current_query == 7) displayResults($query_results); ?>
        </div>

        <!-- Запрос 8 -->
        <div class="query-container">
            <h3>8. Товары по возрастной группе и полу</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="8">
                Пол:
                <select name="gender" class="param-input">
                    <option value="male">Мужской</option>
                    <option value="female">Женский</option>
                </select>
                Возраст от: 
                <input type="number" name="min_age" value="25" class="param-input" min="18" max="100">
                до:
                <input type="number" name="max_age" value="40" class="param-input" min="18" max="100">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 8</button>
            </form>
            <?php if ($current_query == 8) displayResults($query_results); ?>
        </div>

        <!-- Запрос 9 -->
        <div class="query-container">
            <h3>9. Заказы по почтовому индексу</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="9">
                Почтовый индекс: 
                <input type="text" name="postal_code" value="101000" class="param-input" pattern="[0-9]{6}" placeholder="123456">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 9</button>
            </form>
            <?php if ($current_query == 9) displayResults($query_results); ?>
        </div>

        <!-- Запрос 10 -->
        <div class="query-container">
            <h3>10. Клиенты без заказов</h3>
            <form method="POST" class="query-form">
                <input type="hidden" name="query_number" value="10">
                <button type="submit" name="execute_query" class="btn">Выполнить запрос 10</button>
            </form>
            <?php if ($current_query == 10) displayResults($query_results); ?>
        </div>

    </div>
</body>
</html>

<?php
function displayResults($results) {
    if (empty($results)) {
        echo "<div style='padding: 15px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px;'>";
        echo "<strong>Информация:</strong> Нет данных для отображения";
        echo "</div>";
        return;
    }
    
    echo "<div style='overflow-x: auto;'>";
    echo "<table class='results-table'>";
    echo "<thead><tr>";
    foreach (array_keys($results[0]) as $column) {
        echo "<th>" . htmlspecialchars($column) . "</th>";
    }
    echo "</tr></thead><tbody>";
    
    foreach ($results as $row) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
        }
        echo "</tr>";
    }
    echo "</tbody></table>";
    echo "<p><strong>Найдено записей:</strong> " . count($results) . "</p>";
    echo "</div>";
}
?>