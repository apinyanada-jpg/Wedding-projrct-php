<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

try {
	$con->beginTransaction();
	$query = 'UPDATE booking SET status = :status WHERE book_id = :bid ';
	$result = $con->prepare($query);
	$result->execute([
		'status'	=> $_POST['status'], 
		'bid' 		=> $_POST['booking_id'] 
	]);

	$query_transaction = 'INSERT INTO booking_track VALUES( NULL, :bid, :note, :status, NOW())';
	$result_transaction = $con->prepare($query_transaction);
	$result_transaction->execute([
		'bid'		=> $_POST['booking_id'], 
		'note'		=> $_POST['note'], 
		'status'	=> $_POST['status']
	]);
	$con->commit();

	gotopage('booking.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('booking.php?act=save_success');
}
?>