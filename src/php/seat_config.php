<?php
// Configuration du plan de cabine (seat-map.svg, viewBox "60 122 345 808") + fonctions communes.
// x / y = centre du siège en coordonnées SVG.
// Seuls les sièges RÉSERVABLES sont listés : les croix du SVG (rangées 1, 3 et 5, ainsi que 2A et 2C)
// ne sont pas des sièges, donc absentes d'ici et de la base.
const SEAT_MAP_X = 60;
const SEAT_MAP_Y = 122;
const SEAT_MAP_W = 345;
const SEAT_MAP_H = 808;

// Tant que la connexion n'est pas codée : utilisateur utilisé pour les réservations.
// bookings.user_id est obligatoire (clé étrangère), donc cet utilisateur doit exister dans la table `users`.
// Dès que le login existe, $_SESSION['user_id'] prend automatiquement le dessus.
const DEMO_USER_ID = 1;

// Vol affiché par seat.php quand l'URL ne contient pas ?flight=… (vol factice de demo_data.sql)
const DEMO_FLIGHT_ID = 11;

// Durée pendant laquelle un siège reste bloqué pour une réservation non payée
const SEAT_HOLD_MINUTES = 15;

$cabins = [
  // Business : colonnes A C | D F, rangées 2 et 4 (2A et 2C sont des croix)
  [
    'class'   => 'business',
    'cols'    => ['A' => [178.9, 'Window'], 'C' => [207.7, 'Aisle'], 'D' => [268.0, 'Aisle'], 'F' => [295.6, 'Window']],
    'rows'    => [2 => 217.6, 4 => 285.5],
    'missing' => ['2A', '2C'],
  ],
  // Économie : colonnes A B C | D E F, rangées 6 à 17
  [
    'class'   => 'economy',
    'cols'    => [
      'A' => [150.0, 'Window'], 'B' => [179.0, 'Middle'], 'C' => [207.7, 'Aisle'],
      'D' => [268.0, 'Aisle'],  'E' => [297.0, 'Middle'], 'F' => [326.0, 'Window'],
    ],
    'rows'    => [
      6 => 419.5, 7 => 452, 8 => 484.5, 9 => 517, 10 => 550, 11 => 613,
      12 => 679, 13 => 711.5, 14 => 744, 15 => 776.5, 16 => 876, 17 => 908.5,
    ],
    'missing' => [],
  ],
];

/** Liste à plat de tous les sièges du plan : id, classe, position, left/top en %. */
function seatLayout(array $cabins): array {
  $seats = [];
  foreach ($cabins as $cabin) {
    foreach ($cabin['rows'] as $row => $y) {
      foreach ($cabin['cols'] as $letter => [$x, $position]) {
        $id = $row . $letter;
        if (in_array($id, $cabin['missing'], true)) continue;
        $seats[$id] = [
          'id'       => $id,
          'class'    => $cabin['class'],
          'position' => $position,
          'left'     => round(($x - SEAT_MAP_X) / SEAT_MAP_W * 100, 3),
          'top'      => round(($y - SEAT_MAP_Y) / SEAT_MAP_H * 100, 3),
        ];
      }
    }
  }
  return $seats;
}

/** Annule les réservations non payées trop anciennes et libère les sièges des réservations annulées. */
function releaseExpiredSeats(PDO $pdo): void {
  $pdo->exec("UPDATE bookings SET booking_status = 'cancelled'
              WHERE booking_status = 'pending'
                AND booking_date < NOW() - INTERVAL " . (int)SEAT_HOLD_MINUTES . " MINUTE");
  $pdo->exec("DELETE bs FROM booking_seats bs
              JOIN bookings b ON b.booking_id = bs.booking_id
              WHERE b.booking_status = 'cancelled'");
}