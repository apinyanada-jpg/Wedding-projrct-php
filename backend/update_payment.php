<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

try {
	$con->beginTransaction();
	$text = 'ตรวจสอบการชำระเงิน';

	$query_pay = 'UPDATE payment SET status = :status WHERE payment_id = :pid ';
	$result_pay = $con->prepare($query_pay);
	$result_pay->execute([
		'status'	=> $_POST['sta'],
		'pid'		=> $_POST['pid']
	]);

	if ($_POST['sta']==2) { //ชำระเงินสำเร็จ
		$status = 0;

		if ($_POST['ptype']==1) { //ค่ามัดจำ
			$status = 5;
			$text .= ' ชำระเงินมัดจำเรียบร้อย';
		} else if ($_POST['ptype']==2) { //ยอดคงเหลือ
			$status = 8;
			$text .= ' ชำระเงินครบแล้ว';
		}

		$query_book = 'UPDATE booking SET status = :status WHERE book_id = :bid ';
		$result_book = $con->prepare($query_book);
		$result_book->execute([
			'status'	=> $status,
			'bid'		=> $_POST['bid']
		]);

	} else if ($_POST['sta']==3) { //ชำระเงินไม่สำเร็จ
		$query_book = 'UPDATE booking SET status = :status WHERE book_id = :bid ';
		$result_book = $con->prepare($query_book);
		$result_book->execute([
			'status'	=> 4,
			'bid'		=> $_POST['bid']
		]);
		$text .= ' ชำระเงินไม่สำเร็จ';
	}

	$query_transaction = 'INSERT INTO booking_track VALUES( NULL, :bid, :note, :status, NOW())';
	$result_transaction = $con->prepare($query_transaction);
	$result_transaction->execute([
		'bid'		=> $_POST['bid'],
		'note'		=> $text,
		'status'	=> $status
	]);

	$con->commit();

	echo 'true';
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	echo 'false';
}
?>