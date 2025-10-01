<?php 
session_start();

// Если пользователь уже авторизован, перенаправляем в личный кабинет
if (isset($_SESSION['user_id'])) {
    header('Location: лк.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Georama:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Gilroy:wght@700&display=swap" rel="stylesheet">
    <title>DOSTAVKIN - Доставка грузов</title>
</head>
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
</style>
<body>
    <div class="main-container">
        <header class="header-nav">
            <nav class="nav-container">
                <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/ab06076d8540183b2f375b55f5cc72bddfe7c347?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="logo-image" alt="DOSTAVKIN Logo" />
                <button class="nav-home" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">Главная</button>
                <button class="nav-services" onclick="window.location.href='услуги.php'">Услуги</button>
                <button class="nav-news"onclick="window.location.href='новости.php'">Новости</button>
                <button class="nav-support">Поддержка</button>
                <button class="nav-account"onclick="window.location.href='<?php echo isset($_SESSION['user_id']) ? 'лк.php' : 'авторизация.php'; ?>'">Личные кабинет</button>
            </nav>
        </header>

        <main>
            <section class="hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">
                        Отправляйте грузы<br />
                        вместе с нами
                    </h1>
                    <p class="hero-subtitle">
                        Доставим ваш груз быстро и безопасно
                    </p>
                    <div class="hero-buttons">
                        <button class="btn-calculate"onclick="window.location.href='калькулятор.php'">
                            Рассчитать стоимость
                        </button>
                        <button class="btn-services" onclick="window.location.href='услуги.php'">Наши услуги</button>
                    </div>
                    <button class="btn-online-stores"onclick="window.location.href='доставкадляинтмаг.php'">
                        Доставка для онлайн-магазинов
                    </button>
                </div>
                <button class="hero-decoration-button" aria-label="Действие кнопки" id="supportButton">
                    <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/ab09623c527e7316450ff1f5cdac2e03c3019676?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" alt="Кнопка" class="hero-decoration-icon" />
                </button>
                <div class="support-popup" id="supportPopup">
                    <div class="popup-arrow"></div>
                    <div class="popup-content">
                        <h3>Поддержка</h3>
                        <textarea placeholder="Введите текст..."></textarea>
                        <button class="submit-btn">Отправить</button>
                    </div>
            </section>

            <section class="features-section">
                <div class="features-grid">
                    <div class="feature-column">
                        <article class="feature-card">
                            <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/e79973a74ce5b3731f085fc26f81380fa5656fb7?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="feature-icon" alt="Global delivery icon" />
                            <h3 class="feature-title">
                                Доставим в любую точку мира
                            </h3>
                            <p class="feature-description">
                                Мы готовы помогать вам в любой ситуации
                            </p>
                        </article>
                    </div>
                    <div class="feature-column">
                        <article class="feature-card-1">
                            <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/c3014f7bede4a5cff56f2a06d5782ab1de87fcf1?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="feature-icon" alt="Fast delivery icon" />
                            <h3 class="feature-title">
                                Быстро и надежно
                            </h3>
                            <p class="feature-description">
                                Всегда доставим быстро и надежно
                            </p>
                        </article>
                    </div>
                    <div class="feature-column">
                        <article class="feature-card">
                            <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/73acca2535daf6c97a61b7971bfa3d079ca8a531?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="feature-icon" alt="Guarantee icon" />
                            <h3 class="feature-title">Гарантия</h3>
                            <p class="feature-description">
                                Мы предлагаем гарантию на ваш груз
                            </p>
                        </article>
                    </div>
                    <div class="feature-column">
                        <article class="feature-card">
                            <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/8a6c94c7cbb9cc43b4621c84b22048c414b8826d?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="feature-icon" alt="Quality check icon" />
                            <h3 class="feature-title">
                                Качественная проверка
                            </h3>
                            <p class="feature-description">
                                Каждый груз мы тщательно проверяем на каждой его стадии перевозки
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="about-section">
                <div class="about-container">
                    <div class="about-grid">
                        <div class="about-main-column">
                            <div class="about-content">
                                <div class="about-inner-grid">
                                    <div class="about-text-column">
                                        <div class="about-text-content">
                                            <h2 class="company-name">DOSTAVKIN</h2>
                                            <div class="company-info">
                                                <h3 class="company-tagline">
                                                    МЫ ГОТОВЫ ПОМОГАТЬ ВАМ КАЖДЫЙ ДЕНЬ
                                                </h3>
                                                <p class="company-description">
                                                    <span style="color: rgba(0, 0, 0, 1)">DOSTAVKIN</span>
                                                    <span style="font-family: Georama, -apple-system, Roboto, Helvetica, sans-serif; font-weight: 400; color: rgba(87, 87, 87, 1);">
                                                        предоставляет вам качественную и быструю доставку, но множество других услуг.
                                                    </span>
                                                    <br />
                                                    <span style="font-family: Georama, -apple-system, Roboto, Helvetica, sans-serif; font-weight: 400; color: rgba(87, 87, 87, 1);">
                                                        Мы работаем не только с обычными клиентами, но и с онлайн магазинами.
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="service-card-column">
                                        <article class="service-card">
                                            <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/171f4f0ee54478ccf88ae72a51edec65fd867ded?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="service-card-image" alt="Delivery method" />
                                            <div class="service-card-content">
                                                <h4 class="service-card-title">
                                                    Способ доставки
                                                </h4>
                                                <p class="service-card-text">
                                                    Наш сервис доступен во множестве интернет-магазинов – при оформлении заказа достаточно выбрать доставку через нас, и мы позаботимся о быстрой и безопасной транспортировке.
                                                </p>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="about-side-column">
                            <article class="side-service-card">
                                <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/d9f18a50c5b6eae8a252cfb95a82efdf12a93760?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="service-card-image" alt="Our services" />
                                <div class="service-card-content">
                                    <h4 class="service-card-title">Ради ващего спокойствия</h4>
                                    <p class="service-card-text">
                                        Наша компания организует перевозку грузов и посылок через проверенных транспортных партнеров. Вам достаточно выбрать нашу услугу при оформлении отправления, а мы возьмем на себя планирование маршрута, контроль сроков и безопасную транспортировку.
                                    </p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>

            <section class="company-details-section">
                <h2>О компании</h2>
                <h3 class="section-title">Экспресс-доставка</h3>
                <div class="detailed-description">
                    Экспресс-доставка – одно из ключевых направлений в логистике, отличающееся от стандартных перевозок акцентом на скорость. В то время как многие компании специализируются на сборных и крупногабаритных грузах, Dostavkin делает ставку на минимальные сроки доставки благодаря оптимизированным маршрутам и отлаженным процессам.
                    <br /><br />
                    Мы перевозим документы, посылки и небольшие грузы как для частных клиентов, так и для бизнеса. Если вам нужна срочная доставка, Dostavkin оперативно решит эту задачу.
                    <br /><br />
                    Dostavkin – надежный партнер в сфере экспресс-доставки, заслуживший доверие клиентов в России и за рубежом. Наш опыт и<br />
                    современные логистические решения позволяют предлагать полный спектр услуг. Мы доставляем грузы в более чем 200 стран, обеспечивая скорость и надежность.
                    <br /><br />
                    <span style="font-weight: 700; color: rgba(0, 0, 0, 1)">
                        Почему выбирают нас?
                    </span>
                    <br />
                    <ul>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Скорость – развитая логистическая сеть позволяет доставлять отправления за 1–3 рабочих дня в зависимости от направления.
                            </span>
                        </li>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Безопасность – гарантируем сохранность груза и соблюдение сроков.
                            </span>
                        </li>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Отслеживание – контроль перемещения посылки в режиме реального времени.
                            </span>
                        </li>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Гибкость – удобные варианты отправки и получения.
                            </span>
                        </li>
                    </ul>
                    <br />
                    <span style="font-weight: 700; color: rgba(0, 0, 0, 1)">
                        Как это работает?
                    </span>
                    <br />
                    <ul>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Вы оформляете заказ, указывая параметры груза и адреса.
                            </span>
                        </li>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Передаете отправление курьеру Dostavkin или в один из наших пунктов приема.
                            </span>
                        </li>
                        <li>
                            <span style="color: rgba(0, 0, 0, 1)">
                                Мы доставляем груз в указанные сроки, а вы можете следить за его движением онлайн.
                            </span>
                        </li>
                    </ul>
                    <br />
                    Экспресс-доставка от Dostavkin – это не просто скорость, а комплексный сервис с широкой географией, индивидуальным подходом и передовыми технологиями. Доверьте нам свои грузы – и убедитесь в качестве нашего сервиса!
                </div>
            </section>

            <div class="divider"></div>
        </main>

        <footer class="footer">
            <div class="footer-container">
                <div class="footer-grid">
                    <div class="footer-links-column">
                        <div class="footer-links-container">
                            <div class="footer-links-grid">
                                <div class="footer-link-group">
                                    <div class="footer-links-list">
                                        <h4 class="footer-section-title">О нас</h4>
                                        <a href="#" class="footer-link">О компании</a>
                                        <a href="новости.php" class="footer-link">Новости</a>
                                        <a href="#" class="footer-link">Контакты</a>
                                        <a href="#" class="footer-link">Полезная информация</a>
                                    </div>
                                </div>
                                <div class="footer-link-group">
                                    <div class="footer-links-list">
                                        <h4 class="footer-section-title">О доставке</h4>
                                        <a href="#" class="footer-link">Калькулятор</a>
                                        <a href="услуги.php" class="footer-link">Услуги</a>
                                        <a href="#" class="footer-link">Таможня</a>
                                        <a href="международныегруз.php" class="footer-link">Международная доставка</a>
                                    </div>
                                </div>
                                <div class="footer-link-group">
                                    <div class="social-links-section">
                                        <h4 class="social-title">
                                            Социальные сети
                                        </h4>
                                        <div class="social-links">
                                            <a href="#" class="social-link">
                                                <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/7c4f3cf927180e9bc722e957eb6a5edc6bff8c40?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="social-icon" alt="Telegram" />
                                                <span>Telegrame</span>
                                            </a>
                                            <a href="#" class="social-link">
                                                <img src="https://cdn.builder.io/api/v1/image/assets/TEMP/17e0128ac43321cc0d15d792191407447de3dcf0?placeholderIfAbsent=true&apiKey=a3b132d67e0241d9864369c51cd6dc34" class="social-icon" alt="VKontakte" />
                                                <span>Вконтакте</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer-disclaimer-column">
                        <p class="footer-disclaimer">
                            Указанная стоимость услуг основана на предоставленной Вами информации, а также стандартных тарифах Dostavkin и может уменьшиться или увеличиться после уточнения параметров Вашего груза. Транзитное время указывается ориентировочно. Фактическое транзитное время может отличаться. Разница зависит от времени приема груза, дополнительных услуг, характеристик отправленного груза и/или требований регулирующих органов. Dostavkin не несет ответственность за разницу между значениями ориентировочного и фактического транзитного времени.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
<script>
const button = document.querySelector('.hero-decoration-button');
let lastScrollY = window.scrollY;
function updateButton() {
    const scrollY = window.scrollY;
    button.style.transform = `translateY(${scrollY}px)`;
    lastScrollY = scrollY;
    requestAnimationFrame(updateButton);
}
window.addEventListener('scroll', () => {
    requestAnimationFrame(updateButton);
});
updateButton();

document.addEventListener('DOMContentLoaded', function() {
  const header = document.querySelector('.header-nav');
  const hideAt = 2400;
  function checkScroll() {
    console.log('Текущая позиция прокрутки:', window.scrollY);
    if (window.scrollY > hideAt) {
      header.classList.add('hidden');
    } else {
      header.classList.remove('hidden');
    }
  }
  checkScroll();
  window.addEventListener('scroll', checkScroll);
  setTimeout(() => {
    console.log('Полная высота документа:', document.body.scrollHeight);
  }, 1000);
});
document.querySelector('.nav-home').addEventListener('click', function(e) {
    e.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});
// Управление отображением окна
const supportBtn = document.getElementById('supportButton');
const supportPopup = document.getElementById('supportPopup');

supportBtn.addEventListener('click', function(e) {
  e.stopPropagation();
  supportPopup.style.display = supportPopup.style.display === 'block' ? 'none' : 'block';
});

// Закрытие при клике вне окна
document.addEventListener('click', function(e) {
  if (!supportPopup.contains(e.target) && e.target !== supportBtn) {
    supportPopup.style.display = 'none';
  }
});

</script>
</html>
