<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$query_check = ' SELECT COUNT(*) AS total
	FROM booking
	WHERE book_date = :book_date 
';
$result_check = $con->prepare($query_check);
$result_check->execute(['book_date'	=> saveDate($_POST['edate'])]);
$row = $result_check->fetch();

if ($row['total'] >= 2) {
	gotopage('add_booking.php?act=booking_duplicate');
} else {
	try {
		$con->beginTransaction();
		//insert booking
		$query_booking = 'INSERT INTO booking VALUES(NULL, :mid, :lid, :lname, :lmap, 
			:edate, :stime, :etime, :shour, :fpid, :gqty, :theme, :tcolor, :note, 
			1, NOW(), :sumtotal)';
		$result_booking = $con->prepare($query_booking);
		$result_booking->execute([
			'mid'		=> $_SESSION['member_id'],
			'lid'		=> $_SESSION['lid'] ?? '',
			'lname' 	=> $_SESSION['lname'] ?? '',
			'lmap' 		=> $_SESSION['lmap'] ?? '',
			'edate'		=> saveDate($_POST['edate']),
			'stime'		=> $_POST['start_time'],
			'etime'		=> $_POST['end_time'], 
			'shour'		=> $_POST['total_hour'],
			'fpid'		=> $_SESSION['fpid'],
			'gqty'		=> $_POST['guest'], 
			'theme'		=> $_POST['theme'] ?? '', 
			'tcolor'	=> $_POST['tone'] ?? '', 
			'note'		=> $_POST['note'] ?? '', 
			'sumtotal'	=> $_POST['sumoverall']
		]);
		$book_id = $con->lastInsertId();

		//insert booking transaction
		$query_transaction = 'INSERT INTO booking_track VALUES( NULL, :bid, NULL, 1, NOW())';
		$result_transaction = $con->prepare($query_transaction);
		$result_transaction->execute(['bid'	=> $book_id]);

		//insert food
		if (!empty($_SESSION['cart'])) {
			foreach ($_SESSION['cart'] as $fid => $amt) {
				$query_f = 'SELECT * FROM food WHERE food_id = :fid ';
				$result_f = $con->prepare($query_f);
				$result_f->execute(['fid' => $fid]);
				$rs_f = $result_f->fetch();

				$query_food = 'INSERT INTO booking_detail VALUES(NULL, :bid, :fid, :amt, :price)';
				$result_food = $con->prepare($query_food);
				$result_food->execute([
					'bid'	=> $book_id,
					'fid'	=> $fid,
					'amt'	=> $amt,
					'price'	=> $rs_f['price']
				]);
			}
		}
		$con->commit();

		unset($_SESSION['lid']);
		unset($_SESSION['fpid']);
		unset($_SESSION['cart']);
		unset($_SESSION['lname']);
		unset($_SESSION['lmap']);

		gotopage('my_booking.php?act=save_success');
	} catch(PDOException $e) {
		$con->rollBack();
		echo $e->getMessage();

		gotopage('my_booking.php?act=save_error');
	}
}
?>