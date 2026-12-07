<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Bookings — Air Booking</title>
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
          <a class="pill" href="account.php" aria-current="page">My Bookings</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container-xl px-4 py-5">
    <div class="row g-5">
      <div class="col-lg-8 col-xl-9">
        <h1 class="account__title">My info :</h1>
        <section class="info-card row gx-4 gy-3 mx-0 mt-3" aria-label="My info">
          <div class="col-md-5"><p><span class="k">Title :</span><span class="v">Mr</span></p></div>
          <div class="col-md-7"><p><span class="k k--sans">Email :</span><span class="v v--sans">jean.raynal@example.com</span></p></div>
          <div class="col-md-5"><p><span class="k">First name :</span><span class="v">Jean</span></p></div>
          <div class="col-md-7"><p><span class="k">Password :</span><span class="v dots" aria-label="hidden">••••••••••</span></p></div>
          <div class="col-md-5"><p><span class="k">Last name :</span><span class="v">Raynal</span></p></div>
          <div class="col-md-7"><p><span class="k">Last name :</span><span class="v">Raynal</span></p></div>
        </section>

        <h2 class="account__title mt-5">My Bookings :</h2>
        <section class="d-grid gap-3 mt-3" aria-label="My bookings">
          <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
            <div class="airline-logo"><img src="../../public/assets/images/airlines/germany/lufthansa.png" alt="Lufthansa"></div>
            <div class="booking__info">
              <p class="booking__route">Nantes <span>to</span> Ratingen</p>
              <p class="booking__date">21/11/2026</p>
              <div class="booking__takeoff">
                <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
                <div class="takeoff">
                  <span class="takeoff__label">Take off at</span>
                  <span class="takeoff__time">8H20<small>AM</small></span>
                </div>
              </div>
            </div>
            <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration">2 h 22 min<img src="../../public/assets/images/icons/traject-layover-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Layover</span>
            </div>
            <a class="btn btn-trip btn-trip--danger w-100 d-flex align-items-center justify-content-center mt-2" href="#">Abort</a>
          </div>
          </article>

          <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
            <div class="airline-logo"><img src="../../public/assets/images/airlines/france/air_france.png" alt="Air France"></div>
            <div class="booking__info">
              <p class="booking__route">Nantes <span>to</span> Ratingen</p>
              <p class="booking__date">21/11/2026</p>
              <div class="booking__takeoff">
                <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
                <div class="takeoff">
                  <span class="takeoff__label">Take off at</span>
                  <span class="takeoff__time">6H13<small>AM</small></span>
                </div>
              </div>
            </div>
            <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration">1h40min<img src="../../public/assets/images/icons/traject-direct-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Direct</span>
            </div>
            <a class="btn btn-trip btn-trip--danger w-100 d-flex align-items-center justify-content-center mt-2" href="#">Abort</a>
          </div>
          </article>
        </section>
      </div>

      <aside class="col-lg-4 col-xl-3" aria-label="Next travel">
        <div class="next-travel__head d-flex align-items-center justify-content-between">
          <h2 class="account__title">Next Travel :</h2>
          <a href="#" aria-label="Download boarding pass"><i data-lucide="download"></i></a>
        </div>
        <article class="ticket mt-3">
          <div class="ticket__top">
            <p class="ticket__route">Nantes <span>to</span> Ratingen</p>
            <p class="ticket__date">21/11/2026</p>
            <p class="ticket__num">Num : AB-10.16.0.20</p>
            <p class="ticket__gate">GATE : AB03</p>
            <div class="ticket__logo"><img src="../../public/assets/images/airlines/germany/lufthansa.png" alt="Lufthansa"></div>
          </div>
          <div class="ticket__perf" aria-hidden="true"><span></span><span></span><span></span></div>
          <div class="ticket__body">
            <div class="ticket__flight d-flex align-items-start gap-2">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <p class="ticket__flight-time">Take off at<b>8H20<small>AM</small></b></p>
              <div class="ticket__duration ms-auto">2 h 22 min -&nbsp; Layover<img src="../../public/assets/images/icons/traject-layover-dark.svg" alt=""></div>
            </div>
            <h3 class="mt-3">Passenger</h3>
            <p class="ticket__text mt-2">Jean Raynal · Adult</p>
            <h3 class="mt-4">Your seat</h3>
            <p class="ticket__text mt-2">4A · Window<br>Business · Extra legroom</p>
            <div class="barcode text-center mt-3">
              <img src="../../public/assets/images/icons/barcode.svg" alt="">
              <span>AB-10.16.0.20</span>
            </div>
          </div>
        </article>
      </aside>
    </div>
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
