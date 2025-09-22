<?php
session_start();
require_once __DIR__ . '/../src/controllers/AuthController.php';

$action = $_GET['action'] ?? 'home';

// If not logged in, redirect to login, unless you are in login/register
if (!checkAuth() && !in_array($action, ['login', 'register'])) {
	header("Location: router.php?action=login&redirect=$action");
	exit;
}

switch ($action) {
	case 'login':
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$email = $_POST['email'];
			$password = $_POST['password'];

			if (login($email, $password)) {
				$redirect = $_GET['redirect'] ?? 'home';
				header("Location: router.php?action=$redirect");
				exit;
			} else {
				echo "Login failed!";
			}
		}

		require __DIR__ . '/../src/views/login.php';
		break;

	case 'register':
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$email = $_POST['email'];
			$phone = $_POST['phone'];
			$password = $_POST['password'];
			
			$db_users = __DIR__ . '/../src/storage/users.json';

			$users = json_decode(file_get_contents($db_users), true);
			$users[] = [
				'email' => $email,
				'phone' => $phone,
				'password' => password_hash($password, PASSWORD_DEFAULT)
			];

			file_put_contents($db_users, json_encode($users), JSON_PRETTY_PRINT);

			echo "Register success! Please login.";
			header("Location: router.php?action=login");
			exit;
		}

		require __DIR__ . '/../src/views/register.php';
		break;

	case 'home':
		require __DIR__ . '/../src/views/home.php';
		break;

	case 'logout':
		logout();
		header("Location: router.php?action=login");
		break;

	case 'about':
		require __DIR__ . '/../src/views/about.php';
		break;

	case 'addRecord':
		$file = __DIR__ . '/../src/storage/data.json';
		$rows = json_decode(file_get_contents($file), true) ?? [];
		$new = [
			"id" => uniqid(),
			"name" => $_POST['name'] ?? '',
			"age" => $_POST['age'] ?? '',
			"phone" => $_POST['phone'] ?? '',
			"email" => $_POST['email'] ?? ''
		];
		$rows[] = $new;
		file_put_contents($file, json_encode($rows, JSON_PRETTY_PRINT));
		header("Location: /router.php?action=about");
		exit;

	case 'deleteRecord':
		$file = __DIR__ . '/../src/storage/data.json';
		$rows = json_decode(file_get_contents($file), true) ?? [];
		$id = $_POST['id'] ?? '';
		$rows = array_filter($rows, fn($r) => $r['id'] !== $id);
		file_put_contents($file, json_encode(array_values($rows), JSON_PRETTY_PRINT));
		header("Location: /router.php?action=about");
		exit;

	case 'editRecord':
		$file = __DIR__ . '/../src/storage/data.json';
		$rows = json_decode(file_get_contents($file), true) ?? [];
		$id = $_POST['id'] ?? '';
		foreach ($rows as &$row) {
			if ($row['id'] === $id) {
				$row['name'] = $_POST['name'] ?? $row['name'];
				$row['age'] = $_POST['age'] ?? $row['age'];
				$row['phone'] = $_POST['phone'] ?? $row['phone'];
				$row['email'] = $_POST['email'] ?? $row['email'];
				break;
			}
		}
		file_put_contents($file, json_encode($rows, JSON_PRETTY_PRINT));
		header("Location: /router.php?action=about");
		exit;

	default:
		http_response_code(404);
		echo "<h1>404 Not Found</h1>";
		break;
}
