<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

function login($email, $password) {
	$usersPath = __DIR__.'/../storage/users.json';
	$users = json_decode(file_get_contents($usersPath), true);

	foreach ($users as $user) {
		if ($user['email'] === $email && password_verify($password, $user['password'])) {
			$_SESSION['user'] = $user;
			
			return true;
		}
	}

	return false;
}

function logout () {
	session_start();
	session_destroy();
}

function checkAuth () {
	return isset($_SESSION['user']);
}
