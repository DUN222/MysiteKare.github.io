<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Туры в Карелию — Маршруты и приключения</title>
  <meta name="description" content="Авторские туры по Карелии. Озера, водопады, мраморные каньоны и северная природа. Бронируйте маршруты онлайн.">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ========== HEADER / NAV ========== -->
  <header class="sticky-top">
    <!-- Добавили класс custom-navbar -->
    <nav class="navbar navbar-expand-lg custom-navbar shadow-sm">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="index.php">
          <i class="bi bi-tree-fill fs-3"></i>
          <span class="fw-bold">Карелия<span class="text-accent">Тур</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Меню">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
            <li class="nav-item">
              <a class="nav-link text-white" href="#hero">Главная</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#features">Почему мы</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#routes">Маршруты</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#gallery">Галерея</a>
            </li>
            <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
              <a class="btn btn-accent px-4 fw-semibold" href="#booking">
                Забронировать
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main>

    <!-- ========== HERO ========== -->
    <section id="hero" class="hero-section d-flex align-items-center text-white">
      <div class="container py-5 position-relative z-1">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <span class="badge badge-soft mb-3 px-3 py-2 rounded-pill">Откройте северную сказку</span>
            <h1 class="display-3 fw-bold mb-4 text-shadow">Незабываемые маршруты по Карелии</h1>
            <p class="lead mb-5 opacity-90 max-w-600 text-shadow">
              Сказочные леса, бескрайние озера, водопады и мраморные каньоны. 
              Авторские туры для тех, кто ищет настоящие приключения.
            </p>
            <div class="d-flex flex-column flex-sm-row gap-3">
              <a href="#routes" class="btn btn-accent btn-lg px-4 py-3 fw-semibold">
                <i class="bi bi-map-fill me-2"></i>Смотреть маршруты
              </a>
              <a href="#booking" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                Оставить заявку
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== ПРЕИМУЩЕСТВА ========== -->
    <section id="features" class="py-5 bg-surface-soft">
      <div class="container py-4">
        <div class="row g-4 text-center">
          <div class="col-md-4">
            <div class="feature-box p-4">
              <div class="feature-icon mb-3 mx-auto">
                <i class="bi bi-compass"></i>
              </div>
              <h5 class="fw-bold">Авторские маршруты</h5>
              <p class="text-muted small mb-0">Мы не возим по шаблону. Каждый маршрут — это уникальный опыт и лучшие локации.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-box p-4">
              <div class="feature-icon mb-3 mx-auto">
                <i class="bi bi-people-fill"></i>
              </div>
              <h5 class="fw-bold">Малые группы</h5>
              <p class="text-muted small mb-0">До 8 человек в группе. Никакой толпы, только комфорт и внимание гида.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-box p-4">
              <div class="feature-icon mb-3 mx-auto">
                <i class="bi bi-shield-check"></i>
              </div>
              <h5 class="fw-bold">Полная безопасность</h5>
              <p class="text-muted small mb-0">Опытные инструкторы, проверенное снаряжение и страховка на всё время тура.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== МАРШРУТЫ ========== -->
    <section id="routes" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Популярные маршруты</h2>
          <p class="text-muted">Выберите приключение по душе</p>
        </div>

        <div class="row g-4">
          <!-- Маршрут 1 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm route-card">
              <img src="img/ruskeala.jpg" class="card-img-top route-img" alt="Мраморный каньон">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-light text-dark border">1 день</span>
                  <span class="fw-bold text-accent">3 500 ₽</span>
                </div>
                <h5 class="card-title fw-bold">Мраморный каньон Рускеала</h5>
                <p class="card-text text-muted small">Погрузитесь в атмосферу горного парка с изумрудной водой и мраморными скалами.</p>
                <a href="#booking" class="btn btn-outline-accent w-100 mt-2">Забронировать</a>
              </div>
            </div>
          </div>

          <!-- Маршрут 2 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm route-card">
              <img src="img/ruskeala-path.jpg" class="card-img-top route-img" alt="Тропа Рускеала">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-light text-dark border">2 дня</span>
                  <span class="fw-bold text-accent">7 900 ₽</span>
                </div>
                <h5 class="card-title fw-bold">Тропы Горного парка</h5>
                <p class="card-text text-muted small">Прогулки по деревянным настилам вдоль отвесных скал и бирюзовых озер.</p>
                <a href="#booking" class="btn btn-outline-accent w-100 mt-2">Забронировать</a>
              </div>
            </div>
          </div>

          <!-- Маршрут 3 -->
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm route-card">
              <img src="img/ladoga.jpg" class="card-img-top route-img" alt="Ладожские шхеры">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-light text-dark border">3 дня</span>
                  <span class="fw-bold text-accent">12 500 ₽</span>
                </div>
                <h5 class="card-title fw-bold">Ладожские шхеры</h5>
                <p class="card-text text-muted small">Сказочные острова, скалы и кристально чистые озера. Идеально для фотосессий.</p>
                <a href="#booking" class="btn btn-outline-accent w-100 mt-2">Забронировать</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== ГАЛЕРЕЯ ========== -->
    <section id="gallery" class="py-5 bg-dark text-white">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Атмосфера Карелии</h2>
          <p class="text-white-50">Вдохновляйтесь перед поездкой</p>
        </div>
        <div class="row g-3">
          <div class="col-6 col-md-3">
            <img src="img/ruskeala.jpg" class="img-fluid gallery-img rounded" alt="Карелия 1">
          </div>
          <div class="col-6 col-md-3">
            <img src="img/ruskeala-path.jpg" class="img-fluid gallery-img rounded" alt="Карелия 2">
          </div>
          <div class="col-6 col-md-3">
            <img src="img/ladoga.jpg" class="img-fluid gallery-img rounded" alt="Карелия 3">
          </div>
          <div class="col-6 col-md-3">
            <img src="img/sunset.jpg" class="img-fluid gallery-img rounded" alt="Карелия 4">
          </div>
        </div>
      </div>
    </section>

    <!-- ========== ФОРМА БРОНИРОВАНИЯ ========== -->
    <section id="booking" class="py-5 bg-surface-soft">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0 pe-lg-5">
            <h2 class="fw-bold mb-3 display-6">Готовы к приключениям?</h2>
            <p class="text-muted mb-4 fs-5">Оставьте заявку, и мы свяжемся с вами для подбора идеального маршрута.</p>
            <i class="bi bi-signpost-split display-1 text-accent opacity-50 d-none d-lg-block"></i>
          </div>
          <div class="col-lg-6">
            <div class="card border-0 shadow-lg form-card p-4 p-md-5">
              <form id="bookingForm" novalidate>
                <div class="mb-3">
                  <label for="name" class="form-label fw-semibold">Ваше имя</label>
                  <input type="text" class="form-control form-control-lg bg-light" id="name" required>
                </div>
                <div class="mb-3">
                  <label for="phone" class="form-label fw-semibold">Телефон</label>
                  <input type="tel" class="form-control form-control-lg bg-light" id="phone" placeholder="+7 (999) 123-45-67" required>
                </div>
                <div class="mb-4">
                  <label for="routeSelect" class="form-label fw-semibold">Интересующий маршрут</label>
                  <select class="form-select form-select-lg bg-light" id="routeSelect" required>
                    <option value="" selected disabled>Выберите маршрут</option>
                    <option value="ruskeala">Мраморный каньон Рускеала</option>
                    <option value="path">Тропы Горного парка</option>
                    <option value="ladoga">Ладожские шхеры</option>
                  </select>
                </div>
                <button type="submit" class="btn btn-accent btn-lg w-100 fw-semibold">
                  <i class="bi bi-send-fill me-2"></i>Отправить заявку
                </button>
              </form>

              <div id="successMessage" class="text-center d-none py-4">
                <i class="bi bi-check-circle-fill text-success display-3 mb-3"></i>
                <h4 class="fw-bold">Заявка отправлена!</h4>
                <p class="text-muted mb-0">Мы свяжемся с вами в ближайшее время.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ========== FOOTER ========== -->
  <footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="fw-bold mb-3">
            <i class="bi bi-tree-fill me-2"></i>КарелияТур
          </h5>
          <p class="small text-white-50 mb-0">
            Организация авторских туров по Карелии. Открываем красоту севера с 2015 года.
          </p>
        </div>
        <div class="col-md-4">
          <h6 class="fw-semibold mb-3">Контакты</h6>
          <ul class="list-unstyled small text-white-50">
            <li class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i>г. Петрозаводск, наб. Варкауса, 1</li>
            <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i>+7 (999) 000-00-00</li>
            <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i>info@kareliatour.ru</li>
          </ul>
        </div>
        <div class="col-md-4">
          <h6 class="fw-semibold mb-3">Соцсети</h6>
          <div class="d-flex gap-3 fs-4">
            <a href="#" class="text-white-50 hover-white"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white-50 hover-white"><i class="bi bi-telegram"></i></a>
            <a href="#" class="text-white-50 hover-white"><i class="bi bi-youtube"></i></a>
            <a href="#" class="text-white-50 hover-white"><i class="bi bi-vk"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <div class="text-center small text-white-50">
        © 2026 КарелияТур. Все права защищены.
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>