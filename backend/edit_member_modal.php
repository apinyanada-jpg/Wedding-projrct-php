<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$query = 'SELECT * FROM member where member_id = :mid ';
$result = $con->prepare($query);
$result->execute(['mid' => $_POST['mid']]);
$rs = $result->fetch();
?>
<form action="update_member.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="edit-member" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-lg" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">แก้ไขข้อมูลสมาชิก</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?php echo $rs['name']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tel">เบอร์โทรศัพท์ </label>
                            <input type="text" class="form-control" name="tel" value="<?php echo $rs['tel']; ?>">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">อีเมล </label>
                            <input type="text" class="form-control" name="email" value="<?php echo $rs['email']; ?>" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pass">รหัสผ่าน </label>
                            <input type="password" class="form-control" name="pass">
                        </div>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
                <input type="hidden" name="id_edit" value="<?php echo $rs['member_id']; ?>">
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>