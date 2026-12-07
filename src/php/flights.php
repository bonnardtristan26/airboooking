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
<?php
  $pdo = require __DIR__ . '/../../config/database.php';
  $escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
  $readQueryString = static fn (string $key): string => isset($_GET[$key]) && is_string($_GET[$key])
      ? trim($_GET[$key])
      : '';

  $airports = $pdo->query(
      'SELECT city, airport_name, airport_code, country
       FROM airports
       ORDER BY city, airport_name'
  )->fetchAll();
  $availableRoutes = $pdo->query(
      "SELECT departure.city AS departure_city, arrival.city AS arrival_city,
              MIN(DATE(f.departure_datetime)) AS departure_date
       FROM flights f
       JOIN airports departure ON departure.airport_id = f.departure_airport_id
       JOIN airports arrival ON arrival.airport_id = f.arrival_airport_id
       WHERE f.flight_status IN ('scheduled', 'delayed')
         AND f.departure_datetime >= NOW()
       GROUP BY departure.city, arrival.city
       ORDER BY departure.city, arrival.city"
  )->fetchAll();
  $airportSuggestions = array_map(
      static fn (array $airport): array => [
          'city' => $airport['city'],
          'airport' => $airport['airport_name'],
          'code' => $airport['airport_code'],
          'country' => $airport['country'],
      ],
      $airports
  );

  $from = $readQueryString('from');
  $to = $readQueryString('to');
  $requestedDate = $readQueryString('date');
  $date = $requestedDate;

  if ($from === '' || $to === '') {
      $defaultFlight = $pdo->query(
          "SELECT departure.city AS departure_city, arrival.city AS arrival_city,
                  DATE(f.departure_datetime) AS departure_date
           FROM flights f
           JOIN airports departure ON departure.airport_id = f.departure_airport_id
           JOIN airports arrival ON arrival.airport_id = f.arrival_airport_id
           WHERE f.flight_status IN ('scheduled', 'delayed')
             AND f.departure_datetime >= NOW()
           ORDER BY f.departure_datetime
           LIMIT 1"
      )->fetch();

      if ($defaultFlight) {
          $from = $from !== '' ? $from : $defaultFlight['departure_city'];
          $to = $to !== '' ? $to : $defaultFlight['arrival_city'];
          $date = $date !== '' ? $date : $defaultFlight['departure_date'];
      }
  }

  $dateError = '';
  $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
  if ($date !== '' && (!$parsedDate || $parsedDate->format('Y-m-d') !== $date)) {
      $dateError = 'Please choose a valid departure date.';
      $date = '';
  }

  if ($date === '') {
      $date = date('Y-m-d');
  }

  $sql = "
      SELECT f.flight_id, f.flight_number, f.departure_datetime, f.arrival_datetime,
             f.economy_price, al.airline_name, al.airline_code,
             departure.city AS departure_city, arrival.city AS arrival_city,
             TIMESTAMPDIFF(MINUTE, f.departure_datetime, f.arrival_datetime) AS duration_minutes
      FROM flights f
      JOIN airlines al ON al.airline_id = f.airline_id
      JOIN airports departure ON departure.airport_id = f.departure_airport_id
      JOIN airports arrival ON arrival.airport_id = f.arrival_airport_id
      WHERE f.flight_status IN ('scheduled', 'delayed')
        AND f.departure_datetime >= NOW()
        AND (
            LOWER(departure.city) = LOWER(:from_city)
            OR LOWER(departure.airport_code) = LOWER(:from_code)
            OR LOWER(departure.airport_name) = LOWER(:from_airport)
        )
        AND (
            LOWER(arrival.city) = LOWER(:to_city)
            OR LOWER(arrival.airport_code) = LOWER(:to_code)
            OR LOWER(arrival.airport_name) = LOWER(:to_airport)
        )";

  if ($requestedDate !== '' && $dateError === '') {
      $sql .= ' AND DATE(f.departure_datetime) = :departure_date';
  }

  $sql .= ' ORDER BY f.economy_price, f.departure_datetime';

  $flightsStatement = $pdo->prepare($sql);
  $flightParameters = [
      'from_city' => $from,
      'from_code' => $from,
      'from_airport' => $from,
      'to_city' => $to,
      'to_code' => $to,
      'to_airport' => $to,
  ];
  if ($requestedDate !== '' && $dateError === '') {
      $flightParameters['departure_date'] = $date;
  }
  $flightsStatement->execute($flightParameters);
  $flights = $flightsStatement->fetchAll();
  if ($dateError !== '') {
      $flights = [];
  } elseif ($requestedDate === '' && isset($flights[0])) {
      $date = date('Y-m-d', strtotime($flights[0]['departure_datetime']));
  }

  $airlineLogos = [
      'LH' => '../../visual/image/airline_icons/germany/lufthansa.png',
      'AF' => '../../visual/image/airline_icons/france/air_france.png',
      'FR' => '../../visual/image/airline_icons/germany/Ryanair.ico',
  ];
