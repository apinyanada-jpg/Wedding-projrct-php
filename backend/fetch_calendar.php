<?php 
// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
include '../include/connect_db.php';
include '../include/function.php'; 

$events = [];

$query = 'SELECT
	a.book_id, 
	a.book_date, 
	a.start_time, 
	a.end_time,
	a.status, a.locations_id, 
	a.locations_name, a.locations_map, 
	b.name AS locations_name1
	FROM booking a
	LEFT JOIN locations b USING(locations_id)
';

$stmt = $con->prepare($query);
$stmt->execute();

if ($stmt->rowCount() > 0) {

	foreach ($stmt as $row) {

		// กำหนดสีตามสถานะ
		switch ($row['status']) {
			case 5: // จ่ายแล้ว
				$color = '#28a745'; // เขียว
				break;

			case 6: // จ่ายแล้ว
				$color = '#28a745'; // เขียว
				break;

			case 7: // จ่ายแล้ว
				$color = '#28a745'; // เขียว
				break;

			case 2: // รอตรวจสอบ
				$color = '#ffc107'; // เหลือง
				break;

			case 1: // ยังไม่ชำระ
				$color = '#dc3545'; // แดง
				break;

			case 3: // ยังไม่ชำระ
				$color = '#dc3545'; // แดง
				break;

			case 4: // ยังไม่ชำระ
				$color = '#dc3545'; // แดง
				break;

			case 8: // จัดงานเสร็จแล้ว
				$color = '#007bff'; // น้ำเงิน
				break;

			default:
				$color = '#6c757d'; // เทา (กรณีอื่นๆ)
				break;
		}

		if (!empty($row['locations_id'])) {
				$title = $row['locations_name1'];
			} else {
				$title = $row['locations_name'];
			}

		$events[] = [
			'id'    => $row['book_id'],
			'title' => $title,
			

			// ถ้าใช้แบบ allDay
			'start' => $row['book_date'],
			'end'   => date('Y-m-d', strtotime($row['book_date'].' +1 day')),
			'allDay'=> true,

			'backgroundColor' => $color,
			'borderColor'     => $color,

			'extendedProps' => [
				'book_id'   => $row['book_id'],
				'status'    => $row['status'],
				'start_time'=> $row['start_time'],
				'end_time'  => $row['end_time']
			]
		];
	}
}

echo json_encode($events);
?>