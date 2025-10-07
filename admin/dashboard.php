<?php
require_once __DIR__ . '/../lib/auth.php';
require_admin();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard</title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<h1>Dashboard</h1>
		<p>
			<a class="btn" href="events.php">Manage Events</a>
			<a class="btn" href="registrations.php">View Registrations</a>
			<a class="btn" href="logout.php">Logout</a>
		</p>
	</div>
</body>
</html>
