<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

try {
	$con->beginTransaction();
	$query = 'UPDATE booking SET status = 5 WHERE book_id = :bid ';
	$result = $con->prepare($query);
	$result->execute(['bid' => $_POST['bid']]);
	$con->commit();

	echo 'true';
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	echo 'false';
}
?>