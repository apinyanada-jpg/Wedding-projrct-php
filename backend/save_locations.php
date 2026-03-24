<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$uploadDir = "images/locations/";
$fileUpload = NULL;

$query = 'SELECT * FROM locations WHERE name = :name';
$result = $con->prepare($query);
$result->Execute(['name' => $_POST['name']]);
if ($result->rowCount()>0) { 
	gotopage('locations.php?act=save_duplicate');
} else {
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
		    } else {
		    	gotopage('locations.php?act=upload_error');
		    }
		}

		$query = 'INSERT INTO locations VALUES( NULL, :name, :detail, :area, :guest,
			:hour, :price, :photo, gmap)';
		$result = $con->prepare($query);
		$result->execute([
			'name'		=> $_POST['name'],
			'detail'	=> $_POST['detail'],
			'area'		=> $_POST['area'],
			'guest'		=> $_POST['guest'],
			'hour'		=> $_POST['hour'],
			'price'		=> $_POST['price'],
			'photo'		=> $fileUpload, 
			'gmap'		=> $_POST['gmap']
		]);
		$con->commit();

		gotopage('locations.php?act=save_success');
	} catch(PDOException $e) {
		$con->rollBack();
		echo $e->getMessage();

		gotopage('locations.php?act=save_error');
	}
}
?>