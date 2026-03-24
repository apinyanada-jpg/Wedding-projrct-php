<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

$query = 'SELECT * FROM food WHERE food_id = :fid ';
$result = $con->prepare($query);
$result->execute(['fid' => $_POST['fid']]);
$rs = $result->fetch();
echo $rs['price_per_qty'];
?>