<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$uploadDir = "images/reviews/";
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

	$query_paid = 'INSERT INTO reviews VALUES(NULL, :bid, :note, :score, NOW(), :mid, :photo)';
	$result_paid = $con->prepare($query_paid);
	$result_paid->execute([
		'bid'	=> $_POST['book_id'],
		'note'	=> $_POST['note'],
		'score'	=> $_POST['score'],
		'mid'	=> $_SESSION['member_id'],
		'photo'	=> $fileUpload
	]);
	$con->commit();

	gotopage('my_booking.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('my_booking.php?act=save_error');
}
?>