<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register</title>
	<link rel="stylesheet" href="assets/style.css">
</head>
<body>
	<h2>Register</h2>
	<form method="post" action="router.php?action=register">
		<input type="email" name="email" placeholder="Enter your email..." require>
		<input type="text" name="phone" placeholder="Enter your phone number..." require>
		<input type="password" name="password" placeholder="Enter your password..." require>
		<button type="submit">Register</button>
	</form>
	<p><a href="router.php?action=login">You already have an account</a></p>
</body>
</html>