<?php
session_start();
include '../config/db_connect.php';

if (!isset($_SESSION['login_id'])) {
	header('location: ../login.php');
	exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed = [
	'home', 'members', 'registered_members', 'schedule', 'plans',
	'packages', 'trainer', 'users', 'events', 'manage_member',
	'manage_membership', 'manage_schedule', 'manage_user',
	'view_member', 'view_schedule', 'view_pdetails', 'payment'
];
if (!in_array($page, $allowed, true)) {
	$page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<title>Gym Management System</title>
	<?php include '../includes/header.php'; ?>
</head>
<body>
	<?php include '../includes/topbar.php'; ?>
	<div class="d-flex" id="wrapper">
		<?php include '../includes/navbar.php'; ?>
		<div class="container-fluid" style="margin-top: 3.5rem; padding: 1.5rem;">
			<?php include $page . '.php'; ?>
		</div>
	</div>
</body>
</html>
