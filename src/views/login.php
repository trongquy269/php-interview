<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<link rel="stylesheet" href="assets/style.css">
</head>
<body>
	<h2>Login</h2>
	<form method="post" action="router.php?action=login">
		<input type="email" name="email" placeholder="Enter your email..." require>
		<input type="password" name="password" placeholder="Enter your password..." require>
		<button type="submit">Login</button>
	</form>
	<p><a href="router.php?action=register">Register here</a></p>
</body>
</html>