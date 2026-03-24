<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$query = 'SELECT * FROM users WHERE email = :email ';
$result = $con->prepare($query);
$result->execute(['email' => $_POST['email']]);
if ($result->rowCount()>0) {
	$rs = $result->fetch();

	$verify_password = password_verify($_POST['pass'], $rs['password']);

	if ($verify_password) {
		$_SESSION['sess_id']        	= session_id();
		$_SESSION['users_id']         	= $rs['users_id'];
		$_SESSION['username']        	= $rs['name'];

		gotopage('dashboard.php');
	} else {
		gotopage('index.php?act=login_error');
	}
} else {
	gotopage('index.php?act=login_error');
}
?>