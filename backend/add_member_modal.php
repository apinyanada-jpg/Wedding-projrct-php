<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 
?>
<form action="save_branch.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="add-branch" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-lg" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">เพิ่มข้อมูลสาขา</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="bcode">รหัสสาขา <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="bcode" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">ชื่อสาขา <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="address">ที่อยู่ <span class="text-danger">*</span></label>
                            <textarea name="address" rows="4" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="contact">ข้อมูลติดต่อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="contact" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">สถานะ <span class="text-danger">*</span></label>
                            <select name="status" class="form-control select2" required>
                                <option value="1">Active</option>
                                <option value="2">Non Active</option>
                            </select>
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