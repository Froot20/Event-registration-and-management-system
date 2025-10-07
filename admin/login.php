<?php
require_once __DIR__ . '/../lib/auth.php';
start_session();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$password = $_POST['password'] ?? '';
	if (login_admin($email, $password)) {
		header('Location: dashboard.php');
		exit;
	}
	$error = 'Invalid credentials';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Login</title>
	<link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
	<div class="container">
		<h1>Admin Login</h1>
		<?php if ($error): ?><p class="muted"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
		<form method="post">
			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" required>
			</div>
			<div class="form-group">
				<label>Password</label>
				<input type="password" name="password" required>
			</div>
			<button type="submit" class="btn">Login</button>
		</form>
	</div>
</body>
</html>
