<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 
?>
<form action="save_locations.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="add-locations" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-xl" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">เพิ่มข้อมูลสถานที่</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">ชื่อสถานที่ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                       <div class="form-group">
                            <label for="area">ขนาด (ตรม.) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="area" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                       <div class="form-group">
                            <label for="guest">รองรับแขกได้สูงสุด (คน) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="guest" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hour">จำนวนเวลาสูงสุดที่สามารถจองได้ (ชั่วโมง) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="hour" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="price">ค่าบริการต่อ 1 ชั่วโมง (บาท) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="price" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="detail">รายละเอียด <span class="text-danger">*</span></label>
                            <textarea name="detail" rows="8" class="form-control" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fileupload">รูปภาพประกอบ <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="fileupload" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="gmap">Google Map <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="gmap" required>
                        </div>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>