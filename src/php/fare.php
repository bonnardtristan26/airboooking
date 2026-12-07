<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Choose your fare — Air Booking</title>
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
    <section class="route-head d-flex flex-wrap align-items-center gap-3 gap-lg-4">
      <img class="route-head__logo" src="../../public/assets/images/airlines/germany/lufthansa.png" alt="Lufthansa">
      <div>
        <h1 class="route-head__title">Nantes to Ratingen</h1>
        <p class="route-head__sub">1 traveler - Sat, Dec 19 . Layover</p>
      </div>
      <div class="takeoff">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <span class="takeoff__label">Take off at</span>
              <span class="takeoff__time">8H20<small>AM</small></span>
            </div>
      <div class="duration route-head__duration ms-lg-auto">2 h 22 min<img src="../../public/assets/images/icons/traject-layover-dark.svg" alt=""></div>
    </section>

    <section class="row row-cols-1 row-cols-md-2 row-cols-xl-4 gx-4 gy-5 mt-3 pt-3" role="radiogroup" aria-label="Fares" data-fares>
      <div class="col">
        <article class="card fare h-100" role="radio" aria-checked="false" tabindex="-1" data-fare="Business">
          <span class="fare__badge" aria-hidden="true">Your choice</span>
          <div class="card-body d-flex flex-column">
            <h2 class="fare__name">Business</h2>
            <p>flexible</p>
            <p class="fare__price">Total price : <strong>€220</strong></p>
            <p class="fare__included">Included in this fare:</p>
            <ul class="list-unstyled d-grid gap-3 mt-3 mb-4">
              <li class="fare__item"><i data-lucide="backpack"></i><span>1 personal item</span></li>
              <li class="fare__item"><i data-lucide="briefcase-business"></i><span>1 carry-on bag<small>(8 kg)</small></span></li>
              <li class="fare__item fare__item--boxed"><i data-lucide="luggage"></i><span>1 checked bag<small>(23 kg)</small></span><span class="fare__qty">2x</span></li>
            </ul>
            <a class="btn btn-sky w-100 mt-auto d-flex align-items-center justify-content-center" href="seat.php">Continue</a>
          </div>
        </article>
      </div>
      <div class="col">
        <article class="card fare h-100" role="radio" aria-checked="false" tabindex="-1" data-fare="Economy Flex">
          <span class="fare__badge" aria-hidden="true">Your choice</span>
          <div class="card-body d-flex flex-column">
            <h2 class="fare__name">Economy Flex</h2>
            <p>Free changes</p>
            <p class="fare__price">Total price : <strong>€180</strong></p>
            <p class="fare__included">Included in this fare:</p>
            <ul class="list-unstyled d-grid gap-3 mt-3 mb-4">
              <li class="fare__item"><i data-lucide="backpack"></i><span>1 personal item</span></li>
              <li class="fare__item"><i data-lucide="briefcase-business"></i><span>1 carry-on bag<small>(8 kg)</small></span></li>
              <li class="fare__item"><i data-lucide="luggage"></i><span>1 checked bag<small>(23 kg)</small></span></li>
            </ul>
            <a class="btn btn-sky w-100 mt-auto d-flex align-items-center justify-content-center" href="seat.php">Continue</a>
          </div>
        </article>
      </div>
      <div class="col">
        <article class="card fare h-100" role="radio" aria-checked="true" tabindex="0" data-fare="Economy Comfort">
          <span class="fare__badge" aria-hidden="true">Airline's choice</span>
          <div class="card-body d-flex flex-column">
            <h2 class="fare__name">Economy Comfort</h2>
            <p>Change for a fee</p>
            <p class="fare__price">Total price : <strong>€140</strong></p>
            <p class="fare__included">Included in this fare:</p>
            <ul class="list-unstyled d-grid gap-3 mt-3 mb-4">
              <li class="fare__item"><i data-lucide="backpack"></i><span>1 personal item</span></li>
              <li class="fare__item"><i data-lucide="briefcase-business"></i><span>1 carry-on bag<small>(8 kg)</small></span></li>
              <li class="fare__item"><i data-lucide="luggage"></i><span>1 checked bag<small>(23 kg)</small></span></li>
            </ul>
            <a class="btn btn-sky w-100 mt-auto d-flex align-items-center justify-content-center" href="seat.php">Continue</a>
          </div>
        </article>
      </div>
      <div class="col">
        <article class="card fare h-100" role="radio" aria-checked="false" tabindex="-1" data-fare="Economy Basic">
          <span class="fare__badge" aria-hidden="true">Your choice</span>
          <div class="card-body d-flex flex-column">
            <h2 class="fare__name">Economy Basic</h2>
            <p>No changes</p>
            <p class="fare__price">Total price : <strong>€65</strong></p>
            <p class="fare__included">Included in this fare:</p>
            <ul class="list-unstyled d-grid gap-3 mt-3 mb-4">
              <li class="fare__item"><i data-lucide="backpack"></i><span>1 personal item</span></li>
            </ul>
            <a class="btn btn-sky w-100 mt-auto d-flex align-items-center justify-content-center" href="seat.php">Continue</a>
          </div>
        </article>
      </div>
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
