<?php
require_once __DIR__ . '/../lib/db.php';
$pdo = get_pdo();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT id, title FROM events WHERE id = ? AND is_published = 1');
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
	<title>Register - <?php echo htmlspecialchars($event['title']); ?></title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<h1>Register for <?php echo htmlspecialchars($event['title']); ?></h1>
		<form method="post" action="register_submit.php">
			<input type="hidden" name="event_id" value="<?php echo (int)$event['id']; ?>">
			<div class="form-group">
				<label>Full Name</label>
				<input type="text" name="full_name" required>
			</div>
			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" required>
			</div>
			<div class="form-group">
				<label>Phone</label>
				<input type="text" name="phone">
			</div>
			<div class="form-group">
				<label>Notes</label>
				<textarea name="notes" rows="3"></textarea>
			</div>
			<button type="submit" class="btn">Submit Registration</button>
		</form>
	</div>
</body>
</html>
