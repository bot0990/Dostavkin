<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Получаем услуги и отделения из БД
$services = [];
$departments = [];

try {
    // Получаем активные услуги
    $query = "SELECT * FROM services WHERE is_active = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Получаем отделения
    $query = "SELECT * FROM departments ORDER BY city, address";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = "Ошибка загрузки данных: " . $e->getMessage();
}

// Обработка расчета стоимости
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['calculate'])) {
    $from_city = $_POST['from_city'];
    $to_city = $_POST['to_city'];
    $weight = floatval($_POST['weight']);
    $service_id = intval($_POST['service_id']);
    $distance = floatval($_POST['distance']);
    
    // Находим выбранную услугу
    $selected_service = null;
    foreach ($services as $service) {
        if ($service['service_id'] == $service_id) {
            $selected_service = $service;
            break;
        }
    }
    
    if ($selected_service) {
        // Расчет стоимости
        $weight_cost = $weight * $selected_service['price_per_kg'];
        $distance_cost = $distance * $selected_service['price_per_km'];
        $total = $weight_cost + $distance_cost;
        
        // Проверяем минимальную стоимость
        if ($total < $selected_service['min_price']) {
            $total = $selected_service['min_price'];
        }
        
        $calculation_result = [
            'service' => $selected_service['service_name'],
            'weight' => $weight,
            'distance' => $distance,
            'weight_cost' => $weight_cost,
            'distance_cost' => $distance_cost,
            'total' => $total,
            'min_price' => $selected_service['min_price']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./калькулятор.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
  <title>DOSTAVKIN - Калькулятор доставки</title>
  
  <style>
    a, button, input, select, h1, h2, h3, h4, h5, * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      border: none;
      text-decoration: none;
      background: none;
      -webkit-font-smoothing: antialiased;
    }
    
    menu, ol, ul {
      list-style-type: none;
      margin: 0;
      padding: 0;
    }
    
    .calculator-container {
      max-width: 800px;
      margin: 100px auto 50px;
      padding: 0 20px;
    }
    
    .calculator-title {
      font-size: 35px;
      font-weight: 700;
      color: #000000;
      margin-bottom: 30px;
      text-align: center;
    }
    
    .calculator-form {
      background: #ffffff;
      border: 3px solid #ff9844;
      border-radius: 25px;
      padding: 40px;
      margin-bottom: 30px;
    }
    
    .form-group {
      margin-bottom: 25px;
    }
    
    .form-label {
      display: block;
      font-size: 16px;
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }
    
    .form-input, .form-select {
      width: 100%;
      height: 50px;
      padding: 0 15px;
      border: 2px solid #ddd;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: #f9f9f9;
    }
    
    .form-input:focus, .form-select:focus {
      outline: none;
      border-color: #ff9844;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(255, 152, 68, 0.1);
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    
    .calculate-btn {
      background: #ff9844;
      color: white;
      padding: 15px 40px;
      border-radius: 10px;
      cursor: pointer;
      font-size: 18px;
      font-weight: 600;
      transition: all 0.3s ease;
      display: block;
      margin: 30px auto 0;
      min-width: 200px;
    }
    
    .calculate-btn:hover {
      background: #e07d34;
      transform: scale(1.05);
    }
    
    .result-container {
      background: #ffffff;
      border: 3px solid #ff9844;
      border-radius: 25px;
      padding: 30px;
      display: <?php echo isset($calculation_result) ? 'block' : 'none'; ?>;
      font-family:"Georama", sans-serif;
    }
    
    .result-title {
      font-size: 24px;
      font-weight: 700;
      color: #000000;
      margin-bottom: 20px;
      text-align: center;
    }
    
    .result-details {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 20px;
    }
    
    .result-item {
      padding: 15px;
      background: #fffaf5;
      border-radius: 10px;
      border-left: 4px solid #ff9844;
    }
    
    .result-label {
      font-size: 14px;
      color: #666;
      margin-bottom: 5px;
    }
    
    .result-value {
      font-size: 18px;
      font-weight: 600;
      color: #333;
    }
    
    .total-cost {
      background: #ff9844;
      color: white;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      margin-top: 20px;
    }
    
    .total-label {
      font-size: 16px;
      margin-bottom: 5px;
    }
    
    .total-value {
      font-size: 32px;
      font-weight: 700;
    }
    
    .services-info {
      background: #f8f9fa;
      border-radius: 15px;
      padding: 25px;
      margin-top: 30px;
      font-family:"Georama", sans-serif;
    }
    
    .services-title {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 15px;
      color: #333;
    }
    
    .service-card {
      background: white;
      border: 1px solid #e9ecef;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 10px;
    }
    
    .service-name {
      font-weight: 600;
      color: #333;
      margin-bottom: 5px;
    }
    
    .service-price {
      color: #666;
      font-size: 14px;
    }
    
    .alert {
      padding: 15px;
      margin: 10px 0;
      border-radius: 5px;
      text-align: center;
    }
    
    .alert-error {
      background-color: #ffebee;
      color: #c62828;
      border: 1px solid #ffcdd2;
    }
  </style>
</head>
<body>
  <header class="header-nav">
    <nav class="nav-container">
      <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/ab06076d8540183b2f375b55f5cc72bddfe7c347?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="logo-image" alt="DOSTAVKIN Logo" />
      <button class="nav-home" onclick="window.location.href='index.html'">Главная</button>
      <button class="nav-services" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">Услуги</button>
      <button class="nav-news" onclick="window.location.href='новости.html'">Новости</button>
      <button class="nav-support">Поддержка</button>
      <button class="nav-account" onclick="window.location.href='авторизация.php'">Личный кабинет</button>
    </nav>
  </header>

  <div class="calculator-container">
    <h1 class="calculator-title">Калькулятор доставки</h1>
    
    <?php if (isset($error)): ?>
      <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="calculator-form">
      <form method="POST" action="" id="deliveryForm">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Город отправления *</label>
            <select name="from_city" class="form-select" required>
              <option value="">Выберите город</option>
              <?php foreach ($departments as $department): ?>
                <option value="<?php echo $department['city']; ?>" 
                  <?php echo (isset($_POST['from_city']) && $_POST['from_city'] == $department['city']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($department['city']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label class="form-label">Город назначения *</label>
            <select name="to_city" class="form-select" required>
              <option value="">Выберите город</option>
              <?php foreach ($departments as $department): ?>
                <option value="<?php echo $department['city']; ?>" 
                  <?php echo (isset($_POST['to_city']) && $_POST['to_city'] == $department['city']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($department['city']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Вес груза (кг) *</label>
            <input type="number" name="weight" class="form-input" min="0.1" step="0.1" 
                   placeholder="Например: 2.5" required
                   value="<?php echo isset($_POST['weight']) ? htmlspecialchars($_POST['weight']) : ''; ?>">
          </div>
          
          <div class="form-group">
            <label class="form-label">Расстояние (км) *</label>
            <input type="number" name="distance" class="form-input" min="1" step="1"
                   placeholder="Например: 150" required
                   value="<?php echo isset($_POST['distance']) ? htmlspecialchars($_POST['distance']) : ''; ?>">
          </div>
        </div>
        
        <div class="form-group">
          <label class="form-label">Тип услуги *</label>
          <select name="service_id" class="form-select" required>
            <option value="">Выберите услугу</option>
            <?php foreach ($services as $service): ?>
              <option value="<?php echo $service['service_id']; ?>" 
                data-price-kg="<?php echo $service['price_per_kg']; ?>"
                data-price-km="<?php echo $service['price_per_km']; ?>"
                data-min-price="<?php echo $service['min_price']; ?>"
                <?php echo (isset($_POST['service_id']) && $_POST['service_id'] == $service['service_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($service['service_name']); ?> 
                (от <?php echo $service['min_price']; ?> ₽)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <button type="submit" name="calculate" class="calculate-btn">
          Рассчитать стоимость
        </button>
      </form>
    </div>
    
    <?php if (isset($calculation_result)): ?>
      <div class="result-container" id="resultContainer">
        <h2 class="result-title">Результат расчета</h2>
        
        <div class="result-details">
          <div class="result-item">
            <div class="result-label">Услуга</div>
            <div class="result-value"><?php echo htmlspecialchars($calculation_result['service']); ?></div>
          </div>
          
          <div class="result-item">
            <div class="result-label">Вес груза</div>
            <div class="result-value"><?php echo $calculation_result['weight']; ?> кг</div>
          </div>
          
          <div class="result-item">
            <div class="result-label">Расстояние</div>
            <div class="result-value"><?php echo $calculation_result['distance']; ?> км</div>
          </div>
          
          <div class="result-item">
            <div class="result-label">Стоимость за вес</div>
            <div class="result-value"><?php echo number_format($calculation_result['weight_cost'], 2, ',', ' '); ?> ₽</div>
          </div>
          
          <div class="result-item">
            <div class="result-label">Стоимость за расстояние</div>
            <div class="result-value"><?php echo number_format($calculation_result['distance_cost'], 2, ',', ' '); ?> ₽</div>
          </div>
          
          <div class="result-item">
            <div class="result-label">Минимальная стоимость</div>
            <div class="result-value"><?php echo number_format($calculation_result['min_price'], 2, ',', ' '); ?> ₽</div>
          </div>
        </div>
        
        <div class="total-cost">
          <div class="total-label">Общая стоимость доставки</div>
          <div class="total-value"><?php echo number_format($calculation_result['total'], 2, ',', ' '); ?> ₽</div>
        </div>
      </div>
    <?php endif; ?>
    
    <div class="services-info">
      <h3 class="services-title">Доступные услуги доставки</h3>
      
      <?php foreach ($services as $service): ?>
        <div class="service-card">
          <div class="service-name"><?php echo htmlspecialchars($service['service_name']); ?></div>
          <div class="service-price">
            <?php if ($service['price_per_kg']): ?>
              <?php echo $service['price_per_kg']; ?> ₽/кг
            <?php endif; ?>
            
            <?php if ($service['price_per_kg'] && $service['price_per_km']): ?> • <?php endif; ?>
            
            <?php if ($service['price_per_km']): ?>
              <?php echo $service['price_per_km']; ?> ₽/км
            <?php endif; ?>
            
            • Мин. стоимость: <?php echo $service['min_price']; ?> ₽
          </div>
          <?php if ($service['description']): ?>
            <div style="font-size: 13px; color: #888; margin-top: 5px;">
              <?php echo htmlspecialchars($service['description']); ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Футер (добавьте ваш существующий футер) -->
  
  <script>
    // Автоматический расчет при изменении полей
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('deliveryForm');
      const weightInput = form.querySelector('input[name="weight"]');
      const distanceInput = form.querySelector('input[name="distance"]');
      const serviceSelect = form.querySelector('select[name="service_id"]');
      
      function estimateCost() {
        const weight = parseFloat(weightInput.value) || 0;
        const distance = parseFloat(distanceInput.value) || 0;
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        
        if (weight > 0 && distance > 0 && selectedOption.value) {
          const pricePerKg = parseFloat(selectedOption.getAttribute('data-price-kg'));
          const pricePerKm = parseFloat(selectedOption.getAttribute('data-price-km'));
          const minPrice = parseFloat(selectedOption.getAttribute('data-min-price'));
          
          const estimatedCost = Math.max(
            (weight * pricePerKg) + (distance * pricePerKm),
            minPrice
          );
          
          // Можно добавить отображение примерной стоимости
          console.log('Примерная стоимость: ' + estimatedCost.toFixed(2) + ' ₽');
        }
      }
      
      // Слушаем изменения в полях
      weightInput.addEventListener('input', estimateCost);
      distanceInput.addEventListener('input', estimateCost);
      serviceSelect.addEventListener('change', estimateCost);
    });
    
    // Показ результата с анимацией
    <?php if (isset($calculation_result)): ?>
      document.addEventListener('DOMContentLoaded', function() {
        const resultContainer = document.getElementById('resultContainer');
        resultContainer.scrollIntoView({ behavior: 'smooth' });
      });
    <?php endif; ?>
  </script>
</body>
</html>