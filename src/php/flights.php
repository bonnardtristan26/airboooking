<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flights — Air Booking</title>
  <link rel="icon" href="../../public/assets/images/icons/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" href="../../public/assets/images/icons/favicon.png">
  <link rel="apple-touch-icon" href="../../public/assets/images/icons/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-md site-header" data-bs-theme="dark">
    <div class="container-fluid px-3 px-md-4">
      <a class="navbar-brand py-0" href="index.php"><img src="../../public/assets/images/icons/logo.svg" alt="Air Booking"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <div class="navbar-nav flex-row gap-2 ms-md-4 py-3 py-md-0">
          <a class="pill" href="login.php">login</a>
          <a class="pill" href="account.php">My Bookings</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container-xl px-4 py-5">
    <form class="search d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-3" action="flights.php" method="get" data-search>
      <div class="search__bar d-flex flex-wrap flex-lg-nowrap flex-grow-1 gap-2">
        <div class="field field--from" data-city-field>
          <i data-lucide="plane-takeoff"></i>
          <span class="field__text">
            <label class="field__label" for="search-from">From</label>
            <input class="field__input" id="search-from" name="from" value="Nantes" autocomplete="off" spellcheck="false"
                   role="combobox" aria-expanded="false" aria-controls="search-from-list" aria-autocomplete="list">
          </span>
          <ul class="dropdown-menu city-menu" id="search-from-list" role="listbox"></ul>
        </div>
        <button class="swap" type="button" data-swap aria-label="Swap departure and destination"><i data-lucide="arrow-left-right"></i></button>
        <div class="field field--to" data-city-field>
          <span class="field__text">
            <label class="field__label" for="search-to">To</label>
            <input class="field__input" id="search-to" name="to" value="Ratingen" autocomplete="off" spellcheck="false"
                   role="combobox" aria-expanded="false" aria-controls="search-to-list" aria-autocomplete="list">
          </span>
          <i data-lucide="plane-landing"></i>
          <ul class="dropdown-menu city-menu" id="search-to-list" role="listbox"></ul>
        </div>
        <button class="field field--date" type="button" aria-label="Departure date" data-date-field>
          <i data-lucide="calendar-days"></i>
          <span class="field__value" data-date-label>Sat,<br>Dec19</span>
          <input type="hidden" name="date" value="2026-12-19" data-date-input>
        </button>
        <div class="dropdown field--pax-wrap">
          <button class="field field--pax w-100 h-100" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Travelers">
            <i data-lucide="user"></i>
            <dl><dt>Adult</dt><dd data-pax-label="adults">1</dd><dt>Child</dt><dd data-pax-label="children">0</dd></dl>
          </button>
          <div class="dropdown-menu dropdown-menu-end pax-menu">
            <div class="pax-row">
              <div><strong>Adults</strong><small>12 years and over</small></div>
              <div class="stepper">
                <button type="button" class="stepper__btn" data-step="adults" data-dir="-1" aria-label="Remove an adult"><i data-lucide="minus"></i></button>
                <output data-pax-value="adults">1</output>
                <button type="button" class="stepper__btn" data-step="adults" data-dir="1" aria-label="Add an adult"><i data-lucide="plus"></i></button>
              </div>
            </div>
            <div class="pax-row">
              <div><strong>Children</strong><small>2 to 11 years</small></div>
              <div class="stepper">
                <button type="button" class="stepper__btn" data-step="children" data-dir="-1" aria-label="Remove a child"><i data-lucide="minus"></i></button>
                <output data-pax-value="children">0</output>
                <button type="button" class="stepper__btn" data-step="children" data-dir="1" aria-label="Add a child"><i data-lucide="plus"></i></button>
              </div>
            </div>
            <input type="hidden" name="adults" value="1" data-pax-input="adults">
            <input type="hidden" name="children" value="0" data-pax-input="children">
          </div>
        </div>
      </div>
      <button class="search__submit align-self-center" type="submit" aria-label="Search flights"><i data-lucide="search"></i></button>
    </form>

    <section class="d-grid gap-3 mt-4" aria-label="Available flights">
        <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
          <div class="airline-logo"><img src="../../public/assets/images/airlines/germany/lufthansa.png" alt="Lufthansa"></div>
          <div class="trip-card__dest">
            <p class="trip-card__city" data-dest>Ratingen</p>
            <p class="trip-card__price">65€</p>
            <p class="trip-card__per">per traveler</p>
          </div>
          <div class="trip-card__takeoff">
            <div class="takeoff">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <span class="takeoff__label">Take off at</span>
              <span class="takeoff__time">8H20<small>AM</small></span>
            </div>
          </div>
          <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration">2 h 22 min<img src="../../public/assets/images/icons/traject-layover-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Layover</span>
            </div>
            <a class="btn btn-trip w-100 d-flex align-items-center justify-content-center mt-2" href="fare.php">BOOK</a>
          </div>
        </article>

        <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
          <div class="airline-logo"><img src="../../public/assets/images/airlines/france/air_france.png" alt="Air France"></div>
          <div class="trip-card__dest">
            <p class="trip-card__city" data-dest>Ratingen</p>
            <p class="trip-card__price">85€</p>
            <p class="trip-card__per">per traveler</p>
          </div>
          <div class="trip-card__takeoff">
            <div class="takeoff">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <span class="takeoff__label">Take off at</span>
              <span class="takeoff__time">6H13<small>AM</small></span>
            </div>
          </div>
          <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration">1h40min<img src="../../public/assets/images/icons/traject-direct-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Direct</span>
            </div>
            <a class="btn btn-trip w-100 d-flex align-items-center justify-content-center mt-2" href="fare.php">BOOK</a>
          </div>
        </article>

        <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
          <div class="airline-logo"><img src="../../public/assets/images/airlines/france/transavia_france.png" alt="Transavia"></div>
          <div class="trip-card__dest">
            <p class="trip-card__city" data-dest>Ratingen</p>
            <p class="trip-card__price">72€</p>
            <p class="trip-card__per">per traveler</p>
          </div>
          <div class="trip-card__takeoff">
            <div class="takeoff">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <span class="takeoff__label">Take off at</span>
              <span class="takeoff__time">2H59<small>AM</small></span>
            </div>
          </div>
          <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration">2 h 2 min<img src="../../public/assets/images/icons/traject-layover-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Layover</span>
            </div>
            <a class="btn btn-trip w-100 d-flex align-items-center justify-content-center mt-2" href="fare.php">BOOK</a>
          </div>
        </article>
    </section>
  </main>

  <footer class="site-footer mt-auto">
    <div class="container-xl px-4">
      <div class="row g-4 py-5">
        <div class="col-lg-4">
          <img class="site-footer__logo" src="../../public/assets/images/icons/logo.svg" alt="Air Booking">
          <p class="site-footer__text">Compare and book cheap flights with ease. Hundreds of airlines, one simple search.</p>
        </div>
        <nav class="col-6 col-md-3 col-lg-2" aria-label="Company">
          <h2 class="site-footer__title">Company</h2>
          <ul class="list-unstyled"><li><a href="#">About us</a></li><li><a href="#">Careers</a></li><li><a href="#">Press</a></li><li><a href="#">Contact</a></li></ul>
        </nav>
        <nav class="col-6 col-md-3 col-lg-2" aria-label="Help">
          <h2 class="site-footer__title">Help</h2>
          <ul class="list-unstyled"><li><a href="#">Help center</a></li><li><a href="account.php">Manage booking</a></li><li><a href="#">Refunds</a></li><li><a href="#">Baggage</a></li></ul>
        </nav>
        <nav class="col-6 col-md-3 col-lg-2" aria-label="Explore">
          <h2 class="site-footer__title">Explore</h2>
          <ul class="list-unstyled"><li><a href="index.php">Destinations</a></li><li><a href="index.php">Deals</a></li><li><a href="flights.php">Flights</a></li><li><a href="#">Travel guides</a></li></ul>
        </nav>
        <nav class="col-6 col-md-3 col-lg-2" aria-label="Legal">
          <h2 class="site-footer__title">Legal</h2>
          <ul class="list-unstyled"><li><a href="#">Terms of use</a></li><li><a href="#">Privacy</a></li><li><a href="#">Cookies</a></li><li><a href="#">Accessibility</a></li></ul>
        </nav>
      </div>
      <div class="site-footer__bottom d-flex flex-wrap justify-content-between gap-2 py-3">
        <span>© 2026 Air Booking</span>
        <span>Demo prices, for illustration only.</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="../js/main.js?v=<?= filemtime(__DIR__ . '/../js/main.js') ?>"></script>
</body>
</html>
