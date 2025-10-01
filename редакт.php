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
  <link rel="stylesheet" href="./редакт.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Личный кабинет Редактирование</title>
  
  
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
                <button class="nav-services" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">Услуги</button>
                <button class="nav-news"onclick="window.location.href='новости.php'">Новости</button>
                <button class="nav-support">Поддержка</button>
                <button class="nav-account"onclick="window.location.href='авторизация.php'">Личные кабинет</button>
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
     <div class="edit-container">
    <h1 class="edit-title">Личный кабинет</h1>
    
    <div class="edit-grid">
      <!-- Боковое меню -->
      <div class="sidebar-menu">
        <button class="menu-item" onclick="showSection('history')">История доставок</button>
        <button class="menu-item active" onclick="showSection('edit')">Редактировать</button>
        <button class="menu-item" onclick="showSection('logout')">Выход</button>
      </div>
      
      <!-- Основной контент -->
      <div class="edit-content">
        <!-- Секция редактирования -->
        <div id="edit-section" class="content-section">
          <h2 class="section-title">Редактирование профиля</h2>
          
          <div class="photo-section">
            <div class="photo-placeholder">
              Фото пользователя
            </div>
            <button class="photo-btn">Запросить фото</button>
          </div>
          
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Имя</label>
              <input type="text" class="form-input" value="Иван">
            </div>
            
            <div class="form-group">
              <label class="form-label">Фамилия</label>
              <input type="text" class="form-input" value="Иванов">
            </div>
            
            <div class="form-group">
              <label class="form-label">Отчество</label>
              <input type="text" class="form-input" value="Иванович">
            </div>
            
            <div class="form-group">
              <label class="form-label">Номер телефона</label>
              <input type="tel" class="form-input" value="+7 (435) 345-22-33">
            </div>
            
            <div class="form-group full-width">
              <label class="form-label">Почта</label>
              <input type="email" class="form-input" value="local@gmail.com">
            </div>
            
            <div class="form-group full-width">
              <label class="form-label">Пароль</label>
              <input type="password" class="form-input" value="••••••••">
            </div>
          </div>
          
          <h3 class="section-title">Адрес</h3>
          
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Город</label>
              <input type="text" class="form-input" value="Москва">
            </div>
            
            <div class="form-group">
              <label class="form-label">Улица</label>
              <input type="text" class="form-input" value="Ленина">
            </div>
            
            <div class="form-group">
              <label class="form-label">Почтовый индекс</label>
              <input type="text" class="form-input" value="434364">
            </div>
            
            <div class="form-group full-width">
              <label class="form-label">Загрузить фото паспорта</label>
              <input type="file" class="form-input" style="padding: 12px 15px;">
            </div>
          </div>
          
          <button class="save-btn">Сохранить</button>
        </div>
        
        <!-- Секция истории доставок -->
        <div id="history-section" class="content-section history-section">
          <h2 class="section-title">История доставок</h2>
          <p style="text-align: center; padding: 40px; color: #666;">
            Здесь будет отображаться история ваших доставок
          </p>
        </div>
        
        <!-- Секция выхода -->
        <div id="logout-section" class="content-section logout-section">
          <h2 class="section-title">Выход из системы</h2>
          <p style="margin-bottom: 30px; font-size: 18px; color: #666;">
            Вы уверены, что хотите выйти из системы?
          </p>
            <button class="logout-btn" onclick="window.location.href='logout.php'">Выйти</button>
        </div>
      </div>
    </div>
  </div>
                        
    
  </div>
  
</body>
<script>
// Функция для переключения секций
function showSection(sectionName) {
  // Скрыть все секции
  document.querySelectorAll('.content-section').forEach(section => {
    section.style.display = 'none';
  });
  
  // Показать выбранную секцию
  document.getElementById(sectionName + '-section').style.display = 'block';
  
  // Обновить активный пункт меню
  document.querySelectorAll('.menu-item').forEach(item => {
    item.classList.remove('active');
  });
  event.target.classList.add('active');
}

// Инициализация - показать секцию редактирования по умолчанию
document.addEventListener('DOMContentLoaded', function() {
  showSection('edit');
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
</html>