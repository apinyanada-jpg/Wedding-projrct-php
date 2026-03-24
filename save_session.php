<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

if (!empty($_POST['lname']) && !empty($_POST['lmap'])) {
    $_SESSION['lname'] = $_POST['lname'];
    $_SESSION['lmap'] = $_POST['lmap'];
    unset($_SESSION['lid']);
    
    //echo "success";
} else {
    //echo "error";
}
?>