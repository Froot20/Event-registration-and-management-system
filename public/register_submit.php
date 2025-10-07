<?php
require_once __DIR__ . '/../lib/db.php';
$pdo = get_pdo();

$eventId = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if (!$eventId || $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	header('Location: register.php?id=' . $eventId);
	exit;
}

$pdo->beginTransaction();
try {
	// Ensure event exists and capacity (if set) not exceeded
	$stmt = $pdo->prepare('SELECT id, capacity FROM events WHERE id = ? AND is_published = 1 FOR UPDATE');
	$stmt->execute([$eventId]);
	$event = $stmt->fetch();
	if (!$event) {
		throw new RuntimeException('Event not found');
	}
	if (!empty($event['capacity'])) {
		$cStmt = $pdo->prepare('SELECT COUNT(*) AS c FROM registrations WHERE event_id = ?');
		$cStmt->execute([$eventId]);
		$count = (int)$cStmt->fetchColumn();
		if ($count >= (int)$event['capacity']) {
			throw new RuntimeException('Event is full');
		}
	}

	$ins = $pdo->prepare('INSERT INTO registrations (event_id, full_name, email, phone, notes) VALUES (?, ?, ?, ?, ?)');
	$ins->execute([$eventId, $fullName, $email, $phone, $notes]);
	$pdo->commit();
	header('Location: success.php');
	exit;
} catch (Throwable $e) {
	$pdo->rollBack();
	$q = http_build_query(['id' => $eventId, 'error' => 1]);
	header('Location: register.php?' . $q);
	exit;
}
