<?php 
// เรียกใช้ไฟล์สำหรับเชื่อมต่อฐานข้อมูล (PDO)
include 'include/connect_db.php';
// เรียกใช้ไฟล์ที่เก็บฟังก์ชันเสริม เช่น gotopage()
include 'include/function.php'; 

$query = 'SELECT 
    a.book_id, a.book_date, a.start_time, a.end_time, a.guest_qty,  
    a.sum_total, a.status, a.locations_name AS locations_name1, a.locations_map, 
    a.sum_hour, 
    b.name as locations_name, b.price_per_hour,  
    c.name AS food_package_name,  
    (c.price_per_qty * a.guest_qty) AS sum_food_package, 
    CASE WHEN a.status = 1 THEN "รับคำสั่งจองแล้ว" 
    WHEN a.status = 2 THEN "รอตรวจสอบการชำระเงิน" 
    WHEN a.status = 3 THEN "ยกเลิกงงาน" 
    WHEN a.status = 4 THEN "ชำระเงินไม่สำเร็จ" 
    WHEN a.status = 5 THEN "ชำระเงินสำเร็จ" 
    WHEN a.status = 6 THEN "เตรียมสถานที่" 
    WHEN a.status = 7 THEN "จัดเตรียมอาหาร" 
    WHEN a.status = 8 THEN "จัดงานเสร็จสิ้น" 
    ELSE "" END AS status_name 
    FROM booking a 
    LEFT JOIN locations b using(locations_id) 
    LEFT JOIN food_package c using(food_package_id) 
    WHERE a.book_id = :bid ';
$result = $con->prepare($query);
$result->execute(['bid' => $_POST['bid']]);
$rs = $result->fetch();

$query2 = 'SELECT SUM((price * qty)) AS sumall2 FROM booking_detail WHERE book_id = :bid';
$result2 = $con->prepare($query2);
$result2->execute(['bid' => $_POST['bid']]);
$rs2 = $result2->fetch();
?>
<form action="save_paid_booking.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="paid-book" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-lg" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">แจ้งชำระเงิน</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">รหัสการจอง: </td>
                                    <td><?php echo $rs['book_id']; ?></td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">วันที่วันงาน: </td>
                                    <td><?php echo showDate($rs['book_date']); ?></td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">เวลา: </td>
                                    <td><?php echo $rs['start_time'].' - '.$rs['end_time']; ?> รวม <?php echo $rs['sum_hour']; ?> ชั่วโมง</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">จำนวนแขก: </td>
                                    <td><?php echo $rs['guest_qty']; ?> คน</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">ค่าสถานที่: </td>
                                    <?php if (!empty($rs['locations_name1'])) { ?>
                                    <td>0.00 ฿</td>
                                    <?php } else { ?>
                                    <td><?php echo number_format($rs['price_per_hour'] * $rs['sum_hour']); ?> ฿</td>
                                    <?php } ?>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">ค่าเซ็ทอาหาร: </td>
                                    <td><?php echo number_format($rs['sum_food_package']); ?> ฿</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">ค่าอาหารจานเดียว: </td>
                                    <td><?php echo number_format($rs2['sumall2']); ?> ฿</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">รวมค่าใช้จ่ายทั้งหมด: </td>
                                    <td><?php echo number_format($rs['sum_total']); ?> ฿</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">ชำระเงินค่ามัดจำ 30%: </td>
                                    <td><?php echo number_format( 0.3* $rs['sum_total']); ?> ฿</td>
                                </tr>
                                <tr>
                                    <td style="text-align: right; font-weight: bold;">ชำระส่วนที่เหลือ: </td>
                                    <td><?php echo number_format( $rs['sum_total'] - (0.3 * $rs['sum_total']) ); ?> ฿</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h4>รายละเอียดการชำระเงิน</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="pdate">วันที่</label>
                        <input type="text" class="form-control" name="pdate" id="pdate" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="ptime">เวลา</label>
                        <input type="text" class="form-control" name="ptime" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="type">ชำระเงิน</label>
                        <select name="type" class="form-control" required>
                            <option value="1">ค่ามัดจำ</option>
                            <option value="2">ส่วนที่เหลือ</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="paid">ยอดเงิน</label>
                        <input type="number" class="form-control" name="paid" requried>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="fileupload">แนบไฟล์</label>
                        <input type="file" class="form-control" name="fileupload" required>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
                <input type="hidden" name="book_id" value="<?php echo $rs['book_id']; ?>">
                <input type="hidden" name="sum_total" value="<?php echo $rs['sum_total']; ?>">
                <input type="hidden" name="deposit" value="<?php echo 0.3 * $rs['sum_total']; ?>">
                <input type="hidden" name="outstan" value="<?php echo $rs['sum_total'] - (0.3 * $rs['sum_total']); ?>">
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>