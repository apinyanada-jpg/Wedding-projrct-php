<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$query_check = ' SELECT COUNT(*) AS total
			FROM booking
			WHERE book_date = :book_date
			AND locations_id = :locations_id
			AND status = 3 
			AND (
			    start_time < :new_end_time
			    AND end_time > :new_start_time
			) ';
$result_check = $con->prepare($query_check);
$result_check->execute([
	'book_date'			=> saveDate($_POST['bdate']),
	'locations_id'		=> $_POST['loc_id'],
	'new_end_time'		=> $_POST['start_time'],
	'new_start_time'	=> $_POST['end_time']
]);
$row = $result_check->fetch();

if ($row['total'] > 0) {
	gotopage('booking.php?act=booking_duplicate&pid='.$_POST['loc_id']);
} else {
	try {
		$con->beginTransaction();
		$query = 'INSERT INTO booking VALUES(NULL, :mid, :lid, :bdate, :stime, :etime, :fid, :qty, 1, NOW())';
		$result = $con->prepare($query);
		$result->execute([
			'mid'	=> $_SESSION['member_id'],
			'lid'	=> $_POST['loc_id'],
			'bdate'	=> saveDate($_POST['bdate']),
			'stime'	=> $_POST['start_time'],
			'etime'	=> $_POST['end_time'],
			'fid'	=> $_POST['food'],
			'qty'	=> $_POST['guest'] 
		]);
		$con->commit();

		gotopage('booking.php?act=save_success');
	} catch(PDOException $e) {
		$con->rollBack();
		echo $e->getMessage();

		gotopage('booking.php?act=save_error');
	}
}
?>