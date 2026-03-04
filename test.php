<?php
require 'config/database.php';

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT password FROM users WHERE username = ?");
$stmt->execute(['kasir1']);
$user = $stmt->fetch();

if ($user) {
	echo "Hash di database: " . $user['password'] . "<br>";
	if (password_verify('kasir1', $user['password'])) {
		echo "<span style='color:green'>Password cocok! Anda bisa login.</span>";
	} else {
		echo "<span style='color:red'>Password tidak cocok. Hash salah.</span>";
	}
} else {
	echo "User 'kasir1' tidak ditemukan di database.";
}
?>