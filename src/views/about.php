<?php
// Đọc dữ liệu từ file
$dataFile = __DIR__ . '/../storage/data.json';
$rows = [];
if (file_exists($dataFile)) {
	$rows = json_decode(file_get_contents($dataFile), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="UTF-8">
	<title>About - Quản lý dữ liệu</title>
	<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
	<h1>Quản lý dữ liệu</h1>

	<!-- Form thêm dữ liệu -->
	<form method="post" action="/router.php?action=addRecord">
	<input type="text" name="name" placeholder="Tên" required>
	<input type="number" name="age" placeholder="Tuổi" required>
	<input type="text" name="phone" placeholder="Số điện thoại" required>
	<input type="email" name="email" placeholder="Email" required>
	<button type="submit">Thêm</button>
	</form>

	<!-- Hiển thị bảng -->
	<table border="1" cellpadding="8" cellspacing="0">
	<tr>
		<th>ID</th>
		<th>Tên</th>
		<th>Tuổi</th>
		<th>Số điện thoại</th>
		<th>Email</th>
		<th>Hành động</th>
	</tr>
	<?php foreach ($rows as $row): ?>
	<tr>
		<td><?= htmlspecialchars($row['id']) ?></td>
		<td><?= htmlspecialchars($row['name']) ?></td>
		<td><?= htmlspecialchars($row['age']) ?></td>
		<td><?= htmlspecialchars($row['phone']) ?></td>
		<td><?= htmlspecialchars($row['email']) ?></td>
		<td>
		<form method="post" action="/router.php?action=deleteRecord" style="display:inline;">
			<input type="hidden" name="id" value="<?= $row['id'] ?>">
			<button type="submit">Xóa</button>
		</form>
		<form method="post" action="/router.php?action=editRecord" style="display:inline;">
			<input type="hidden" name="id" value="<?= $row['id'] ?>">
			<input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>">
			<input type="number" name="age" value="<?= htmlspecialchars($row['age']) ?>">
			<input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>">
			<input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>">
			<button type="submit">Sửa</button>
		</form>
		</td>
	</tr>
	<?php endforeach; ?>
	</table>
</body>
</html>
