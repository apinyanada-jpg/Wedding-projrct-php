<?php
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

unset($_SESSION['sess_id']);
unset($_SESSION['member_id']);
unset($_SESSION['user_name']);

session_regenerate_id();

gotopage('index.php'); 
?>