<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./vars2.css">
  <link rel="stylesheet" href="./доставкатяжгрузов.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Доставка тяжелых грузов</title>
  
  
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
    <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/ab09623c527e7316450ff1f5cdac2e03c3019676?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="support_button"/>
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
    <img class="image-6" src="https://img.freepik.com/premium-photo/world-wide-cargo-transport-concept-3d-rendering_256339-1812.jpg?size=626&ext=jpg" />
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
                    <div class="rectangle-11"></div>
                      <div class="rectangle-12"></div>
                        <button class="btv19"onclick="window.location.href='услуги.php'">Международная доставка</button>
                          <div class="div20">Доставка тяжелых грузов</div>
                            <button class="btv21"onclick="window.location.href='доставкатяжгрузов.php'">Доставка тяжелых грузов </button>
                              <button class="btv22"onclick="window.location.href='услуги.php'">Услуги</button>
                                <div class="div23">/</div>
                                  <div class="dostavkin">Доставка тяжелых и габаритных грузов</div>
                                    <button class="btv24"onclick="window.location.href='доставкадляинтмаг.php'">Доставка для интернет-магазина</button>
                                      <button class="btv25"onclick="window.location.href='спецпредложения.php'">Спецпредложения</button>
                                        <button class="btv26"onclick="window.location.href='условия.php'">Условия доставки</button>
                                          <button class="btv27"onclick="window.location.href='полезнаяинфа.php'">Полезная информация</button>
                                            <button class="btv28"onclick="window.location.href='экспресс.php'">Экспресс-доставка</button>
    <div class="dostavkin-dostavkin-200-dostavkin">
      Надёжные перевозки любого тоннажа. От строительных материалов до промышленного оборудования.
      <br />
      <br />
     Перевезти массивный, тяжёлый или нестандартный груз? Команда «Dostavkin» готова взять на себя все сложности! Мы специализируемся на доставке грузов любого веса и размера, обеспечивая сохранность, своевременность и профессиональный подход на каждом этапе.
      <br />
      <br />
      Наш девиз: Ваш груз — наша забота!
      <br />
      <br />
      Что мы доставляем? (сфера применения)
      <br />
      <br />
      📍Строительные и отделочные материалы: гипсокартон, кирпич, плитка, сыпучие смеси, пиломатериалы.
      <br />
      <br />
      📍Промышленное и торговое оборудование: станки, холодильные витрины, вендинговые аппараты.
      <br />
      <br />
      📍Мебель: корпусная и мягкая мебель, шкафы-купе, кухонные гарнитуры, матрасы.
      <br />
      <br />
      📍Бытовая техника: холодильники, стиральные машины, духовые шкафы.
      <br />
      <br />
      📍Спортивный инвентарь: тренажёры, бильярдные столы, батуты.
      <br />
      <br />
      📍Сейфы, банкоматы и металлоконструкции.
      <br />
      <br />
      Готовы перевезти тяжелый груз без хлопот?
      <br />
      <button class="btvzak"onclick="window.location.href='оформлениедоставки.php'">РАССЧИТАТЬ СТОИМОСТЬ ДОСТАВКИ 
      </button>
      <div class="konsl">
      *Или проконсультируйтесь по телефону: 📞 8 (800) 123-45-67*
      </div>
      <div class="dostavkin-dostavkin-201-dostavkin">
      <br />
      <br />
      FAQ (ответы на частые вопросы):
      <br />
      <br />
      📱Вопрос: Можно ли заказать доставку с подъёмом на этаж?
      <br />
      <br />
      💬Ответ: Конечно! Мы предоставляем услуги профессиональных грузчиков и имеем оборудование для подъёма грузов на нужный этаж (при наличии лифта или по лестнице).
      <br />
      <br />
      📱Вопрос: Что делать, если у меня нет грузового лифта?
      <br />
      <br />
      💬Ответ: Наши грузчики поднимут груз по лестнице с помощью специальных приспособлений. Стоимость рассчитывается исходя из этажности и веса.
      <br />
      <br />
      📱Вопрос: Вы оказываете услуги упаковки?
      <br />
      <br />
      💬Ответ: Да, мы можем предоставить защитную упаковку (стретч-плёнку, воздушно-пузырьковую плёнку, картон) для обеспечения полной сохранности вашего груза.
      <br />
      <br />
      📱Вопрос: Как оплачиваются услуги?
      <br />
      <br />
      💬Ответ: Оплата производится наличными курьеру, банковской картой или по безналичному расчёту для юридических лиц после завершения доставки.
      <br />
      <br />
      </div>
    </div>
    <button class="btv29"onclick="window.location.href='доставкатяжгрузов.php'">Доставка тяжелых грузов</button>
      <button class="btv30"onclick="window.location.href='негабаритный.php'">Негабаритный груз</button>
        <button class="btv31"onclick="window.location.href='международныегруз.html'">Международные грузоперевозки</button>
          <button class="btv32"onclick="window.location.href='сотрудничество.php'">Сотрудничество</button>
            <button class="btv33"onclick="window.location.href='доставкакрупгрузов.php'">Доставка крупных грузов</button>
              <button class="btv34"onclick="window.location.href='экспорттоваров.php'">Экспорт товаров</button>
                <button class="btv35"onclick="window.location.href='импорттоваров.php'">Импорт товаров</button>
                  <button class="btv36"onclick="window.location.href='допуслуги.php'">Доп-услуги</button>
                    <button class="btv37"onclick="window.location.href='условия.php'">Условия доставки</button>
                      <button class="btv38"onclick="window.location.href='новости.php'">Новости</button>
                        <button class="btv39"onclick="window.location.href='спонсоры.php'">С нами работают</button>
  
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