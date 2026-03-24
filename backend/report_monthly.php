<?php
include '../include/connect_db.php';
include '../include/function.php';

header('Content-Type: application/json');

$query = "
WITH sumfood AS (
    SELECT 
        DATE_FORMAT(c.book_date, '%Y-%m') AS ym,
        SUM(a.qty * b.price) AS total_food
    FROM booking_detail a
    LEFT JOIN food b USING(food_id)
    LEFT JOIN booking c ON a.book_id = c.book_id
    WHERE c.status >= 5
    GROUP BY ym
),
sumbooking AS (
    SELECT
        DATE_FORMAT(a.book_date, '%Y-%m') AS ym,
        SUM(b.price + (a.guest_qty * c.price_per_qty)) AS total_booking
    FROM booking a
    LEFT JOIN locations b USING(locations_id)
    LEFT JOIN food_package c USING(food_package_id)
    WHERE a.status >= 5
    GROUP BY ym
)
SELECT 
    sb.ym,
    COALESCE(sb.total_booking,0) + COALESCE(sf.total_food,0) AS grand_total
FROM sumbooking sb
LEFT JOIN sumfood sf ON sb.ym = sf.ym
ORDER BY sb.ym DESC
LIMIT 12
";

$stmt = $con->prepare($query);
$stmt->execute();

$data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = [
        'month' => $row['ym'],
        'total' => (float)$row['grand_total']
    ];
}

echo json_encode(array_reverse($data)); // เรียงเก่า -> ใหม่
?>