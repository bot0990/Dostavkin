<?php
session_start();
// Если пользователь уже авторизован, перенаправляем в ЛК
if (isset($_SESSION['user_id'])) {
    header("Location: лк.php");
    exit();
}

// Обработка формы регистрации
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    $login = trim($_POST['login']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password2'];
    
    $errors = [];
    
    // Валидация данных
    if (empty($login)) {
        $errors[] = "Логин обязателен для заполнения";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введите корректный email";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Пароль должен содержать минимум 6 символов";
    }
    
    if ($password !== $password_confirm) {
        $errors[] = "Пароли не совпадают";
    }
    
    // Проверка существования пользователя
    if (empty($errors)) {
        $query = "SELECT user_id FROM users WHERE login = :login OR email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":login", $login);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $errors[] = "Пользователь с таким логином или email уже существует";
        }
    }
    
    // Регистрация пользователя
    if (empty($errors)) {
        $query = "INSERT INTO users (login, email, password_hash, first_name, last_name, phone) 
                  VALUES (:login, :email, :password_hash, :first_name, :last_name, :phone)";
        $stmt = $db->prepare($query);
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $first_name = "Новый"; // Можно добавить поля в форму
        $last_name = "Пользователь";
        $phone = "";
        
        $stmt->bindParam(":login", $login);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password_hash", $password_hash);
        $stmt->bindParam(":first_name", $first_name);
        $stmt->bindParam(":last_name", $last_name);
        $stmt->bindParam(":phone", $phone);
        
        if ($stmt->execute()) {
            $success_message = "Регистрация успешна! Теперь вы можете войти в систему.";
        } else {
            $errors[] = "Ошибка регистрации. Попробуйте позже.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./vars2.css">
  <link rel="stylesheet" href="./регистрация.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
  <title>DOSTAVKIN - Регистрация</title>
  
  <style>
    .header-nav {
      background-color: rgba(255, 152, 68, 1);
      display: flex;
      width: 100%;
      padding: 1px 70px;
      flex-direction: column;
      align-items: center;
      font-size: 24px;
      color: rgba(255, 255, 255, 1);
      font-weight: 600;
      text-align: center;
      letter-spacing: 1.68px;
      justify-content: center;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
      transition: all 0.5s ease;
    }
    
    .header-nav.hidden {
      transform: translateY(-100%);
      opacity: 0;
    }
    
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
    
    .alert {
      padding: 15px;
      margin: 10px 0;
      border-radius: 5px;
      text-align: center;
      font-weight: 600;
    }
    
    .alert-error {
      background-color: #ffebee;
      color: #c62828;
      border: 1px solid #ffcdd2;
    }
    
    .alert-success {
      background-color: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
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
      <button class="nav-account" onclick="window.location.href='<?php echo isset($_SESSION['user_id']) ? 'лк.php' : 'авторизация.php'; ?>'">Личный кабинет</button>
    </nav>
  </header>

  <button class="supbut">
    <img src="C:\Users\molod\Desktop\Практика 09.01\Dostavkin\img\image0.png" class="support_button"/>
  </button>

  <div id="supportPopup" class="popup-overlay">
    <div class="popup-arrow"></div>
    <div class="popup-content">
      <h3>Поддержка</h3>
      <textarea class="textsup" placeholder="Введите текст..." rows="4"></textarea>
      <button class="send-btn">Отправить</button>
    </div>
  </div>

  <div class="div">
    <div class="rectangle-6"></div>
    <div class="rectangle-10"></div>
    <button class="btvtelegrame">Telegrame</button>
    <button class="btv2">Вконтакте</button>
    <div class="div3">О нас</div>
    <button class="btv4" onclick="window.location.href='index.html'">О компании</button>
    <button class="btv5" onclick="window.location.href='новости.html'">Новости</button>
    <button class="btv6">Контакты</button>
    <button class="btv7">Полезная информация</button>
    <div class="div8">О доставке</div>
    <div class="div9">Социальные сети</div>
    <button class="btv10">Калькулятор</button>
    <button class="btv11" onclick="window.location.href='услуги.html'">Услуги</button>
    <button class="btv12">Таможня</button>
    <button class="btv13">Международная доставка</button>
    <img class="image-4" src="C:\Users\molod\Desktop\Практика 09.01\Dostavkin\img\image-40.png" />
    <img class="image-5" src="C:\Users\molod\Desktop\Практика 09.01\Dostavkin\img\image-50.png" />
    
    <div class="dostavkin-dostavkin">
      Указанная стоимость услуг основана на предоставленной Вами информации, а
      также стандартных тарифах Dostavkin и может уменьшиться или увеличиться
      после уточнения параметров Вашего груза. Транзитное время указывается
      ориентировочно. Фактическое транзитное время может отличаться. Разница
      зависит от времени приема груза, дополнительных услуг, характеристик
      отправленного груза и/или требований регулирующих органов. Dostavkin не
      несет ответственность за разницу между значениями ориентировочного и
      фактического транзитного времени.
    </div>
    
    <div class="rectangle-12">
      <div id='vhod' class='vhod'>Регистрация</div>
      
      <!-- Сообщения об ошибках и успехе -->
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <?php foreach ($errors as $error): ?>
            <div><?php echo htmlspecialchars($error); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      
      <?php if (isset($success_message)): ?>
        <div class="alert alert-success">
          <?php echo htmlspecialchars($success_message); ?>
          <br>
          <a href="авторизация.php" style="color: #2e7d32; text-decoration: underline;">Войти в систему</a>
        </div>
      <?php endif; ?>
      
      <form method="POST" action="" id="registrationForm">
        <input type="text" name="login" class='login' placeholder="Логин" required 
               value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>">
        
        <input type="email" name="email" class='email' placeholder="Почта" required
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        
        <input type="password" name="password" id='password' class='password' placeholder="Пароль" required>
        <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
        
        <input type="password" name="password2" id='password2' class='password2' placeholder="Повторный пароль" required>
        <button type="button" class="toggle-password2" onclick="togglePassword2()">👁️</button>
        
        <button type="submit" class="login-btv">
          Зарегистрироваться
        </button>
      </form>
      
      <div style="text-align: center; margin-top: 20px;">
        <a href="авторизация.php" style="color: #ff9844; text-decoration: none; font-weight: 600;">
          ← Вернуться к авторизации
        </a>
      </div>
    </div>
  </div>

  <script>
    // Функции для показа/скрытия пароля
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const toggleBtn = document.querySelector('.toggle-password');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🔒';
      } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
      }
    }
    
    function togglePassword2() {
      const passwordInput = document.getElementById('password2');
      const toggleBtn = document.querySelector('.toggle-password2');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🔒';
      } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
      }
    }
    
    // Валидация формы на клиенте
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
      const password = document.getElementById('password').value;
      const password2 = document.getElementById('password2').value;
      
      if (password.length < 6) {
        alert('Пароль должен содержать минимум 6 символов');
        e.preventDefault();
        return;
      }
      
      if (password !== password2) {
        alert('Пароли не совпадают');
        e.preventDefault();
        return;
      }
    });
    
    // Существующий код для поддержки
    window.addEventListener('scroll', () => {
      const button = document.querySelector('.supbut');
      let scrollY = window.scrollY;
      let newTop = 950 + scrollY * 0.2; 
      if (newTop > window.innerHeight - 150) newTop = window.innerHeight - 150;
      button.style.top = newTop + 'px';
    });
    
    const supportButton = document.querySelector('.supbut');
    const popup = document.getElementById('supportPopup');
    let isOpen = false;
    
    supportButton.addEventListener('click', () => {
      if (!isOpen) {
        popup.style.display = 'flex';
        isOpen = true;
      } else {
        popup.style.display = 'none';
        isOpen = false;
      }
    });
    
    popup.addEventListener('click', (e) => {
      if (e.target === popup) {
        popup.style.display = 'none';
        isOpen = false;
      }
    });
  </script>
</body>
</html>