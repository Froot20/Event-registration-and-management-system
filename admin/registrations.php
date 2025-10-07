<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/db.php';
require_admin();
$pdo = get_pdo();

$eventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
	header('Content-Type: text/csv');
	header('Content-Disposition: attachment; filename="registrations.csv"');
	$out = fopen('php://output', 'w');
	fputcsv($out, ['event_id', 'full_name', 'email', 'phone', 'notes', 'created_at']);
	$params = [];
	$sql = 'SELECT event_id, full_name, email, phone, notes, created_at FROM registrations';
	if ($eventId) {
		$sql .= ' WHERE event_id = ?';
		$params[] = $eventId;
	}
	$sql .= ' ORDER BY created_at DESC';
	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
	while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
		fputcsv($out, $row);
	}
	fclose($out);
	exit;
}

$events = $pdo->query('SELECT id, title FROM events ORDER BY start_datetime DESC')->fetchAll();
$params = [];
$sql = 'SELECT r.*, e.title FROM registrations r JOIN events e ON e.id = r.event_id';
if ($eventId) {
	$sql .= ' WHERE r.event_id = ?';
	$params[] = $eventId;
}
$sql .= ' ORDER BY r.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Registrations</title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<p><a href="dashboard.php">← Back</a></p>
		<h1>Registrations</h1>
		<form method="get" style="margin-bottom:12px;">
			<label>Filter by event: </label>
			<select name="event_id" onchange="this.form.submit()">
				<option value="0">All</option>
				<?php foreach ($events as $e): ?>
					<option value="<?php echo (int)$e['id']; ?>" <?php echo $eventId===(int)$e['id']?'selected':''; ?>><?php echo htmlspecialchars($e['title']); ?></option>
				<?php endforeach; ?>
			</select>
			<a class="btn" href="?<?php echo http_build_query(array_filter(['event_id'=>$eventId,'export'=>'csv'])); ?>">Export CSV</a>
		</form>

		<table style="width:100%;border-collapse:collapse">
			<tr>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Event</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Full Name</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Email</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Phone</th>
				<th style="text-align:left;border-bottom:1px solid #ddd;padding:8px;">Created</th>
			</tr>
			<?php foreach ($rows as $r): ?>
				<tr>
					<td style="padding:8px;"><?php echo htmlspecialchars($r['title']); ?></td>
					<td style="padding:8px;"><?php echo htmlspecialchars($r['full_name']); ?></td>
					<td style="padding:8px;"><?php echo htmlspecialchars($r['email']); ?></td>
					<td style="padding:8px;"><?php echo htmlspecialchars($r['phone']); ?></td>
					<td style="padding:8px;"><?php echo htmlspecialchars($r['created_at']); ?></td>
				</tr>
			<?php endforeach; ?>
		</table>
	</div>
</body>
</html>
