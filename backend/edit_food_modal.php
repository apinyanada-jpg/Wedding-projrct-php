<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

$query = 'SELECT * FROM food where food_id = :fid ';
$result = $con->prepare($query);
$result->execute(['fid' => $_POST['fid']]);
$rs = $result->fetch();
?>
<form action="update_food.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="edit-food" tabindex="-1" aria-hidden="true">
  	<div class="modal-dialog modal-xl" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">แก้ไขข้อมูลอาหาร</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">ชื่อเซ็ท <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?php echo $rs['name']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="price">ราคา (บาท) / คน <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="price" value="<?php echo $rs['price']; ?>" required>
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
                            <label for="fileupload">รูปภาพประกอบ </label>
                            <input type="file" class="form-control" name="fileupload">
                        </div>
                    </div>
                </div>
          	</div>
          	<div class="modal-footer">
                <input type="hidden" name="id_edit" value="<?php echo $rs['food_id']; ?>">
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>