<?php 
// เรียกใช้ไฟล์สำหรับเชื่อมต่อฐานข้อมูล (PDO)
include '../include/connect_db.php';
// เรียกใช้ไฟล์ที่เก็บฟังก์ชันเสริม เช่น gotopage()
include '../include/function.php'; 

$query_book = 'SELECT 
    a.book_id, a.book_date, a.start_time, a.end_time, a.guest_qty,  a.create_date, 
    a.status, a.locations_id, a.food_package_id, a.locations_name, a.locations_map, 
    a.sum_total, a.sum_hour, 
    CASE WHEN a.status = 1 THEN "รับคำสั่งจองแล้ว" 
    WHEN a.status = 2 THEN "รอตรวจสอบการชำระเงิน" 
    WHEN a.status = 3 THEN "ยกเลิกงงาน" 
    WHEN a.status = 4 THEN "ชำระเงินไม่สำเร็จ" 
    WHEN a.status = 5 THEN "ชำระเงินมัดจำแล้ว" 
    WHEN a.status = 6 THEN "เตรียมสถานที่" 
    WHEN a.status = 7 THEN "จัดเตรียมอาหาร" 
    WHEN a.status = 8 THEN "ชำระเงินครบแล้ว" 
    WHEN a.status = 9 THEN "จัดงานเสร็จสิ้น"
    ELSE "" END AS status_name, 
    d.name AS member_name, d.tel 
    FROM booking a 
    LEFT JOIN locations b using(locations_id) 
    LEFT JOIN food_package c using(food_package_id) 
    LEFT JOIN member d using(member_id) 
    WHERE a.book_id = :bid ';
