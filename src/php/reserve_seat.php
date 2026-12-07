<?php
session_start();
require 'pdo.php';
require 'seat_config.php';

// Pas de connexion exigée pour l'instant : utilisateur de démo si personne n'est connecté
$userId = (int)($_SESSION['user_id'] ?? DEMO_USER_ID);

$flightId = (int)($_POST['flight'] ?? 0);
$seatNo   = strtoupper(trim($_POST['seat'] ?? ''));
$class    = ($_POST['class'] ?? '') === 'business' ? 'business' : 'economy';

releaseExpiredSeats($pdo);

$pdo->beginTransaction();
try {
  // Le vol existe, et la classe choisie existe sur ce vol (pas de Business chez Ryanair)
  $stmt = $pdo->prepare('SELECT aircraft_id, economy_price, business_price FROM flights WHERE flight_id = ?');
  $stmt->execute([$flightId]);
  $flight = $stmt->fetch(PDO::FETCH_ASSOC) ?: throw new RuntimeException('flight');
  $price = $class === 'business' ? $flight['business_price'] : $flight['economy_price'];
  if ($price === null) throw new RuntimeException('class');

  // Le siège existe sur cet avion et appartient bien à la classe choisie
  $stmt = $pdo->prepare('SELECT seat_id FROM seats WHERE aircraft_id = ? AND seat_number = ? AND seat_class = ?');
  $stmt->execute([$flight['aircraft_id'], $seatNo, $class]);
  $seatId = $stmt->fetchColumn() ?: throw new RuntimeException('seat');

  // Annule mes anciennes réservations non payées sur ce vol (changement de siège)
  $pdo->prepare("UPDATE bookings SET booking_status = 'cancelled'
                 WHERE user_id = ? AND flight_id = ? AND booking_status = 'pending'")
      ->execute([$userId, $flightId]);
  $pdo->prepare("DELETE bs FROM booking_seats bs
                 JOIN bookings b ON b.booking_id = bs.booking_id
                 WHERE b.user_id = ? AND b.flight_id = ? AND b.booking_status = 'cancelled'")
      ->execute([$userId, $flightId]);

  // Nouvelle réservation en attente + siège (le UNIQUE (flight_id, seat_id) tranche si deux personnes cliquent en même temps)
  $reference = strtoupper(bin2hex(random_bytes(4)));
  $pdo->prepare("INSERT INTO bookings (booking_reference, user_id, flight_id, total_price, booking_status)
                 VALUES (?, ?, ?, ?, 'pending')")
      ->execute([$reference, $userId, $flightId, $price]);
  $bookingId = (int)$pdo->lastInsertId();

  $pdo->prepare('INSERT INTO booking_seats (booking_id, seat_id, flight_id) VALUES (?, ?, ?)')
      ->execute([$bookingId, $seatId, $flightId]);

  $pdo->commit();
  header('Location: account.php');          // ou ta page de paiement (booking_id = $bookingId)
  exit;
} catch (PDOException $e) {
  $pdo->rollBack();
  if ($e->getCode() === '23000') {          // siège pris à l'instant par quelqu'un d'autre
    header("Location: seat.php?flight=$flightId&class=$class&error=taken");
    exit;
  }
  throw $e;
} catch (RuntimeException $e) {
  $pdo->rollBack();
  http_response_code(400);
  exit('Invalid request');
}