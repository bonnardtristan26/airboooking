<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Compare and book cheap flights — Air Booking</title>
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
    <h1 class="home__title">Compare and book cheap flights with ease</h1>
    <p class="home__subtitle">Discover your next dream destination</p>

    <div class="mt-4">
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
    </div>


    <section class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 home-section home-section--tight" aria-label="Why Air Booking">
      <div class="col">
        <div class="usp">
          <span class="usp__icon"><i data-lucide="scale"></i></span>
          <div>
            <h2 class="usp__title">600+ airlines compared</h2>
            <p class="usp__text">One search, every fare side by side.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="usp">
          <span class="usp__icon"><i data-lucide="badge-euro"></i></span>
          <div>
            <h2 class="usp__title">No hidden fees</h2>
            <p class="usp__text">The price you see is the price you pay.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="usp">
          <span class="usp__icon"><i data-lucide="calendar-x"></i></span>
          <div>
            <h2 class="usp__title">Free 24h cancellation</h2>
            <p class="usp__text">Changed your mind? Cancel within 24 hours.</p>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="usp">
          <span class="usp__icon"><i data-lucide="shield-check"></i></span>
          <div>
            <h2 class="usp__title">Secure payment</h2>
            <p class="usp__text">3-D Secure and encrypted checkout.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="home-section" aria-labelledby="dest-title">
      <div class="section-head d-flex flex-wrap align-items-end gap-3 justify-content-between">
        <div>
          <h2 class="section-title"><span id="dest-title">Popular destinations from Nantes</span></h2>
          <p class="section-sub">Lowest return prices found in the last 48 hours</p>
        </div>
        <a class="section-link" href="flights.php">See all flights <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-1">
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Paris">
            <div class="photo dest-card__photo dest-card__photo--0">
              <div class="photo__fallback"><i data-lucide="landmark"></i></div>
              <img src="../../public/assets/images/gallery/paris.jpg" alt="Paris" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Paris</h3>
                <p class="dest-card__meta">France · 1 h 05</p>
              </div>
              <p class="dest-card__price"><small>from</small>39€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=London">
            <div class="photo dest-card__photo dest-card__photo--1">
              <div class="photo__fallback"><i data-lucide="ferris-wheel"></i></div>
              <img src="../../public/assets/images/gallery/london.jpg" alt="London" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">London</h3>
                <p class="dest-card__meta">United Kingdom · 1 h 20</p>
              </div>
              <p class="dest-card__price"><small>from</small>59€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Barcelona">
            <div class="photo dest-card__photo dest-card__photo--2">
              <div class="photo__fallback"><i data-lucide="palmtree"></i></div>
              <img src="../../public/assets/images/gallery/barcelona.jpg" alt="Barcelona" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Barcelona</h3>
                <p class="dest-card__meta">Spain · 1 h 35</p>
              </div>
              <p class="dest-card__price"><small>from</small>64€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Lisbon">
            <div class="photo dest-card__photo dest-card__photo--3">
              <div class="photo__fallback"><i data-lucide="sailboat"></i></div>
              <img src="../../public/assets/images/gallery/lisbon.jpg" alt="Lisbon" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Lisbon</h3>
                <p class="dest-card__meta">Portugal · 1 h 55</p>
              </div>
              <p class="dest-card__price"><small>from</small>58€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Rome">
            <div class="photo dest-card__photo dest-card__photo--0">
              <div class="photo__fallback"><i data-lucide="church"></i></div>
              <img src="../../public/assets/images/gallery/rome.jpg" alt="Rome" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Rome</h3>
                <p class="dest-card__meta">Italy · 2 h 10</p>
              </div>
              <p class="dest-card__price"><small>from</small>72€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Amsterdam">
            <div class="photo dest-card__photo dest-card__photo--1">
              <div class="photo__fallback"><i data-lucide="bike"></i></div>
              <img src="../../public/assets/images/gallery/amsterdam.jpg" alt="Amsterdam" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Amsterdam</h3>
                <p class="dest-card__meta">Netherlands · 1 h 35</p>
              </div>
              <p class="dest-card__price"><small>from</small>69€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Athens">
            <div class="photo dest-card__photo dest-card__photo--2">
              <div class="photo__fallback"><i data-lucide="sun"></i></div>
              <img src="../../public/assets/images/gallery/athens.jpg" alt="Athens" loading="lazy">
              <span class="dest-card__tag">1 stop</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Athens</h3>
                <p class="dest-card__meta">Greece · 4 h 40</p>
              </div>
              <p class="dest-card__price"><small>from</small>119€</p>
            </div>
          </a>
        </div>
        <div class="col">
          <a class="dest-card" href="flights.php?from=Nantes&amp;to=Marrakech">
            <div class="photo dest-card__photo dest-card__photo--3">
              <div class="photo__fallback"><i data-lucide="sunrise"></i></div>
              <img src="../../public/assets/images/gallery/marrakech.jpg" alt="Marrakech" loading="lazy">
              <span class="dest-card__tag">Direct</span>
            </div>
            <div class="dest-card__body">
              <div>
                <h3 class="dest-card__city">Marrakech</h3>
                <p class="dest-card__meta">Morocco · 3 h 05</p>
              </div>
              <p class="dest-card__price"><small>from</small>89€</p>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="home-section" aria-labelledby="deals-title">
      <div class="section-head d-flex flex-wrap align-items-end gap-3 justify-content-between">
        <div>
          <h2 class="section-title"><span id="deals-title">Deals of the week</span></h2>
          <p class="section-sub">Limited-time fares, updated every Monday</p>
        </div>
      </div>
      <div class="row row-cols-1 row-cols-md-3 g-4 mt-1">
        <div class="col">
          <article class="deal-card h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="deal-card__logo"><img src="../../public/assets/images/airlines/france/transavia_france.png" alt="Transavia"></div>
              <span class="deal-card__badge">-35%</span>
            </div>
            <h3 class="deal-card__route">Nantes <i data-lucide="arrow-right"></i> Lisbon</h3>
            <p class="deal-card__dates"><i data-lucide="calendar-days"></i> Jan 12 – Jan 19 · Round trip</p>
            <div class="deal-card__foot">
              <p class="deal-card__price"><s>89€</s> <strong>58€</strong></p>
              <a class="btn btn-sky" href="flights.php?from=Nantes&amp;to=Lisbon">View deal</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="deal-card h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="deal-card__logo"><img src="../../public/assets/images/airlines/germany/eurowings.png" alt="Eurowings"></div>
              <span class="deal-card__badge">-34%</span>
            </div>
            <h3 class="deal-card__route">Nantes <i data-lucide="arrow-right"></i> Ratingen</h3>
            <p class="deal-card__dates"><i data-lucide="calendar-days"></i> Feb 3 – Feb 7 · Round trip</p>
            <div class="deal-card__foot">
              <p class="deal-card__price"><s>120€</s> <strong>79€</strong></p>
              <a class="btn btn-sky" href="flights.php?from=Nantes&amp;to=Ratingen">View deal</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="deal-card h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="deal-card__logo"><img src="../../public/assets/images/airlines/greece/aegean_airlines.png" alt="Aegean Airlines"></div>
              <span class="deal-card__badge">-32%</span>
            </div>
            <h3 class="deal-card__route">Nantes <i data-lucide="arrow-right"></i> Athens</h3>
            <p class="deal-card__dates"><i data-lucide="calendar-days"></i> Mar 8 – Mar 15 · Round trip</p>
            <div class="deal-card__foot">
              <p class="deal-card__price"><s>189€</s> <strong>129€</strong></p>
              <a class="btn btn-sky" href="flights.php?from=Nantes&amp;to=Athens">View deal</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="home-section row g-4" aria-labelledby="chart-title">
      <div class="col-lg-8">
        <div class="price-chart h-100">
          <h2 class="section-title" id="chart-title">When is it cheapest to fly to Ratingen?</h2>
          <p class="section-sub">Average return price from Nantes, by month · cheapest month: <strong>Feb (65€)</strong></p>
          <div class="bars" aria-hidden="false">
              <div class="bar" style="--v: 0.525" tabindex="0" aria-label="Jan: 84€">
                <span class="bar__tip">Jan · 84€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">J</span>
              </div>
              <div class="bar bar--min" style="--v: 0.406" tabindex="0" aria-label="Feb: 65€">
                <span class="bar__tip">Feb · 65€</span>
                <span class="bar__value">65€</span>
                <span class="bar__fill"></span>
                <span class="bar__month">F</span>
              </div>
              <div class="bar" style="--v: 0.450" tabindex="0" aria-label="Mar: 72€">
                <span class="bar__tip">Mar · 72€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">M</span>
              </div>
              <div class="bar" style="--v: 0.600" tabindex="0" aria-label="Apr: 96€">
                <span class="bar__tip">Apr · 96€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">A</span>
              </div>
              <div class="bar" style="--v: 0.650" tabindex="0" aria-label="May: 104€">
                <span class="bar__tip">May · 104€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">M</span>
              </div>
              <div class="bar" style="--v: 0.800" tabindex="0" aria-label="Jun: 128€">
                <span class="bar__tip">Jun · 128€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">J</span>
              </div>
              <div class="bar" style="--v: 0.975" tabindex="0" aria-label="Jul: 156€">
                <span class="bar__tip">Jul · 156€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">J</span>
              </div>
              <div class="bar" style="--v: 0.931" tabindex="0" aria-label="Aug: 149€">
                <span class="bar__tip">Aug · 149€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">A</span>
              </div>
              <div class="bar" style="--v: 0.613" tabindex="0" aria-label="Sep: 98€">
                <span class="bar__tip">Sep · 98€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">S</span>
              </div>
              <div class="bar" style="--v: 0.550" tabindex="0" aria-label="Oct: 88€">
                <span class="bar__tip">Oct · 88€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">O</span>
              </div>
              <div class="bar" style="--v: 0.494" tabindex="0" aria-label="Nov: 79€">
                <span class="bar__tip">Nov · 79€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">N</span>
              </div>
              <div class="bar" style="--v: 0.738" tabindex="0" aria-label="Dec: 118€">
                <span class="bar__tip">Dec · 118€</span>
                
                <span class="bar__fill"></span>
                <span class="bar__month">D</span>
              </div>
          </div>
          <table class="visually-hidden">
            <caption>Average return price Nantes – Ratingen by month</caption>
            <thead><tr><th scope="col">Month</th><th scope="col">Price</th></tr></thead>
            <tbody><tr><th scope="row">Jan</th><td>84€</td></tr><tr><th scope="row">Feb</th><td>65€</td></tr><tr><th scope="row">Mar</th><td>72€</td></tr><tr><th scope="row">Apr</th><td>96€</td></tr><tr><th scope="row">May</th><td>104€</td></tr><tr><th scope="row">Jun</th><td>128€</td></tr><tr><th scope="row">Jul</th><td>156€</td></tr><tr><th scope="row">Aug</th><td>149€</td></tr><tr><th scope="row">Sep</th><td>98€</td></tr><tr><th scope="row">Oct</th><td>88€</td></tr><tr><th scope="row">Nov</th><td>79€</td></tr><tr><th scope="row">Dec</th><td>118€</td></tr></tbody>
          </table>
        </div>
      </div>
      <div class="col-lg-4">
        <aside class="tip-card h-100">
          <img class="tip-card__img" src="../../public/assets/images/mascot/ab-reflexion.svg" alt="" loading="lazy">
          <div>
            <h2 class="tip-card__title">Flexible dates?</h2>
            <p class="tip-card__text">Flying in February instead of July saves you up to <strong>58%</strong> on Nantes – Ratingen.</p>
            <a class="btn btn-sky" href="flights.php?from=Nantes&amp;to=Ratingen&amp;date=2027-02-10">Search February</a>
          </div>
        </aside>
      </div>
    </section>

    <section class="home-section" aria-labelledby="steps-title">
      <div class="section-head d-flex flex-wrap align-items-end gap-3 text-center justify-content-center">
        <div>
          <h2 class="section-title"><span id="steps-title">Book in 3 easy steps</span></h2>
          <p class="section-sub">From search to boarding pass in a few minutes</p>
        </div>
      </div>
      <div class="row row-cols-1 row-cols-md-3 g-4 mt-1">
        <div class="col">
          <div class="step h-100">
            <img class="step__img" src="../../public/assets/images/mascot/ab-pointe.svg" alt="" loading="lazy">
            <span class="step__num">1</span>
            <h3 class="step__title">Search</h3>
            <p class="step__text">Enter your departure, destination, dates and travelers.</p>
          </div>
        </div>
        <div class="col">
          <div class="step h-100">
            <img class="step__img" src="../../public/assets/images/mascot/ab-reflexion.svg" alt="" loading="lazy">
            <span class="step__num">2</span>
            <h3 class="step__title">Compare</h3>
            <p class="step__text">Sort by price, duration or airline and pick the fare that suits you.</p>
          </div>
        </div>
        <div class="col">
          <div class="step h-100">
            <img class="step__img" src="../../public/assets/images/mascot/ab-victoire.svg" alt="" loading="lazy">
            <span class="step__num">3</span>
            <h3 class="step__title">Fly</h3>
            <p class="step__text">Choose your seat, pay securely and get your boarding pass.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="home-section" aria-labelledby="airlines-title">
      <div class="section-head d-flex flex-wrap align-items-end gap-3 justify-content-between">
        <div>
          <h2 class="section-title"><span id="airlines-title">Fly with the airlines you love</span></h2>
          <p class="section-sub">We compare fares from more than 600 airlines worldwide</p>
        </div>
      </div>
      <ul class="airline-strip list-unstyled mt-4">
        <li class="airline-tile"><img src="../../public/assets/images/airlines/germany/lufthansa.png" alt="Lufthansa" title="Lufthansa" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/france/air_france.png" alt="Air France" title="Air France" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/france/transavia_france.png" alt="Transavia" title="Transavia" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/germany/eurowings.png" alt="Eurowings" title="Eurowings" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/germany/condor.png" alt="Condor" title="Condor" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/greece/aegean_airlines.png" alt="Aegean Airlines" title="Aegean Airlines" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/italy/ita_airways.png" alt="ITA Airways" title="ITA Airways" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/france/corsair_international.png" alt="Corsair" title="Corsair" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/france/french_bee.png" alt="French bee" title="French bee" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/japan/japan_airlines.png" alt="Japan Airlines" title="Japan Airlines" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/japan/ana.png" alt="ANA" title="ANA" loading="lazy"></li>
        <li class="airline-tile"><img src="../../public/assets/images/airlines/italy/neos.png" alt="Neos" title="Neos" loading="lazy"></li>
      </ul>
    </section>

    <section class="home-section alert-band" aria-labelledby="alert-title">
      <div class="row g-4 align-items-center">
        <div class="col-md-3 d-none d-md-flex justify-content-center">
          <img class="alert-band__img" src="../../public/assets/images/mascot/ab-coucou.svg" alt="" loading="lazy">
        </div>
        <div class="col-md-9">
          <h2 class="alert-band__title" id="alert-title">Never miss a price drop</h2>
          <p class="alert-band__text">Get an email as soon as fares to your favourite destinations go down.</p>
          <form class="alert-band__form d-flex flex-column flex-sm-row gap-2 mt-3" action="#" onsubmit="return false">
            <label class="visually-hidden" for="alert-email">Email</label>
            <input class="form-control" id="alert-email" type="email" placeholder="Your email..." autocomplete="email">
            <button class="btn btn-sky" type="submit"><i data-lucide="bell"></i> Create alert</button>
          </form>
          <p class="alert-band__small">No spam. Unsubscribe in one click.</p>
        </div>
      </div>
    </section>

    <section class="home-section" aria-labelledby="faq-title">
      <div class="row g-4">
        <div class="col-lg-4">
          <h2 class="section-title" id="faq-title">Frequently asked questions</h2>
          <p class="section-sub">Everything you need to know before you fly.</p>
        </div>
        <div class="col-lg-8">
          <div class="accordion faq" id="faq">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-0" aria-expanded="true" aria-controls="faq-0">How do I find the cheapest flight?</button>
            </h3>
            <div id="faq-0" class="accordion-collapse collapse show" data-bs-parent="#faq">
              <div class="accordion-body">Search with flexible dates and check the monthly price chart: flying mid-week and outside school holidays is usually cheapest. You can also create a price alert and we will email you when fares drop.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1" aria-expanded="false" aria-controls="faq-1">Can I change or cancel my booking?</button>
            </h3>
            <div id="faq-1" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body">Every booking can be cancelled free of charge within 24 hours. After that, it depends on your fare: Business and Economy Flex include free changes, Economy Comfort allows changes for a fee, and Economy Basic cannot be changed.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2" aria-expanded="false" aria-controls="faq-2">What is included in each fare?</button>
            </h3>
            <div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body">All fares include one personal item. Economy Comfort and Economy Flex add a carry-on bag (8 kg) and a checked bag (23 kg). Business includes two checked bags and extra legroom.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3" aria-expanded="false" aria-controls="faq-3">How do I choose my seat?</button>
            </h3>
            <div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body">After choosing your fare, the cabin map shows every available seat. Pick one in the list or on the map; seat selection is free with Business Flexible.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-4" aria-expanded="false" aria-controls="faq-4">When will I receive my boarding pass?</button>
            </h3>
            <div id="faq-4" class="accordion-collapse collapse" data-bs-parent="#faq">
              <div class="accordion-body">Your boarding pass is available in My Bookings 24 hours before departure. You can download it or show the barcode directly from your phone.</div>
            </div>
          </div>
          </div>
        </div>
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
