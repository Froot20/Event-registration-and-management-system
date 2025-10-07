<?php
require_once __DIR__ . '/../lib/db.php';
$pdo = get_pdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = ? AND is_published = 1');
$stmt->execute([$id]);
$event = $stmt->fetch();
if (!$event) {
	http_response_code(404);
	echo 'Event not found';
	exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($event['title']); ?></title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<p><a href="index.php">← Back to events</a></p>
		<h1><?php echo htmlspecialchars($event['title']); ?></h1>
		<p class="muted">
			<?php echo htmlspecialchars($event['location'] ?? ''); ?>
			<br>
			<?php echo date('M d, Y g:i A', strtotime($event['start_datetime'])); ?>
			<?php if (!empty($event['end_datetime'])): ?>
				- <?php echo date('M d, Y g:i A', strtotime($event['end_datetime'])); ?>
			<?php endif; ?>
		</p>
		<p><?php echo nl2br(htmlspecialchars($event['description'] ?? '')); ?></p>
		<p><a class="btn" href="register.php?id=<?php echo (int)$event['id']; ?>">Register</a></p>
	</div>
</body>
</html>
