<?php
function isValidPhone(string $phone): bool {
	$phone = preg_replace('/^\+84/', '0', $phone);
	$phone = preg_replace('/\s+/', '', $phone);

	return preg_match('/^0\d{9}$/', $phone) === 1;
}