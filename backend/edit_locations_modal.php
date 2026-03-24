<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$query = 'SELECT * FROM locations where locations_id = :lid ';
$result = $con->prepare($query);
$result->execute(['lid' => $_POST['lid']]);
$rs = $result->fetch();
?>
<form action="update_locations.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="edit-locations" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-xl" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">แก้ไขข้อมูลสถานที่</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">ชื่อสถานที่ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?php echo $rs['name']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                       <div class="form-group">
                            <label for="area">ขนาด (ตรม.) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="area" value="<?php echo $rs['area']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                       <div class="form-group">
                            <label for="guest">รองรับแขกได้สูงสุด (คน) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="guest" value="<?php echo $rs['max_guest']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hour">จำนวนเวลาสูงสุดที่สามารถจองได้ (ชั่วโมง) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="hour" value="<?php echo $rs['max_hour']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="price">ค่าบริการต่อ 1 ชั่วโมง (บาท) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="price" value="<?php echo $rs['price_per_hour']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="detail">รายละเอียด <span class="text-danger">*</span></label>
                            <textarea name="detail" rows="8" class="form-control" required><?php echo $rs['detail']; ?></textarea>
                        </div>
                    </div>
                </div>
                <?php if (!empty($rs['photo'])) { ?>
                <div class="row">
                    <div class="col-md-6">
                        <img src="../<?php echo $rs['photo']; ?>" alt="" class="img-thumbnail">
                    </div>
                </div>
                <?php } ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fileupload">รูปภาพประกอบ</label>
                            <input type="file" class="form-control" name="fileupload">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="gmap">Google Map <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="gmap" value="<?php echo $rs['googlemap']; ?>" required>
                        </div>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
                <input type="hidden" name="id_edit" value="<?php echo $rs['locations_id']; ?>">
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>