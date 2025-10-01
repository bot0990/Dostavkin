<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./vars2.css">
  <link rel="stylesheet" href="./лк.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Личный кабинет</title>
  
  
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
    <h1 class="lk">Личный кабинет</h1>
    <div class="rectangle-12">
      <img class="foto" src="C:\Users\molod\Desktop\Практика 09.01\Dostavkin\img\photo.png"/>
      <span id="FIO" class="FIO">Иванов Иван Иванович</span>
        <div class="email">Почта:</div>
          <span id="email" class="emaillk">local@gmail.com</span>
        <div class="nomer">Номер телефона:</div>
          <span id="nomer" class="nomerlk">+74353452233</span>
        <div class="index">Почтовый индекс:</div>
          <span id="index" class="indexlk">434364</span>
        <div class="tire"></div>
        <h1 class="dok">Документы</h1>
          <div class="passport">Паспорт</div>
          <div class="seriapassport">Серия:</div>
           <span id="seria" class="seriapassport1">4235</span>
          <div class="nomerpassport">Номер:</div>
           <span id="nomer" class="nomerpassport1">435634</span>
    </div>
    <div class="menu">
      <button class="hist"onclick="window.location.href='редакт.php'">История доставок</button>

      <button class="redakt"onclick="window.location.href='редакт.php'">Редактирование</button>

      <button class="exit"onclick="window.location.href='редакт.php'">Выход</button>
    </div>
  </div>
  
</body>
<script>
window.addEventListener('scroll', () => {
    const button = document.querySelector('.supbut');
    let scrollY = window.scrollY;
    let newTop = 950 + scrollY * 0.2; 
    if (newTop > window.innerHeight - 150) newTop = window.innerHeight - 150;
    button.style.top = newTop + 'px';
});

const supportButton = document.querySelector('.supbut');
const popup = document.getElementById('supportPopup');
const closeBtn = popup.querySelector('.close-btn');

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

closeBtn.addEventListener('click', () => {
  popup.style.display = 'none';
  isOpen = false;
});

popup.addEventListener('click', (e) => {
  if (e.target === popup) {
    popup.style.display = 'none';
    isOpen = false;
  }
});
</script>
</html>