?>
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
            <input class="field__input" id="search-from" name="from" value="<?= $escape($from) ?>" autocomplete="off" spellcheck="false"
                   role="combobox" aria-expanded="false" aria-controls="search-from-list" aria-autocomplete="list">
          </span>
          <ul class="dropdown-menu city-menu" id="search-from-list" role="listbox"></ul>
        </div>
        <button class="swap" type="button" data-swap aria-label="Swap departure and destination"><i data-lucide="arrow-left-right"></i></button>
        <div class="field field--to" data-city-field>
          <span class="field__text">
            <label class="field__label" for="search-to">To</label>
            <input class="field__input" id="search-to" name="to" value="<?= $escape($to) ?>" autocomplete="off" spellcheck="false"
                   role="combobox" aria-expanded="false" aria-controls="search-to-list" aria-autocomplete="list">
          </span>
          <i data-lucide="plane-landing"></i>
          <ul class="dropdown-menu city-menu" id="search-to-list" role="listbox"></ul>
        </div>
        <button class="field field--date" type="button" aria-label="Departure date" data-date-field>
          <i data-lucide="calendar-days"></i>
          <span class="field__value" data-date-label><?= $escape(date('D', strtotime($date))) ?>,<br><?= $escape(date('M j', strtotime($date))) ?></span>
          <input type="hidden" name="date" value="<?= $escape($date) ?>" data-date-input>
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

    <?php if ($dateError !== ''): ?>
      <p class="alert alert-warning mt-4" role="alert"><?= $escape($dateError) ?></p>
    <?php endif; ?>
    <section class="d-grid gap-3 mt-4" aria-label="Available flights">
      <?php foreach ($flights as $flight): ?>
        <?php
          $logo = $airlineLogos[strtoupper($flight['airline_code'])] ?? '';
          $durationHours = intdiv((int) $flight['duration_minutes'], 60);
          $durationRemainder = (int) $flight['duration_minutes'] % 60;
        ?>
        <article class="trip-card d-flex flex-wrap flex-lg-nowrap align-items-center gap-3">
          <div class="airline-logo">
            <?php if ($logo !== ''): ?>
              <img src="<?= $escape($logo) ?>" alt="<?= $escape($flight['airline_name']) ?>">
            <?php else: ?>
              <span class="airline-logo__fallback"><?= $escape($flight['airline_name']) ?></span>
            <?php endif; ?>
          </div>
          <div class="trip-card__dest">
            <p class="trip-card__city" data-dest><?= $escape($flight['arrival_city']) ?></p>
            <p class="trip-card__price"><?= $escape(number_format((float) $flight['economy_price'], 2, ',', ' ')) ?>€</p>
            <p class="trip-card__per"><?= $escape($flight['airline_name']) ?> · <?= $escape($flight['flight_number']) ?></p>
          </div>
          <div class="trip-card__takeoff">
            <div class="takeoff">
              <span class="takeoff__icon"><i data-lucide="plane-takeoff"></i></span>
              <span class="takeoff__label"><?= $escape(date('D, M j', strtotime($flight['departure_datetime']))) ?></span>
              <span class="takeoff__time"><?= $escape(date('g:i', strtotime($flight['departure_datetime']))) ?><small><?= $escape(date('A', strtotime($flight['departure_datetime']))) ?></small></span>
            </div>
          </div>
          <div class="trip-card__side ms-lg-auto">
            <div class="d-flex align-items-end justify-content-between gap-3">
              <div class="duration"><?= $durationHours ?> h <?= $durationRemainder ?> min<img src="../../public/assets/images/icons/traject-direct-light.svg" alt=""></div>
              <span class="trip-card__type flex-grow-1 text-center">Direct</span>
            </div>
            <a class="btn btn-trip w-100 d-flex align-items-center justify-content-center mt-2" href="fare.php?flight_id=<?= (int) $flight['flight_id'] ?>">BOOK</a>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$flights && $dateError === ''): ?>
        <p class="alert alert-info" role="status">No upcoming flights found from <?= $escape($from) ?> to <?= $escape($to) ?> on <?= $escape(date('M j, Y', strtotime($date))) ?>.</p>
      <?php endif; ?>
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
        <span>Flight prices and schedules are loaded from the local database.</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script>window.AIRPORTS = <?= json_encode($airportSuggestions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <script>window.FLIGHT_ROUTES = <?= json_encode($availableRoutes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <script src="../js/main.js?v=<?= filemtime(__DIR__ . '/../js/main.js') ?>"></script>
</body>
</html>
