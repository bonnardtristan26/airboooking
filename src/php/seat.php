<?php
session_start();
require 'pdo.php';
require 'seat_config.php';

// Pas de connexion exigée pour l'instant : utilisateur de démo si personne n'est connecté
$userId   = (int)($_SESSION['user_id'] ?? DEMO_USER_ID);
$flightId = (int)($_GET['flight'] ?? DEMO_FLIGHT_ID);

releaseExpiredSeats($pdo);   // libère les sièges des réservations annulées / abandonnées

// ---- Vol ------------------------------------------------------------------------------------
$stmt = $pdo->prepare(
  'SELECT f.*, dep.city AS dep_city, dep.airport_code AS dep_code, arr.city AS arr_city, arr.airport_code AS arr_code
   FROM flights f
   JOIN airports dep ON dep.airport_id = f.departure_airport_id
   JOIN airports arr ON arr.airport_id = f.arrival_airport_id
   WHERE f.flight_id = ?'
);
$stmt->execute([$flightId]);
$flight = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$flight) { http_response_code(404); exit('Flight not found'); }

// Classe demandée (?class=business|economy) ; pas de Business si le vol n'a pas de tarif Business
$class = ($_GET['class'] ?? 'economy') === 'business' && $flight['business_price'] !== null ? 'business' : 'economy';
$price = $class === 'business' ? $flight['business_price'] : $flight['economy_price'];

$stmt = $pdo->prepare('SELECT first_name, last_name FROM users WHERE user_id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['first_name' => '', 'last_name' => ''];

// ---- Sièges ---------------------------------------------------------------------------------
// Sièges existants sur l'avion : '4A' => 'business'
$stmt = $pdo->prepare('SELECT seat_number, seat_class FROM seats WHERE aircraft_id = ?');
$stmt->execute([$flight['aircraft_id']]);
$aircraftSeats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Sièges déjà réservés sur ce vol
$stmt = $pdo->prepare(
  'SELECT s.seat_number, b.user_id, b.booking_status
   FROM booking_seats bs
   JOIN seats s ON s.seat_id = bs.seat_id
   JOIN bookings b ON b.booking_id = bs.booking_id
   WHERE bs.flight_id = ?'
);
$stmt->execute([$flightId]);
$reserved = [];       // '4A' => true (pris par quelqu'un d'autre)
$mySeat   = null;     // mon siège en attente de paiement, s'il existe
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
  if ((int)$r['user_id'] === $userId && $r['booking_status'] === 'pending') $mySeat = $r['seat_number'];
  else $reserved[$r['seat_number']] = true;
}

$seats = [];          // sièges cliquables (libres et de la classe choisie)
$takenSeats = [];     // sièges pris, affichés en gris
foreach (seatLayout($cabins) as $id => $seat) {
  if (!isset($aircraftSeats[$id])) continue;                    // siège absent de cet avion
  if (isset($reserved[$id])) { $takenSeats[] = $seat; continue; }
  if ($seat['class'] === $class) $seats[$id] = $seat;
}

$selectedSeat = isset($seats[$mySeat]) ? $mySeat : (array_key_first($seats));   // null s'il n'y a plus de place
$selectedLabel = $selectedSeat ? $selectedSeat . ' · ' . $seats[$selectedSeat]['position'] : '—';

// ---- Affichage ------------------------------------------------------------------------------
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$money = fn($p) => '€' . (floor($p) == $p ? number_format($p, 0, '.', ',') : number_format($p, 2, '.', ','));

