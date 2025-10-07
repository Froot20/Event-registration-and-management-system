<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_admin();
$pdo = get_pdo();

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = (int)($_POST['id'] ?? 0);
	$title = trim($_POST['title'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$location = trim($_POST['location'] ?? '');
	$start = $_POST['start_datetime'] ?? '';
	$end = $_POST['end_datetime'] ?? null;
	$capacity = $_POST['capacity'] !== '' ? (int)$_POST['capacity'] : null;
	$is_published = isset($_POST['is_published']) ? 1 : 0;

	if ($id > 0) {
		$stmt = $pdo->prepare('UPDATE events SET title=?, description=?, location=?, start_datetime=?, end_datetime=?, capacity=?, is_published=? WHERE id=?');
		$stmt->execute([$title, $description, $location, $start, $end, $capacity, $is_published, $id]);
	} else {
		$stmt = $pdo->prepare('INSERT INTO events (title, description, location, start_datetime, end_datetime, capacity, is_published) VALUES (?, ?, ?, ?, ?, ?, ?)');
		$stmt->execute([$title, $description, $location, $start, $end, $capacity, $is_published]);
	}
	header('Location: events.php');
	exit;
}

if ($action === 'delete') {
	$id = (int)($_GET['id'] ?? 0);
	$pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
	header('Location: events.php');
	exit;
}

$editEvent = null;
if ($action === 'edit') {
	$id = (int)($_GET['id'] ?? 0);
	$stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
	$stmt->execute([$id]);
	$editEvent = $stmt->fetch();
}

$events = $pdo->query('SELECT * FROM events ORDER BY start_datetime DESC')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Manage Events</title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<p><a href="dashboard.php">← Back</a></p>
		<h1><?php echo $editEvent ? 'Edit Event' : 'Create Event'; ?></h1>
		<form method="post">
			<input type="hidden" name="id" value="<?php echo (int)($editEvent['id'] ?? 0); ?>">
			<div class="form-group">
				<label>Title</label>
				<input type="text" name="title" required value="<?php echo htmlspecialchars($editEvent['title'] ?? ''); ?>">
			</div>
			<div class="form-group">
				<label>Description</label>
				<textarea name="description" rows="4"><?php echo htmlspecialchars($editEvent['description'] ?? ''); ?></textarea>
			</div>
			<div class="form-group">
				<label>Location</label>
				<input type="text" name="location" value="<?php echo htmlspecialchars($editEvent['location'] ?? ''); ?>">
			</div>
			<div class="form-group">
				<label>Start</label>
				<input type="datetime-local" name="start_datetime" required value="<?php echo isset($editEvent['start_datetime']) ? date('Y-m-d\TH:i', strtotime($editEvent['start_datetime'])) : ''; ?>">
			</div>
			<div class="form-group">
				<label>End</label>
				<input type="datetime-local" name="end_datetime" value="<?php echo isset($editEvent['end_datetime']) ? date('Y-m-d\TH:i', strtotime($editEvent['end_datetime'])) : ''; ?>">
			</div>
			<div class="form-group">
				<label>Capacity (blank = unlimited)</label>
				<input type="number" name="capacity" min="1" value="<?php echo htmlspecialchars((string)($editEvent['capacity'] ?? '')); ?>">
			</div>
			<div class="form-group">
				<label><input type="checkbox" name="is_published" <?php echo !isset($editEvent['is_published']) || (int)$editEvent['is_published'] === 1 ? 'checked' : ''; ?>> Published</label>
			</div>
			<button type="submit" class="btn"><?php echo $editEvent ? 'Update' : 'Create'; ?></button>
		</form>

		<h2 style="margin-top:24px;">All Events</h2>
		<table style="width:100%;border-collapse:collapse">
			<tr>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Title</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Start</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Published</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Actions</th>
			</tr>
			<?php foreach ($events as $e): ?>
				<tr>
					<td style="padding:8px;"><?php echo htmlspecialchars($e['title']); ?></td>
					<td style="padding:8px;"><?php echo date('M d, Y g:i A', strtotime($e['start_datetime'])); ?></td>
					<td style="padding:8px;"><?php echo (int)$e['is_published'] ? 'Yes' : 'No'; ?></td>
					<td style="padding:8px;">
						<a class="btn" href="events.php?action=edit&id=<?php echo (int)$e['id']; ?>">Edit</a>
						<a class="btn" href="events.php?action=delete&id=<?php echo (int)$e['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</table>
	</div>
</body>
</html>
