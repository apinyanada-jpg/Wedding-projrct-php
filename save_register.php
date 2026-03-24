<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$query = 'SELECT * FROM member WHERE email = :email';
$result = $con->prepare($query);
$result->Execute(['email' => $_POST['email']]);
if ($result->rowCount()>0) { 
	gotopage('register.php?act=save_duplicate');
} else {
	try {
		$con->beginTransaction();
		$query = 'INSERT INTO member VALUES( NULL, :name, :tel, :email, :pass)';
		$result = $con->prepare($query);
		$result->execute([
			'name'		=> $_POST['name'],
			'tel'		=> $_POST['tel'],
			'email'		=> $_POST['email'],
			'pass'		=> password_hash($_POST['pass'],  PASSWORD_BCRYPT, ['cost' => 10])
		]);
		$con->commit();

		gotopage('register.php?act=save_success');
	} catch(PDOException $e) {
		$con->rollBack();
		echo $e->getMessage();

		gotopage('register.php?act=save_error');
	}
}
?>