<?php
// Sièges libres du plan de cabine (seat-map.svg, viewBox "60 122 345 808").
// x / y = centre du siège en coordonnées SVG, convertis en % pour placer les zones cliquables.
const SEAT_MAP_X = 60;
const SEAT_MAP_Y = 122;
const SEAT_MAP_W = 345;
const SEAT_MAP_H = 808;

$cabins = [
  // Business : colonnes A C | D F, rangées 1 à 4 (1 et 3 complètes, 2A/2C occupés)
  [
    'cols' => ['A' => [178.9, 'Window'], 'C' => [207.7, 'Aisle'], 'D' => [268.0, 'Aisle'], 'F' => [295.6, 'Window']],
    'rows' => [2 => 217.6, 4 => 285.5],
    'taken' => ['2A', '2C'],
  ],
  // Économie : colonnes A B C | D E F, rangées 6 à 17 (rangée 5 complète)
  [
    'cols' => [
      'A' => [150.0, 'Window'], 'B' => [179.0, 'Middle'], 'C' => [207.7, 'Aisle'],
      'D' => [268.0, 'Aisle'],  'E' => [297.0, 'Middle'], 'F' => [326.0, 'Window'],
    ],
    'rows' => [
      6 => 419.5, 7 => 452, 8 => 484.5, 9 => 517, 10 => 550, 11 => 613,
      12 => 679, 13 => 711.5, 14 => 744, 15 => 776.5, 16 => 876, 17 => 908.5,
    ],
    'taken' => [],
  ],
];

$seats = [];
foreach ($cabins as $cabin) {
  foreach ($cabin['rows'] as $row => $y) {
    foreach ($cabin['cols'] as $letter => [$x, $position]) {
      $id = $row . $letter;
      if (in_array($id, $cabin['taken'], true)) continue;
      $seats[] = [
        'id' => $id,
        'position' => $position,
        'left' => round(($x - SEAT_MAP_X) / SEAT_MAP_W * 100, 3),
        'top' => round(($y - SEAT_MAP_Y) / SEAT_MAP_H * 100, 3),
      ];
    }
  }
}
$selectedSeat = '4A';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Your seat & trip — Air Booking</title>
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
<body class="d-flex flex-column min-vh-100 seat-body">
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

  <main class="container-fluid px-4 py-4 seat-page">
    <div class="row g-4">
      <div class="col-md-auto d-flex justify-content-center align-items-start">
        <div class="seat-map" data-seat-map>
          <img class="seat-map__img" src="../../public/assets/images/icons/seat-map.svg" alt="Cabin seat map">
          <?php foreach ($seats as $seat): ?>
            <button type="button" class="seat-map__seat<?= $seat['id'] === $selectedSeat ? ' is-selected' : '' ?>"
                    style="left: <?= $seat['left'] ?>%; top: <?= $seat['top'] ?>%;"
                    data-seat="<?= $seat['id'] ?>"
                    aria-label="Seat <?= $seat['id'] ?>, <?= $seat['position'] ?>"
                    aria-pressed="<?= $seat['id'] === $selectedSeat ? 'true' : 'false' ?>"><span>1</span></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-md d-flex flex-column">
        <label class="seat-select__label form-label ms-1 mb-1" for="seat">Choose your seat :</label>
        <div class="input-group seat-select">
          <select class="form-select" id="seat" name="seat" data-seat-select>
            <?php foreach ($seats as $seat): ?>
              <option value="<?= $seat['id'] ?>" data-position="<?= $seat['position'] ?>"<?= $seat['id'] === $selectedSeat ? ' selected' : '' ?>><?= $seat['id'] ?></option>
            <?php endforeach; ?>
          </select>
          <span class="input-group-text"><i data-lucide="triangle"></i></span>
        </div>

        <section class="trip-panel row g-3 mx-0 mt-3 flex-grow-1" aria-label="Your trip">
          <div class="col-md-7 ps-0 trip-panel__main">
            <div class="trip-panel__block">
              <h1 class="trip-panel__title">Your trip</h1>
              <div class="trip-panel__duration">2 h 22 min<img src="../../public/assets/images/icons/traject-layover-light.svg" alt=""></div>
              <p class="trip-panel__route">Nantes (NTE)&nbsp; Düsseldorf (DUS)</p>
              <p class="trip-panel__meta"><strong class="fw-bold">Sat, Dec 19</strong> · 1 traveler · 1 stop</p>
            </div>

            <div class="trip-panel__block">
              <h3>Passenger</h3>
              <p class="trip-panel__text">Jean Raynal · Adult</p>
            </div>

            <div class="trip-panel__block">
              <h3>Your seat</h3>
              <ul class="trip-panel__rows list-unstyled mb-0">
                <li class="d-flex align-items-center gap-2"><i data-lucide="armchair"></i><span data-seat-label>4A · Window</span></li>
                <li class="d-flex align-items-center gap-2"><i data-lucide="luggage"></i>Business · Extra legroom</li>
              </ul>
            </div>

            <div class="trip-panel__block">
              <h3>Fare</h3>
              <p class="trip-panel__fare">Business Flexible<br>Seat selection included</p>
            </div>
          </div>

          <div class="col-md-5 d-flex flex-column gap-2 pe-0 trip-panel__side">
            <div class="photo trip-panel__photo">
              <div class="photo__fallback"><img class="trip-panel__mascot" src="../../public/assets/images/mascot/ab-pilote.png" alt=""></div>
            </div>
            <div class="price-box">
              <div class="d-flex justify-content-between"><span>Fare</span><span>€220</span></div>
              <div class="d-flex justify-content-between"><span>Seat</span><span>€0</span></div>
              <hr>
              <div class="d-flex justify-content-between"><span>Total</span><span>€220</span></div>
            </div>
            <a class="btn btn-sky w-100 d-flex align-items-center justify-content-center" href="account.php">Continue to payment</a>
          </div>
        </section>
      </div>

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
