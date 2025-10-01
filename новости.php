<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./новости2.css">
  <link rel="stylesheet" href="./новости.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Новости</title>
  
  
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
                <button class="nav-services"onclick="window.location.href='услуги.php'">Услуги</button>
                <button class="nav-news"onclick="window.location.href='новости.php'"onclick="window.scrollTo({top: 0, behavior: 'smooth'})"> Новости</button>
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
                                  <button class="btv13"onclick="window.location.href='услуги.php'">Международная доставка</button>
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
                      
                        <button class="btv19"onclick="window.location.href='услуги.php'">Международная доставка</button>
                          <div class="div20">Новости в компании</div>
                            <button class="btv21"onclick="window.location.href='новости.php'"> Новости </button>
                              <button class="btv22"onclick="window.location.href='полезнаяинфа.php'"> Полезная информация</button>
                                <div class="div23">/</div>
                                    <button class="btv24">Доставка для интернет-магазина</button>
                                      <button class="btv25">Спецпредложения</button>
                                        <button class="btv26">Условия доставки</button>
                                          <button class="btv27">Полезная информация</button>
                                            <button class="btv28">Экспресс-доставка</button>
    <button class="btv29">Доставка тяжелых грузов</button>
      <button class="btv30">Негабаритный груз</button>
        <button class="btv31">Международные грузоперевозки</button>
          <button class="btv32">Сотрудничество</button>
            <button class="btv33">Доставка крупных грузов</button>
              <button class="btv34">Экспорт товаров</button>
                <button class="btv35">Импорт товаров</button>
                  <button class="btv36">Доп-услуги</button>
                    <button class="btv37">Условия доставки</button>
                      <button class="btv38">Новости</button>
                        <button class="btv39">С нами работают</button>
                        <section class="news-section">
    <div class="container">
        <h2 class="news-section__title">Последние новости</h2>
        <div class="news-grid">
            <article class="news-card">
                <div class="nov1"> 
                  <img class="img1" src="https://pr6.zoon.ru/bj9nULpUe3iZkVBT4O2Z8g/600x338%2Cq85/Ibz2KPHacxxeSu845KjoEAWRngXn0cMjboC90SNo58Yt5FBrRI3l3XAtjof8OJ0g85EiIWinVnrTQ5-RPq5A6PXVZ5Uo8ZdgBF7Vpm68yXWW1YriulHqxCNizy-JR0Dx9pJm4OqdrpPlSBiKlFVGEddpPN8kfU6nn8S4ugjzblPMaYQ-7Ty5zXnxaOQNFY-vufk8LfCJyRCmYiwVeVdm2j9PsYEXjwfpYWwHatKTgmXlTd1qSf_5N_TGrm4qdIAXXYJdNcAdjR70PR3gTvTQXaWoK9KTU3yvkb0Q8zmkJlZKtRoMZ2smxBMRbDnZTNf6vlczJEiYwmHkiCZZXlb-tA">
                </div>
                <div class="news-card__date">Дата публикации: 19.05.2025</div>
                <h3 class="news-card__title">Глобальная логистика нового уровня: Dostavkin расширяет складскую сеть для еще более быстрой и надежной доставки</h3>
                <p class="news-card__excerpt">В современном мире скорость и надежность доставки напрямую зависят от развитой инфраструктуры. Именно поэтому Dostavkin активно расширяет сеть складов по всему миру – чтобы гарантировать клиентам максимально быструю обработку грузов, гибкость хранения и ускоренную доставку в любую точку планеты.</p>
                <a href="#" class="news-card__link">ПОДРОБНЕЕ</a>
            </article>
            <article class="news-card">
                <div>
                  <img class="img2" src="https://avatars.mds.yandex.net/i?id=dcbc2bded3315e58a14907b63bec270a2dc1fb4d-4868622-images-thumbs&n=13">
                </div>
                <div class="news-card__date">Дата публикации: 19.05.2025</div>
                <h3 class="news-card__title">Dostavkin внедряет инновационные способы доставки — теперь ваш груз можно получить любым удобным способом!</h3>
                <p class="news-card__excerpt">В современной логистике универсальность — ключ к успеху. Dostavkin постоянно расширяет спектр способов доставки, чтобы клиенты могли получать грузы максимально быстро, удобно и экономично.</p>
                <a href="#" class="news-card__link">ПОДРОБНЕЕ</a>
            </article>

        </div>
    </div>
</section>
                        
    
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