<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$uploadDir = "images/slip/";
$fileUpload = NULL;

try {
	$con->beginTransaction();
	if (isset($_FILES['fileupload']) && $_FILES['fileupload']['error'] === 0) {
		$fileName  = $_FILES['fileupload']['name'];       	// ชื่อไฟล์เดิม
		$fileTmp   = $_FILES['fileupload']['tmp_name'];   	// ไฟล์ชั่วคราว
		$fileSize  = $_FILES['fileupload']['size'];      	// ขนาดไฟล์
		$fileType  = mime_content_type($fileTmp);    		// ประเภทไฟล์

		$ext = pathinfo($fileName, PATHINFO_EXTENSION);
		$newFileName = uniqid('file_', true) . "." . $ext;

		if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
		   	$fileUpload = $uploadDir . $newFileName;
		} else {
		    gotopage('my_booking.php?act=upload_error');
		}
	}

	if ($_POST['type']==1) {
		$due = $_POST['deposit'];
		$text = 'ชำระเงินมัดจำ 30% <br>';
	} else if ($_POST['type']==2) {
		$due = $_POST['outstan'];
		$text = 'ชำระเงินยอดค้าง <br>';
	}

	$query_paid = 'INSERT INTO payment VALUES(NULL, :bid, :mid, :type, :due, :paid, :pdate, :ptime, :photo, 1)';
	$result_paid = $con->prepare($query_paid);
	$result_paid->execute([
		'bid'	=> $_POST['book_id'],
		'mid'	=> $_SESSION['member_id'],
		'type'	=> $_POST['type'],
		'due'	=> $due,
		'paid'	=> $_POST['paid'],
		'pdate'	=> saveDate($_POST['pdate']),
		'ptime'	=> $_POST['ptime'],
		'photo'	=> $fileUpload
	]);
	$text .= 'วัน-เวลาที่ชำระเงิน '.$_POST['pdate'].' - '.$_POST['ptime'].'<br>';
	$text .= ' ยอดเงิน '.number_format($_POST['paid']);

	$query_book = 'UPDATE booking SET status = 2 WHERE book_id = :bid ';
	$result_book = $con->prepare($query_book);
	$result_book->execute(['bid' => $_POST['book_id']]);

	$query_transaction = 'INSERT INTO booking_track VALUES( NULL, :bid, :note, 2, NOW())';
	$result_transaction = $con->prepare($query_transaction);
	$result_transaction->execute([
		'bid'	=> $_POST['book_id'],
		'note'	=> $text
	]);

	$con->commit();

	gotopage('my_booking.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('my_booking.php?act=save_error');
}
?>