$dep = new DateTime($flight['departure_datetime']);
$arr = new DateTime($flight['arrival_datetime']);
$diff = $dep->diff($arr);
$minutes = $diff->days * 1440 + $diff->h * 60 + $diff->i;
$duration = sprintf('%d h %02d min', intdiv($minutes, 60), $minutes % 60);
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
  <!-- Modèle d'un siège pris : mêmes formes que dans le SVG, en gris -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="seat-taken" viewBox="187.74 265.5 40 40">
      <g stroke-width=".8" stroke-linejoin="round">
        <path fill="#8D96A1" stroke="#8D96A1" d="M212.763 275.452h-10.044a3.767 3.767 0 0 0-3.766 3.767v8.791a3.767 3.767 0 0 0 3.766 3.767h10.044a3.767 3.767 0 0 0 3.766-3.767v-8.791a3.767 3.767 0 0 0-3.766-3.767"/>
        <path fill="#8D96A1" stroke="#8D96A1" d="M215.271 286.754h-15.065a2.51 2.51 0 0 0-2.511 2.511v3.768a2.51 2.51 0 0 0 2.511 2.511h15.065a2.51 2.51 0 0 0 2.511-2.511v-3.768a2.51 2.51 0 0 0-2.511-2.511"/>
        <path fill="#B3BAC3" d="M211.502 279.22h-7.533c-1.04 0-1.883.843-1.883 1.883v3.768c0 1.04.843 1.883 1.883 1.883h7.533c1.04 0 1.883-.843 1.883-1.883v-3.768c0-1.04-.843-1.883-1.883-1.883"/>
      </g>
    </symbol>
  </svg>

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
    <?php if (($_GET['error'] ?? '') === 'taken'): ?>
      <div class="alert alert-warning" role="alert">Sorry, that seat was just taken by someone else. Please choose another one.</div>
    <?php endif; ?>

    <div class="row g-4">
      <div class="col-md-auto d-flex justify-content-center align-items-start">
        <div class="seat-map" data-seat-map>
          <img class="seat-map__img" src="../../public/assets/images/icons/seat-map.svg" alt="Cabin seat map">

          <?php foreach ($takenSeats as $seat): ?>
            <span class="seat-map__seat is-taken" role="img" aria-label="Seat <?= $h($seat['id']) ?>, unavailable"
                  style="left: <?= $seat['left'] ?>%; top: <?= $seat['top'] ?>%;">
              <svg viewBox="0 0 40 40" aria-hidden="true"><use href="#seat-taken"/></svg>
            </span>
          <?php endforeach; ?>

          <?php foreach ($seats as $seat): ?>
            <button type="button" class="seat-map__seat<?= $seat['id'] === $selectedSeat ? ' is-selected' : '' ?>"
                    style="left: <?= $seat['left'] ?>%; top: <?= $seat['top'] ?>%;"
                    data-seat="<?= $h($seat['id']) ?>"
                    aria-label="Seat <?= $h($seat['id']) ?>, <?= $h($seat['position']) ?>"
                    aria-pressed="<?= $seat['id'] === $selectedSeat ? 'true' : 'false' ?>"><span>1</span></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-md d-flex flex-column">
        <label class="seat-select__label form-label ms-1 mb-1" for="seat">Choose your seat :</label>
        <div class="input-group seat-select">
          <select class="form-select" id="seat" name="seat" form="seatForm" data-seat-select<?= $seats ? '' : ' disabled' ?>>
            <?php foreach ($seats as $seat): ?>
              <option value="<?= $h($seat['id']) ?>" data-position="<?= $h($seat['position']) ?>"<?= $seat['id'] === $selectedSeat ? ' selected' : '' ?>><?= $h($seat['id']) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="input-group-text"><i data-lucide="triangle"></i></span>
        </div>
        <?php if (!$seats): ?>
          <p class="text-danger small ms-1 mt-2 mb-0">No seats left in this cabin.</p>
        <?php endif; ?>

        <form id="seatForm" method="post" action="reserve_seat.php">
          <input type="hidden" name="flight" value="<?= $flightId ?>">
          <input type="hidden" name="class" value="<?= $class ?>">
        </form>

        <section class="trip-panel row g-3 mx-0 mt-3 flex-grow-1" aria-label="Your trip">
          <div class="col-md-7 ps-0 trip-panel__main">
            <div class="trip-panel__block">
              <h1 class="trip-panel__title">Your trip</h1>
              <div class="trip-panel__duration"><?= $duration ?><img src="../../public/assets/images/icons/traject-layover-light.svg" alt=""></div>
              <p class="trip-panel__route"><?= $h($flight['dep_city']) ?> (<?= $h($flight['dep_code']) ?>)&nbsp; <?= $h($flight['arr_city']) ?> (<?= $h($flight['arr_code']) ?>)</p>
              <p class="trip-panel__meta"><strong class="fw-bold"><?= $dep->format('D, M j') ?></strong> · 1 traveler · Direct</p>
            </div>

            <div class="trip-panel__block">
              <h3>Passenger</h3>
              <p class="trip-panel__text"><?= $h($user['first_name'] . ' ' . $user['last_name']) ?> · Adult</p>
            </div>

            <div class="trip-panel__block">
              <h3>Your seat</h3>
              <ul class="trip-panel__rows list-unstyled mb-0">
                <li class="d-flex align-items-center gap-2"><i data-lucide="armchair"></i><span data-seat-label><?= $h($selectedLabel) ?></span></li>
                <li class="d-flex align-items-center gap-2"><i data-lucide="luggage"></i><?= $class === 'business' ? 'Business · Extra legroom' : 'Economy' ?></li>
              </ul>
            </div>

            <div class="trip-panel__block">
              <h3>Fare</h3>
              <p class="trip-panel__fare"><?= $class === 'business' ? 'Business' : 'Economy' ?><br>Seat selection included</p>
            </div>
          </div>

          <div class="col-md-5 d-flex flex-column gap-2 pe-0 trip-panel__side">
            <div class="photo trip-panel__photo">
              <div class="photo__fallback"><img class="trip-panel__mascot" src="../../public/assets/images/mascot/ab-pilote.png" alt=""></div>
            </div>
            <div class="price-box">
              <div class="d-flex justify-content-between"><span>Fare</span><span><?= $money($price) ?></span></div>
              <div class="d-flex justify-content-between"><span>Seat</span><span>€0</span></div>
              <hr>
              <div class="d-flex justify-content-between"><span>Total</span><span><?= $money($price) ?></span></div>
            </div>
            <button type="submit" form="seatForm" class="btn btn-sky w-100 d-flex align-items-center justify-content-center"<?= $seats ? '' : ' disabled' ?>>Continue to payment</button>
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