$result_book = $con->prepare($query_book);
$result_book->execute(['bid' => $_POST['bid']]);
$rs_book = $result_book->fetch();
?>
<form action="save_booking_track.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="add-booking-track" aria-hidden="true">
  	<div class="modal-dialog modal-xl" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">อัปเดทข้อมูลการจัดงาน</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <b>รหัสการจอง: </b> <?php echo $rs_book['book_id']; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <b>วันที่ทำการจอง:</b> <?php echo $rs_book['create_date']; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <b>วันจัดงาน: </b><?php echo $rs_book['book_date']; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <b>เวลา:</b> <?php echo $rs_book['start_time'].' - '.$rs_book['end_time']; ?> <b>รวม: </b> <?php echo $rs_book['sum_hour']; ?> ชั่วโมง
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <b>จำนวนแขก: </b><?php echo $rs_book['guest_qty']; ?> คน
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <b>ผู้จอง: </b> <?php echo $rs_book['member_name'].'<br>'.$rs_book['tel']; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <b>สถานะ:</b> <?php echo $rs_book['status_name']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>สถานที่</h4>
                                    </div>
                                </div>
                                <?php 
                                    if (!empty($rs_book['locations_id'])) {
                                    $query_loc = 'SELECT * FROM locations WHERE locations_id = :lid ';
                                    $result_loc = $con->prepare($query_loc);
                                    $result_loc->execute(['lid' => $rs_book['locations_id']]);
                                    $rs_loc = $result_loc->fetch();
                                ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <a href="locations_detail.php?pid=<?php echo $rs_loc['locations_id']; ?>" target="_new"><?php echo $rs_loc['name']; ?></a><br>
                                        <b>พื้นที่:</b> <?php echo $rs_loc['area']; ?> ตรม.<br>
                                        <b>รองรับแขกได้:</b> <?php echo $rs_loc['max_guest']; ?> คน<br>
                                        <b>ราคา:</b> <?php echo number_format($rs_loc['price_per_hour']); ?> บาท/ชั่วโมง<br>
                                    </div>
                                </div>
                                <?php } else { ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <b><?php echo $rs_book['locations_name']; ?></b> <br>
                                        <?php if (!empty($rs_book['locations_map'])) { ?><a href="<?php echo $rs_book['locations_map']; ?>" title="">แผนที่</a><?php } ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>เซ็ทอาหาร</h4>
                                    </div>
                                </div>
                                <?php 
                                    $query_fp = 'SELECT * FROM food_package WHERE food_package_id = :fpid ';
                                    $result_fp = $con->prepare($query_fp);
                                    $result_fp->execute(['fpid' => $rs_book['food_package_id']]);
                                    $rs_fp = $result_fp->fetch();
                                    $sum_price_fp = $rs_fp['price_per_qty'] * $rs_book['guest_qty'];
                                ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <b><?php echo $rs_fp['name']; ?></b><br>
                                        <p><?php echo $rs_fp['detail']; ?></p>
                                        <b>ราคา:</b> <?php echo number_format($rs_fp['price_per_qty']); ?> /คน<br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>รายการอาหารจานเดียว</h4>
                                    </div>
                                </div>
                                <?php 
                                    $sum_f = 0;
                                    $query_f = 'SELECT 
                                        a.qty,a.price, b.name 
                                        FROM booking_detail a
                                        LEFt JOIN food b using(food_id)  
                                        WHERE book_id = :bid ';
                                    $result_f = $con->prepare($query_f);
                                    $result_f->execute(['bid' => $rs_book['book_id']]);
                                    if ($result_f->rowCount()>0) { 
                                ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                    <th style="text-align: center; font-weight: bold;">รายการ</th>
                                                    <th style="text-align: center; font-weight: bold;">ราคา/หน่วย</th>
                                                    <th style="text-align: center; font-weight: bold;">จำนวน</th>
                                                    <th style="text-align: center; font-weight: bold;">เป็นเงิน</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($result_f as $key2 => $value2) { $sum_f += ($value2['qty'] * $value2['price']); ?>
                                                <tr>
                                                    <td style="text-align: center;"><?php echo $key2+1; ?></td>
                                                    <td><?php echo $value2['name']; ?></td>
                                                    <td style="text-align: right;"><?php echo number_format($value2['price']); ?></td>
                                                    <td style="text-align: center;"><?php echo $value2['qty']; ?></td>
                                                    <td style="text-align: right;"><?php echo number_format($value2['qty'] * $value2['price']); ?></td>
                                                </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td colspan="4" style="text-align: center; font-weight: bold;">รวมเป็นเงิน</td>
                                                    <td style="text-align: right;"><?php echo number_format($sum_f); ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>สรุปค่าใช้จ่าย</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <?php $sum_total = 0; ?>
                                        <table class="table table-striped">
                                            <tbody>
                                                <tr>
                                                    <td style="text-align: left;">1.ค่าสถานที่</td>
                                                    <td style="text-align: right;"><?php if (!empty($rs_loc['price_per_hour'])) { echo number_format($rs_loc['price_per_hour'] * $rs_book['sum_hour']); } ?></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: left;">2.ค่าเซ็ทอาหาร</td>
                                                    <td style="text-align: right;"><?php if (!empty($sum_price_fp)) { echo number_format($sum_price_fp); } ?></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: left;">3.ค่าอาหารจานเดียว</td>
                                                    <td style="text-align: right;"><?php if (!empty($sum_f)) { echo number_format($sum_f); } ?></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: left; font-weight: bold;">รวมเป็นเงิน</td>
                                                    <td style="text-align: right;"><?php echo number_format($rs_book['sum_total']); ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>รายการดำเนินการ</h4>
                                    </div>
                                </div>
                                <?php 
                                ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                    <th style="text-align: center; font-weight: bold;">ดำเนินการ</th>
                                                    <th style="text-align: center; font-weight: bold;">หมายเหตุ</th>
                                                    <th style="text-align: center; font-weight: bold;">เมื่อ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $query_track = 'SELECT 
                                                        status, note, update_date, 
                                                        CASE WHEN status = 1 THEN "รับคำสั่งจองแล้ว" 
                                                        WHEN status = 2 THEN "รอตรวจสอบการชำระเงิน" 
                                                        WHEN status = 3 THEN "ยกเลิกงงาน" 
                                                        WHEN status = 4 THEN "ชำระเงินไม่สำเร็จ" 
                                                        WHEN status = 5 THEN "ชำระเงินสำเร็จ" 
                                                        WHEN status = 6 THEN "เตรียมสถานที่" 
                                                        WHEN status = 7 THEN "จัดเตรียมอาหาร" 
                                                        WHEN status = 8 THEN "จัดงานเสร็จสิ้น" 
                                                        ELSE "" END AS status_name 
                                                        FROM booking_track 
                                                        WHERE book_id = :bid ';
                                                    $result_track = $con->prepare($query_track);
                                                    $result_track->execute(['bid' => $rs_book['book_id']]);
                                                    if ($result_track->rowCount()>0) {
                                                        foreach ($result_track as $key3 => $value3) {
                                                ?>
                                                <tr>
                                                    <td style="text-align: center;"><?php echo $key3+1; ?></td>
                                                    <td><?php echo $value3['status_name']; ?></td>
                                                    <td><?php echo $value3['note']; ?></td>
                                                    <td style="text-align: center;"><?php echo $value3['update_date']; ?></td>
                                                </tr>
                                                <?php } } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">สถานะ</label>
                            <select name="status" class="form-control select2" required>
                                <option value="">เลือก</option>
                                <option value="6">เตรียมสถานที่</option>
                                <option value="7">จัดเตรียมอาหาร</option>
                                <option value="9">จัดงานเสร็จสิ้น</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6"></div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">หมายเหตุ</label>
                            <textarea name="note" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">วันที่อัปเดท</label>
                            <input type="text" class="form-control" value="<?php echo date("Y-m-d H:i:s"); ?>" disabled>
                        </div>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
                <input type="hidden" name="booking_id" value="<?php echo $rs_book['book_id']; ?>">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>