/* ==========================================================================
   Air Booking — interactions de recherche et de réservation
   ========================================================================== */

/* Villes proposées dans la recherche (données de démo) */
const CITIES = window.AIRPORTS || [
  { city: 'Nantes', airport: 'Nantes Atlantique', code: 'NTE', country: 'France' },
  { city: 'Paris', airport: 'Charles de Gaulle', code: 'CDG', country: 'France' },
  { city: 'Paris', airport: 'Orly', code: 'ORY', country: 'France' },
  { city: 'Lyon', airport: 'Saint-Exupéry', code: 'LYS', country: 'France' },
  { city: 'Marseille', airport: 'Provence', code: 'MRS', country: 'France' },
  { city: 'Nice', airport: 'Côte d\'Azur', code: 'NCE', country: 'France' },
  { city: 'Bordeaux', airport: 'Mérignac', code: 'BOD', country: 'France' },
  { city: 'Toulouse', airport: 'Blagnac', code: 'TLS', country: 'France' },
  { city: 'Lille', airport: 'Lesquin', code: 'LIL', country: 'France' },
  { city: 'Ratingen', airport: 'Düsseldorf', code: 'DUS', country: 'Germany' },
  { city: 'Düsseldorf', airport: 'Düsseldorf', code: 'DUS', country: 'Germany' },
  { city: 'Berlin', airport: 'Brandenburg', code: 'BER', country: 'Germany' },
  { city: 'Munich', airport: 'Franz Josef Strauss', code: 'MUC', country: 'Germany' },
  { city: 'Frankfurt', airport: 'Frankfurt am Main', code: 'FRA', country: 'Germany' },
  { city: 'Hamburg', airport: 'Hamburg', code: 'HAM', country: 'Germany' },
  { city: 'Cologne', airport: 'Köln/Bonn', code: 'CGN', country: 'Germany' },
  { city: 'London', airport: 'Heathrow', code: 'LHR', country: 'United Kingdom' },
  { city: 'Edinburgh', airport: 'Edinburgh', code: 'EDI', country: 'United Kingdom' },
  { city: 'Dublin', airport: 'Dublin', code: 'DUB', country: 'Ireland' },
  { city: 'Amsterdam', airport: 'Schiphol', code: 'AMS', country: 'Netherlands' },
  { city: 'Brussels', airport: 'Zaventem', code: 'BRU', country: 'Belgium' },
  { city: 'Geneva', airport: 'Cointrin', code: 'GVA', country: 'Switzerland' },
  { city: 'Zurich', airport: 'Kloten', code: 'ZRH', country: 'Switzerland' },
  { city: 'Madrid', airport: 'Barajas', code: 'MAD', country: 'Spain' },
  { city: 'Barcelona', airport: 'El Prat', code: 'BCN', country: 'Spain' },
  { city: 'Lisbon', airport: 'Humberto Delgado', code: 'LIS', country: 'Portugal' },
  { city: 'Rome', airport: 'Fiumicino', code: 'FCO', country: 'Italy' },
  { city: 'Milan', airport: 'Malpensa', code: 'MXP', country: 'Italy' },
  { city: 'Venice', airport: 'Marco Polo', code: 'VCE', country: 'Italy' },
  { city: 'Athens', airport: 'Eleftherios Venizelos', code: 'ATH', country: 'Greece' },
  { city: 'Heraklion', airport: 'Nikos Kazantzakis', code: 'HER', country: 'Greece' },
  { city: 'Vienna', airport: 'Schwechat', code: 'VIE', country: 'Austria' },
  { city: 'Prague', airport: 'Václav Havel', code: 'PRG', country: 'Czechia' },
  { city: 'Copenhagen', airport: 'Kastrup', code: 'CPH', country: 'Denmark' },
  { city: 'Istanbul', airport: 'Istanbul', code: 'IST', country: 'Türkiye' },
  { city: 'Marrakech', airport: 'Menara', code: 'RAK', country: 'Morocco' },
  { city: 'Dubai', airport: 'Dubai International', code: 'DXB', country: 'UAE' },
  { city: 'Tokyo', airport: 'Haneda', code: 'HND', country: 'Japan' },
  { city: 'Osaka', airport: 'Kansai', code: 'KIX', country: 'Japan' },
  { city: 'New York', airport: 'John F. Kennedy', code: 'JFK', country: 'United States' },
  { city: 'Montréal', airport: 'Trudeau', code: 'YUL', country: 'Canada' },
];

