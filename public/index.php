<?php
require_once __DIR__ . '/../lib/db.php';
$pdo = get_pdo();

$stmt = $pdo->query("SELECT id, title, location, start_datetime, end_datetime FROM events WHERE is_published = 1 ORDER BY start_datetime ASC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Events</title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<h1>Upcoming Events</h1>
		<?php if (!$events): ?>
			<p>No events available right now.</p>
		<?php else: ?>
			<ul class="event-list">
				<?php foreach ($events as $event): ?>
					<li class="event-item">
						<h3><?php echo htmlspecialchars($event['title']); ?></h3>
						<p>
							<?php echo htmlspecialchars($event['location'] ?? ''); ?>
							<br>
							<?php echo date('M d, Y g:i A', strtotime($event['start_datetime'])); ?>
							<?php if (!empty($event['end_datetime'])): ?>
								- <?php echo date('M d, Y g:i A', strtotime($event['end_datetime'])); ?>
							<?php endif; ?>
						</p>
						<p><a class="btn" href="event.php?id=<?php echo (int)$event['id']; ?>">View & Register</a></p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</body>
</html>
