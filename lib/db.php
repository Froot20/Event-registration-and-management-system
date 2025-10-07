<?php
function get_config(): array {
	static $config = null;
	if ($config === null) {
		$configPath = __DIR__ . '/../config/config.php';
		$config = require $configPath;
	}
	return $config;
}

function get_pdo(): PDO {
	static $pdo = null;
	if ($pdo instanceof PDO) {
		return $pdo;
	}
	$config = get_config();
	$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
		$config['db']['host'],
		$config['db']['port'],
		$config['db']['database'],
		$config['db']['charset']
	);
	$options = [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	];
	try {
		$pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], $options);
	} catch (PDOException $e) {
		// Unknown database: attempt one-time automatic initialization from sql/schema.sql
		if (strpos($e->getMessage(), 'Unknown database') !== false) {
			$serverDsn = sprintf('mysql:host=%s;port=%d;charset=%s',
				$config['db']['host'],
				$config['db']['port'],
				$config['db']['charset']
			);
			$serverPdo = new PDO($serverDsn, $config['db']['username'], $config['db']['password'], $options);
			$schemaPath = __DIR__ . '/../sql/schema.sql';
			if (!is_file($schemaPath)) {
				throw $e; // rethrow if schema not found
			}
			$sql = file_get_contents($schemaPath);
			if ($sql === false) {
				throw $e;
			}
			// Execute statements sequentially to avoid multi-statement restrictions
			$buffer = '';
			$lines = preg_split('/\r\n|\r|\n/', $sql);
			foreach ($lines as $line) {
				$trimmed = trim($line);
				if ($trimmed === '' || substr($trimmed, 0, 2) === '--') {
					continue;
				}
				$buffer .= $line . "\n";
				if (substr(rtrim($buffer), -1) === ';') {
					$serverPdo->exec($buffer);
					$buffer = '';
				}
			}
			// Reconnect to the newly created database
			$pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], $options);
		} else {
			throw $e;
		}
	}

	// Ensure default admin exists/updated if configured
	if (isset($config['default_admin']['email']) && $config['default_admin']['email'] !== '') {
		$email = $config['default_admin']['email'];
		$passwordPlain = (string)($config['default_admin']['password'] ?? '');
		if ($passwordPlain !== '') {
			$hash = password_hash($passwordPlain, PASSWORD_BCRYPT);
			$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash)');
			$stmt->execute(['Administrator', $email, $hash]);
		}
	}
	return $pdo;
}