const PAX_LIMITS = { adults: { min: 1, max: 9 }, children: { min: 0, max: 8 } };

/* Supprime accents et majuscules pour une recherche tolérante */
const normalize = (text) => text.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();

const escapeHtml = (text) => text.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

const refreshIcons = () => { if (window.lucide) window.lucide.createIcons(); };

/* --------------------------------------------------------------------------
   Recherche de ville (combobox)
   -------------------------------------------------------------------------- */
function initCityField(field, getSuggestions, onChoose) {
  const input = field.querySelector('input');
  const menu = field.querySelector('.city-menu');
  let results = [];
  let active = -1;

  const open = () => { menu.classList.add('show'); input.setAttribute('aria-expanded', 'true'); };
  const close = () => { menu.classList.remove('show'); input.setAttribute('aria-expanded', 'false'); active = -1; };

  // À l'ouverture, on propose les villes disponibles ; la saisie affine les résultats.
  const render = (showAll = false) => {
    const query = showAll ? '' : normalize(input.value);
    // Pertinence : ville qui commence par la saisie > code aéroport > ville qui contient > aéroport / pays
    const score = (c) => {
      if (!query) return 0;
      const city = normalize(c.city);
      if (city.startsWith(query)) return 0;
      if (normalize(c.code).startsWith(query)) return 1;
      if (city.includes(query)) return 2;
      if (normalize(c.airport).includes(query) || normalize(c.country).includes(query)) return 3;
      return -1;
    };
    results = getSuggestions().map((c) => ({ c, s: score(c) }))
      .filter((r) => r.s >= 0)
      .sort((a, b) => a.s - b.s)
      .map((r) => r.c)
      .slice(0, 7);

    if (!results.length) {
      menu.innerHTML = `<li class="city-menu__empty"><i data-lucide="search-x"></i>No city found for “${escapeHtml(input.value)}”</li>`;
    } else {
      menu.innerHTML = results.map((c, i) => `
        <li class="city-option${i === active ? ' is-active' : ''}" role="option" id="${menu.id}-${i}" data-index="${i}" aria-selected="${i === active}">
          <span class="city-option__icon"><i data-lucide="map-pin"></i></span>
          <span class="city-option__text">
            <span class="city-option__city">${escapeHtml(c.city)}</span>
            <span class="city-option__airport">${escapeHtml(c.airport)} · ${escapeHtml(c.country)}</span>
          </span>
          <span class="city-option__code">${c.code}</span>
        </li>`).join('');
    }
    menu.dataset.all = showAll ? '1' : '0';
    refreshIcons();
    input.setAttribute('aria-activedescendant', active >= 0 ? `${menu.id}-${active}` : '');
    open();
  };

  const choose = (index) => {
    const city = results[index];
    if (!city) return;
    input.value = city.city;
    close();
    onChoose(input);
  };

  input.addEventListener('focus', () => { input.select(); active = -1; render(true); });
  input.addEventListener('input', () => { active = results.length ? 0 : -1; render(); });
  input.addEventListener('blur', () => setTimeout(close, 120));
  input.addEventListener('keydown', (e) => {
    if (!menu.classList.contains('show')) return;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      const step = e.key === 'ArrowDown' ? 1 : -1;
      active = (active + step + results.length) % results.length;
      render(menu.dataset.all === '1');
    } else if (e.key === 'Enter') {
      if (active >= 0) { e.preventDefault(); choose(active); }
    } else if (e.key === 'Escape') {
      close();
    }
  });
  // mousedown : se déclenche avant le blur de l'input
  menu.addEventListener('mousedown', (e) => {
    const option = e.target.closest('.city-option');
    if (!option) return;
    e.preventDefault();
    choose(Number(option.dataset.index));
  });
  // Un clic n'importe où dans le champ donne le focus à l'input
  field.addEventListener('click', (e) => { if (!menu.contains(e.target)) input.focus(); });
}

