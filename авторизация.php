<?php 
session_start();
// Если пользователь уже авторизован, перенаправляем в личный кабинет
if (isset($_SESSION['user_id'])) {
    header('Location: лк.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./vars2.css">
  <link rel="stylesheet" href="./авторизация.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Авторизация</title>
  
  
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
   a,
   button,
   input,
   select,
   h1,
   h2,
   h3,
   h4,
   h5,
   * {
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
   </style>
  <title>Document</title>
</head>
<body>
  <header class="header-nav">
            <nav class="nav-container">
                <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/ab06076d8540183b2f375b55f5cc72bddfe7c347?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="logo-image" alt="DOSTAVKIN Logo" />
                <button class="nav-home" onclick="window.location.href='index.php'">Главная</button>
                <button class="nav-services" onclick="window.location.href='услуги.php'">Услуги</button>
                <button class="nav-news"onclick="window.location.href='новости.php'">Новости</button>
                <button class="nav-support">Поддержка</button>
                <button class="nav-account"onclick="window.location.href='<?php echo isset($_SESSION['user_id']) ? 'лк.php' : 'авторизация.php'; ?>'">Личные кабинет</button>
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
                <button class="btv4" onclick="window.location.href='index.php'">О компании</button>
                  <button class="btv5"onclick="window.location.href='новости.php'">Новости</button>
                    <button class="btv6">Контакты</button>
                      <button class="btv7">Полезная информация</button>
                        <div class="div8">О доставке</div>
                          <div class="div9">Социальные сети</div>
                            <button class="btv10">Калькулятор</button>
                              <button class="btv11"onclick="window.location.href='услуги.php'">Услуги</button>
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
      <div id='vhod' class='vhod'>Вход в личный кабинет</div>
      <form action="auth/login.php" method="POST">
        <input type="text" id='login' class='login' placeholder="Логин" required>
        <input type="password" id='password' class='password' placeholder="Пароль" required>
        <button type="button" class="toggle-password" onclick="togglePassword()">
        👁️
        </button>
        <button type="button" class="login-btv">
          Войти
        </button>
        </form>
        <a href="#" class="passmiss">Забыли пароль?</a>
        <label class="registr">Нет личного кабинета?</label>
        <a href="регистрация.php" class="reg">Зарегистрироваться</a>
    </div>
                        
    
  </div>
  
</body>
<script>
// Функция валидации полей ввода при нажатии на кнопку "Войти"
function validateForm() {
    const login = document.getElementById('login');
    const password = document.getElementById('password');
    let isValid = true;

    // Сброс предыдущих стилей ошибок
    resetErrors();

    // Валидация логина
    if (!login.value.trim()) {
        showError(login, 'Поле логина не может быть пустым');
        isValid = false;
    } else if (login.value.trim().length < 3) {
        showError(login, 'Логин должен содержать минимум 3 символа');
        isValid = false;
    } else if (!/^[a-zA-Z0-9_]+$/.test(login.value.trim())) {
        showError(login, 'Логин может содержать только буквы, цифры и символ подчеркивания');
        isValid = false;
    }

    // Валидация пароля
    if (!password.value) {
        showError(password, 'Поле пароля не может быть пустым');
        isValid = false;
    } else if (password.value.length < 6) {
        showError(password, 'Пароль должен содержать минимум 6 символов');
        isValid = false;
    }

    // Если форма валидна, можно отправить данные
    if (isValid) {
        // Здесь можно добавить отправку формы
        alert('Форма успешно отправлена!');
         window.location.href = 'лк.php'; // Перенаправление после успешной авторизации
    }

    return isValid;
}

// Функция показа ошибки
function showError(input, message) {
    // Добавляем красную рамку
    input.style.border = '2px solid #ff4444';
    input.style.backgroundColor = '#fff5f5';
    
    // Создаем или обновляем элемент с сообщением об ошибке
    let errorElement = input.parentNode.querySelector('.error-message');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        input.parentNode.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
    errorElement.style.color = '#ff4444';
    errorElement.style.fontSize = '12px';
    errorElement.style.marginTop = '5px';
    errorElement.style.marginLeft = '5px';
}

// Функция сброса ошибок
function resetErrors() {
    const inputs = document.querySelectorAll('.login, .password');
    inputs.forEach(input => {
        input.style.border = '1px solid #575757';
        input.style.backgroundColor = '#ffffff';
        
        const errorElement = input.parentNode.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    });
}

// Функция для сброса ошибок при вводе (опционально)
function setupInputListeners() {
    const inputs = document.querySelectorAll('.login, .password');
    
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            // Сбрасываем стиль ошибки при вводе
            this.style.border = '1px solid #575757';
            this.style.backgroundColor = '#ffffff';
            
            const errorElement = this.parentNode.querySelector('.error-message');
            if (errorElement) {
                errorElement.remove();
            }
        });
    });
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    setupInputListeners();
    
    // Назначаем функцию валидации на кнопку входа
    const loginButton = document.querySelector('.login-btv');
    loginButton.addEventListener('click', function(e) {
        e.preventDefault(); // Предотвращаем стандартное поведение
        validateForm();
    });
    
    // Также можно добавить валидацию при нажатии Enter в полях ввода
    const inputs = document.querySelectorAll('.login, .password');
    inputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                validateForm();
            }
        });
    });
});

// Остальной существующий код для других функций...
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

// Закрытие попапа при клике вне его
document.addEventListener('click', function(e) {
    if (isOpen && !popup.contains(e.target) && e.target !== supportButton) {
        popup.style.display = 'none';
        isOpen = false;
    }
});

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
</script>
</html>