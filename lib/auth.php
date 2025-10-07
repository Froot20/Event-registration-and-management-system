<?php
require_once __DIR__ . '/db.php';

function start_session(): void {
	$config = get_config();
	if (session_status() === PHP_SESSION_NONE) {
		session_name($config['app']['session_name']);
		session_start();
	}
}

function login_admin(string $email, string $password): bool {
	$pdo = get_pdo();
	$stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
	$stmt->execute([$email]);
	$user = $stmt->fetch();
	if ($user && password_verify($password, $user['password_hash'])) {
		start_session();
		$_SESSION['admin_id'] = (int)$user['id'];
		$_SESSION['admin_name'] = $user['name'];
		return true;
	}
	return false;
}

function require_admin(): void {
	start_session();
	if (empty($_SESSION['admin_id'])) {
		header('Location: login.php');
		exit;
	}
}

function logout_admin(): void {
	start_session();
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}
