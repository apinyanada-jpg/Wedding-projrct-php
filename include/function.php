<?php
/*---------------- ประกาศตัวแปร ----------------*/
$system_fontend_title = 'Chillax Catering - Halal Catering'; //ชื่อระบบ
$system_fontend_name = 'Chillax Catering - Halal Catering';
$system_backend_title = 'ระบบจองงานเเต่ง';

$curdate = date("Y-m-d"); //วันที่ปัจจุบัน 2025-03-01
$curmonth = date("m"); //เดือนปัจจุบัน
$curyear_th = date("Y")+544; //ปีปัจจุบัน พ.ศ.
$curyear_en = date("Y")+1; //ปีปัจจุบัน ค.ศ.
$curtime = date("H:i"); //เวลาปัจจุบัน นาที:วินาที

//เดือนไทย
$thaiMonths = [
	'01' => "มกราคม",
	'02' => "กุมภาพันธ์",
	'03' => "มีนาคม",
	'04' => "เมษายน",
	'05' => "พฤษภาคม",
	'06' => "มิถุนายน",
	'07' => "กรกฎาคม",
	'08' => "สิงหาคม",
	'09' => "กันยายน",
	'10' => "ตุลาคม",
	'11' => "พฤศจิกายน",
	'12' => "ธันวาคม"
];

/*------------------ function ----------------------*/
//เปลี่ยน format วันที่ที่รับค่ามาจาก form เช่น '01/10/2568' เป็น '2025-10-01' เพื่อให้เก็บลงฐานข้อมูลได้
function saveDate($date) {
	// แยกวัน เดือน ปี
    $parts = explode('/', $date);
    [$day, $month, $yearBE] = $parts;
    // แปลง พ.ศ. เป็น ค.ศ.
    $yearCE = (int)$yearBE - 543;
    // จัดรูปแบบเป็น Y-m-d
    return sprintf(
        '%04d-%02d-%02d',
        $yearCE,
        $month,
        $day
    );
}

//เปลี่ยน format ที่ดึงมาจากฐานข้อมูลให้เป็นวันที่ไทย '2025-10-01' เป็น '01/10/2568'
function showDate($date) {
	try {
        // แปลง string เป็น DateTime object
        $new_date = new DateTime($date);
        // ดึงปี ค.ศ. แล้วแปลงเป็น พ.ศ.
        $thaiYear = $new_date->format('Y') + 543;
        // คืนค่าเฉพาะวันที่
        return $new_date->format('d/m/').$thaiYear;
    } catch (Exception $e) {
        return '';
    }
}

//เปฃี่ยน format ที่ดึงมาจากฐานข้อมูลให้เป็นวันที่และเวลาไทย
function thaiDateTime($datetime) {
	// แปลง string เป็น DateTime object
    $date = new DateTime($datetime);
    // ดึงปี ค.ศ. แล้วแปลงเป็น พ.ศ.
    $thaiYear = $date->format('Y') + 543;
    // คืนค่าเฉพาะวันที่
    return $date->format('d/m/').$thaiYear.$date->format(' H:i');
}

//แสดงเดือนภาษาไทย
function thaiMonthName($monthNumber) {
    $thaiMonths = [
        '01' => "มกราคม",
        '02' => "กุมภาพันธ์",
        '03' => "มีนาคม",
        '04' => "เมษายน",
        '05' => "พฤษภาคม",
        '06' => "มิถุนายน",
        '07' => "กรกฎาคม",
        '08' => "สิงหาคม",
        '09' => "กันยายน",
        '10' => "ตุลาคม",
        '11' => "พฤศจิกายน",
        '12' => "ธันวาคม"
    ];

    return $thaiMonths[$monthNumber] ?? "เดือนไม่ถูกต้อง"; // Return default if invalid month
}

//แปลงวันที่ที่ดึงจากฐานข้อมูลมาเป็นรูปแบบวันที่ภาษาไทย 
function thaiFullDate($date) {
    $thaiMonths = [
        1 => 'มกราคม',
        2 => 'กุมภาพันธ์',
        3 => 'มีนาคม',
        4 => 'เมษายน',
        5 => 'พฤษภาคม',
        6 => 'มิถุนายน',
        7 => 'กรกฎาคม',
        8 => 'สิงหาคม',
        9 => 'กันยายน',
        10 => 'ตุลาคม',
        11 => 'พฤศจิกายน',
        12 => 'ธันวาคม'
    ];

    try {
        $dateObj = new DateTime($date);

        $day   = $dateObj->format('d');
        $month = (int)$dateObj->format('m');
        $year  = $dateObj->format('Y') + 543;

        return $day.' '.$thaiMonths[$month].' '.$year;
    } catch (Exception $e) {
        return '';
    }
}

//คำนวณอายุ
function calculateAge($birthDate) {
    try {
        $birth = new DateTime($birthDate);
        $today = new DateTime(); // วันที่ปัจจุบัน

        $age = $today->diff($birth);

        return $age->y; // จำนวนปี
    } catch (Exception $e) {
        return 0;
    }
}

//สุ่มตัวอักษรและตัวเลขตามจำนวนเที่เรากำหนด
function RandomString($length) {
    $characters = '123456789abcdefghijklmnpqrstuvwxyzABCDEFGHIJKLMNPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

//ใช้ javascript load ไปหน้าที่ต้องการ
function gotopage($url) {
	echo "<script language='javascript'>"; 
	echo " parent.window.location='".$url."'; ";
	echo "</script>";
}

function bahtText($number) 
{
    $ret = "";
    $baht = ReadNumber((int)$number);
    if ($baht != "") $ret .= $baht . "บาท";
        
    $fraction = number_format(abs((float)$number - (int)$number), 2, '.', '') * 100;

    if ($fraction != 0) {
        $satang = ReadNumber($fraction);
        $ret .= $satang . "สตางค์";
    } else {
        $ret .= "ถ้วน";
    }
    return $ret;
}

function ReadNumber($number) 
{
    $position_call = array("แสน", "หมื่น", "พัน", "ร้อย", "สิบ", "");
    $number_call = array("", "หนึ่ง", "สอง", "สาม", "สี่", "ห้า", "หก", "เจ็ด", "แปด", "เก้า");
    $number = $number + 0;
    $ret = "";
    if ($number == 0) return $ret;
    if ($number > 1000000) {
        $ret .= ReadNumber(intval($number / 1000000)) . "ล้าน";
        $number = intval(fmod($number, 1000000));
    }

    $divider = 100000;
    $pos = 0;
    while ($number > 0) {
        $d = intval($number / $divider);
        $ret .= (($divider == 10) && ($d == 2)) ? "ยี่" : ((($divider == 10) && ($d == 1)) ? "" : ((($divider == 1) && ($d == 1) && ($ret != "")) ? "เอ็ด" : $number_call[$d]));
        $ret .= ($d ? $position_call[$pos] : "");
        $number = $number % $divider;
        $divider = $divider / 10;
        $pos++;
    }
    return $ret;
}

/*----------------------------------------*/
?>