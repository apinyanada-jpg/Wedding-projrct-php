<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$uploadDir = "images/food_package/";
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
		   	$query = 'UPDATE food_package SET photo = :photo 
		   		WHERE food_package_id = :id_edit ';
		   	$result = $con->prepare($query);
		   	$result->execute([
		   		'photo'		=> $fileUpload,
		   		'id_edit'	=> $_POST['id_edit']
		   	]);
		} else {
		   	gotopage('food_package.php?act=upload_error');
		}
	}
	
	$query = 'UPDATE food_package SET name = :name,
		detail = :detail, price_per_qty = :price 
		WHERE food_package_id = :id_edit ';
	$result = $con->prepare($query);
	$result->execute([
		'name'		=> $_POST['name'], 
		'detail'	=> $_POST['detail'], 
		'price'		=> $_POST['price'], 
		'id_edit'	=> $_POST['id_edit']
	]);
	$con->commit();

	gotopage('food_package.php?act=save_success');
} catch(PDOException $e) {
	$con->rollBack();
	echo $e->getMessage();

	gotopage('food_package.php?act=save_error');
}
?>