<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

try {
	$con->beginTransaction();
	if (!empty($_POST['pass'])) {
		$query = 'UPDATE member SET password = :pass WHERE member_id = :id_edit ';
		$result = $con->prepare($query);
		$result->execute([
			'pass'		=> password_hash($_POST['pass'],  PASSWORD_BCRYPT, ['cost' => 10]),
			'id_edit'	=> $_POST['id_edit']
		]);
	}

	$query = 'UPDATE member SET name = :name, tel = :tel 
		WHERE member_id = :id_edit';
	$result = $con->prepare($query);
	$result->execute([
		'name'		=> $_POST['name'],
		'tel'		=> $_POST['tel'],
		'id_edit'	=> $_POST['id_edit']
	]);
	$con->commit();

	gotopage('my_profile.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('my_profile.php?act=save_error');
}
?>