/* --------------------------------------------------------------------------
   Date (flatpickr)
   -------------------------------------------------------------------------- */
function formatDateLabel(date) {
  const day = date.toLocaleDateString('en-US', { weekday: 'short' });
  const month = date.toLocaleDateString('en-US', { month: 'short' });
  return `${day},<br>${month}${date.getDate()}`;
}

function initDateField(button) {
  const input = button.querySelector('[data-date-input]');
  const label = button.querySelector('[data-date-label]');
  const setLabel = (date) => { label.innerHTML = formatDateLabel(date); };

  if (!window.flatpickr) return;
  const picker = window.flatpickr(input, {
    defaultDate: input.value,
    dateFormat: 'Y-m-d',
    minDate: 'today',
    disableMobile: true,
    positionElement: button,
    clickOpens: false,
    position: 'below center',
    monthSelectorType: 'static',
    onChange: ([date]) => { if (date) setLabel(date); },
  });
  if (picker.selectedDates[0]) setLabel(picker.selectedDates[0]);
  button.addEventListener('click', () => picker.open());
  return (value) => picker.setDate(value, true);
}

/* --------------------------------------------------------------------------
   Voyageurs (adultes / enfants)
   -------------------------------------------------------------------------- */
function initPax(form) {
  const values = {};
  const update = (type) => {
    const { min, max } = PAX_LIMITS[type];
    form.querySelectorAll(`[data-pax-label="${type}"], [data-pax-value="${type}"]`).forEach((el) => { el.textContent = values[type]; });
    form.querySelector(`[data-pax-input="${type}"]`).value = values[type];
    form.querySelector(`[data-step="${type}"][data-dir="-1"]`).disabled = values[type] <= min;
    form.querySelector(`[data-step="${type}"][data-dir="1"]`).disabled = values[type] >= max;
  };
  Object.keys(PAX_LIMITS).forEach((type) => {
    values[type] = Number(form.querySelector(`[data-pax-input="${type}"]`).value);
    update(type);
  });
  form.querySelectorAll('[data-step]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const type = btn.dataset.step;
      const { min, max } = PAX_LIMITS[type];
      values[type] = Math.min(max, Math.max(min, values[type] + Number(btn.dataset.dir)));
      update(type);
    });
  });
}

/* --------------------------------------------------------------------------
   Formulaire de recherche
   -------------------------------------------------------------------------- */
