<?php 
header('Content-Type: application/json; charset=utf-8');

// เรียกใช้ไฟล์สำหรับเชื่อมต่อฐานข้อมูล (PDO)
include 'include/connect_db.php';
// เรียกใช้ไฟล์ที่เก็บฟังก์ชันเสริม เช่น gotopage()
include 'include/function.php'; 

$events = [];

$query = 'SELECT * from holiday';
$result = $con->prepare($query);
$result->execute();
if ($result->rowCount()>0) {
	foreach ($result as $key => $value) {
		$events[] = [
	        'id'    => 'h-'.($key+1),
	        'title' => $value['name'],
	        'start' => $value['start_date'],
	        'end'   => date('Y-m-d', strtotime($value['end_date'].' +1 day')),
	        'color' => '#f56954'
	    ];
	}
}

if ($_SESSION['role_id']==1) {
	$query = 'SELECT
		a.leave_id, a.start_date, a.end_date, a.leave_sum_day, 
		concat(b.title, b.first_name, " ", b.last_name) as emp_name, 
		c.name as leave_type_name 
		FROM 
		leave_data a 
		LEFT JOIN employee b using(employee_id) 
		LEFT JOIN leave_type c using(leave_type_id) 
	';
	$result = $con->prepare($query);
	$result->execute();
	if ($result->rowCount()>0) {
		foreach ($result as $key => $value) {
			$events[] = [
		        'id'    			=> $value['leave_id'],
		        'title' 			=> $value['emp_name'].' ลา'.$value['leave_type_name'].' '.$value['leave_sum_day'].' วัน',
		        'start' 			=> $value['start_date'],
		        'end'   			=> date('Y-m-d', strtotime($value['end_date'].' +1 day')),
		        'allDay'			=> true,
	            'backgroundColor' 	=> '#00a65a', 
	            'extendedProps' => [
	        		'leave_id' => $value['leave_id']
	    		]
		    ];
		}
	}
} else if ($_SESSION['role_id']==2 AND $_SESSION['approve_role']==1) {
	$query = 'SELECT
		a.leave_id, a.start_date, a.end_date, a.leave_sum_day, 
		concat(b.title, b.first_name, " ", b.last_name) as emp_name, 
		c.name as leave_type_name 
		FROM 
		leave_data a 
		INNER JOIN employee b using(employee_id) 
		LEFT JOIN leave_type c using(leave_type_id) 
		WHERE 
		b.department_id = :dept_id 
	';
	$result = $con->prepare($query);
	$result->execute(['dept_id'  => $_SESSION['emp_dept']]);

	if ($result->rowCount()>0) {
		foreach ($result as $key => $value) {
			$events[] = [
		        'id'    			=> $value['leave_id'],
		        'title' 			=> $value['emp_name'].' ลา'.$value['leave_type_name'].' '.$value['leave_sum_day'].' วัน',
		        'start' 			=> $value['start_date'],
		        'end'   			=> date('Y-m-d', strtotime($value['end_date'].' +1 day')),
		        'allDay'			=> true,
	            'backgroundColor' 	=> '#00a65a', 
	            'extendedProps' => [
	        		'leave_id' => $value['leave_id']
	    		]
		    ];
		}
	}
} else if ($_SESSION['role_id']==2 AND $_SESSION['approve_role']==0) {
	$query = 'SELECT
		a.leave_id, a.start_date, a.end_date, a.leave_sum_day, 
		concat(b.title, b.first_name, " ", b.last_name) as emp_name, 
		c.name as leave_type_name, 
		CASE WHEN a.leave_status = 1 THEN "#ffc107"
		WHEN a.leave_status = 2 THEN "#00a65a" 
		WHEN a.leave_status = 3 THEN "#dc3545" 
		WHEN a.leave_status = 4 THEN "#00a65a" 
		WHEN a.leave_status = 5 THEN "#dc3545" 
		ELSE "" END as color 
		FROM 
		leave_data a 
		LEFT JOIN employee b using(employee_id) 
		LEFT JOIN leave_type c using(leave_type_id) 
		WHERE 
		a.employee_id = :emp_id 
	';
	$result = $con->prepare($query);
	$result->execute(['emp_id' => $_SESSION['emp_id']]);

	if ($result->rowCount()>0) {
		foreach ($result as $key => $value) {
			$events[] = [
		        'id'    			=> $value['leave_id'],
		        'title' 			=> $value['leave_type_name'].' '.$value['leave_sum_day'].' วัน',
		        'start' 			=> $value['start_date'],
		        'end'   			=> date('Y-m-d', strtotime($value['end_date'].' +1 day')),
		        'allDay'			=> true,
	            'backgroundColor' 	=> $value['color'], 
	            'extendedProps' => [
	        		'leave_id' => $value['leave_id']
	    		]
		    ];
		}
	}
}

echo json_encode($events);
?>