<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$uploadDir = "images/locations/";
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

		if (move_uploaded_file($fileTmp, '../'.$uploadDir . $newFileName)) {
		   	$fileUpload = $uploadDir . $newFileName;
		   	$query = 'UPDATE locations SET photo = :photo WHERE locations_id = :id_edit ';
		   	$result = $con->prepare($query);
		   	$result->execute([
		   		'photo'		=> $fileUpload,
		   		'id_edit'	=> $_POST['id_edit']
		   	]);
		} else {
		   	gotopage('locations.php?act=upload_error');
		}
	}
	
	$query = 'UPDATE locations SET name = :name,
		detail = :detail, area = :area, 
		max_guest = :guest, max_hour = :hour, 
		price_per_hour = :price, 
		googlemap = :gmap 
		WHERE locations_id = :id_edit ';
	$result = $con->prepare($query);
	$result->execute([
		'name'		=> $_POST['name'], 
		'detail'	=> $_POST['detail'], 
		'area'		=> $_POST['area'], 
		'guest'		=> $_POST['guest'], 
		'hour'		=> $_POST['hour'], 
		'price'		=> $_POST['price'], 
		'gmap'		=> $_POST['gmap'], 
		'id_edit'	=> $_POST['id_edit']
	]);
	$con->commit();

	gotopage('locations.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('locations.php?act=save_error');
}
?>