function initSearch(form) {
  // Reprend les critères transmis dans l'URL (flights.php?from=…&to=…)
  const params = new URLSearchParams(window.location.search);
  ['from', 'to', 'date', 'adults', 'children'].forEach((name) => {
    const value = params.get(name);
    const input = form.querySelector(`[name="${name}"]`);
    if (value && input) input.value = value;
  });
  const destination = params.get('to');
  if (destination) document.querySelectorAll('[data-dest]').forEach((el) => { el.textContent = destination; });

  const [fromField, toField] = form.querySelectorAll('[data-city-field]');
  const fromInput = fromField.querySelector('input');
  const toInput = toField.querySelector('input');
  const routes = window.FLIGHT_ROUTES || [];
  const normalizeCity = (city) => normalize(city || '');
  const getRoute = (from, to) => routes.find((route) =>
    normalizeCity(route.departure_city) === normalizeCity(from)
      && normalizeCity(route.arrival_city) === normalizeCity(to));
  const setDate = initDateField(form.querySelector('[data-date-field]'));
  let searchSubmitted = false;
  const submitSearch = () => {
    if (searchSubmitted) return;
    searchSubmitted = true;
    form.requestSubmit();
  };

  const updateRoute = (changedInput) => {
    let route = getRoute(fromInput.value, toInput.value);
    if (!route && changedInput === fromInput) {
      route = routes.find((item) => normalizeCity(item.departure_city) === normalizeCity(fromInput.value));
      if (route) toInput.value = route.arrival_city;
    }
    if (route && setDate) setDate(route.departure_date);
  };

  const getSuggestions = (field) => {
    if (field === fromField) {
      const cities = [...new Set(routes.map((route) => route.departure_city))];
      return cities.length
        ? CITIES.filter((city) => cities.some((name) => normalizeCity(name) === normalizeCity(city.city)))
        : CITIES;
    }
    const destinations = routes
      .filter((route) => normalizeCity(route.departure_city) === normalizeCity(fromInput.value))
      .map((route) => route.arrival_city);
    if (!destinations.length) return CITIES;
    return CITIES.filter((city) => destinations.some((name) => normalizeCity(name) === normalizeCity(city.city)));
  };

  form.querySelectorAll('[data-city-field]').forEach((field) => {
    const input = field.querySelector('input');
    const commit = (selectedInput) => {
      updateRoute(selectedInput);
      submitSearch();
    };
    initCityField(field, () => getSuggestions(field), commit);
    input.addEventListener('change', () => {
      updateRoute(input);
      submitSearch();
    });
  });
  initPax(form);

  form.querySelector('[data-swap]')?.addEventListener('click', () => {
    const from = form.querySelector('[name="from"]');
    const to = form.querySelector('[name="to"]');
    const reverseRoute = getRoute(to.value, from.value);
    [from.value, to.value] = [to.value, from.value];
    if (reverseRoute && setDate) setDate(reverseRoute.departure_date);
    submitSearch();
  });
}

/* --------------------------------------------------------------------------
   Choix du tarif (cartes sélectionnables)
   -------------------------------------------------------------------------- */
function initFares(group) {
  const cards = [...group.querySelectorAll('[data-fare]')];
  const select = (card, focus = false) => {
    cards.forEach((c) => {
      const on = c === card;
      c.setAttribute('aria-checked', String(on));
      c.tabIndex = on ? 0 : -1;
    });
    if (focus) card.focus();
  };
  cards.forEach((card, i) => {
    card.addEventListener('click', () => select(card));
    card.addEventListener('keydown', (e) => {
      if (e.key === ' ' || e.key === 'Enter') {
        if (e.target.closest('a')) return;
        e.preventDefault();
        select(card);
      }
      if (['ArrowRight', 'ArrowDown', 'ArrowLeft', 'ArrowUp'].includes(e.key)) {
        e.preventDefault();
        const dir = ['ArrowRight', 'ArrowDown'].includes(e.key) ? 1 : -1;
        select(cards[(i + dir + cards.length) % cards.length], true);
      }
    });
  });
}

/* --------------------------------------------------------------------------
   Démarrage
   -------------------------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', () => {
  refreshIcons();

  document.querySelectorAll('[data-search]').forEach(initSearch);
  document.querySelectorAll('[data-fares]').forEach(initFares);

  // Choix du siège : le menu déroulant et le plan restent synchronisés, et le récap suit
  const seatSelect = document.querySelector('[data-seat-select]');
  const seatButtons = document.querySelectorAll('[data-seat-map] [data-seat]');
  const syncSeat = () => {
    const opt = seatSelect.selectedOptions[0];
    if (!opt) return;
    seatButtons.forEach((btn) => {
      const on = btn.dataset.seat === opt.value;
      btn.classList.toggle('is-selected', on);
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    document.querySelectorAll('[data-seat-label]').forEach((el) => { el.textContent = `${opt.value} · ${opt.dataset.position}`; });
  };
  seatSelect?.addEventListener('change', syncSeat);
  seatButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!seatSelect) return;
      seatSelect.value = btn.dataset.seat;
      seatSelect.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });

  // Masque le placeholder photo si l'image est absente
  document.querySelectorAll('.photo > img').forEach((img) => {
    const fail = () => img.remove();
    if (img.complete && img.naturalWidth === 0) fail();
    else img.addEventListener('error', fail);
  });
});
