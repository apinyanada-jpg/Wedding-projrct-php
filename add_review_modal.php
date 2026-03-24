<?php 
// เรียกใช้ไฟล์สำหรับเชื่อมต่อฐานข้อมูล (PDO)
include 'include/connect_db.php';
// เรียกใช้ไฟล์ที่เก็บฟังก์ชันเสริม เช่น gotopage()
include 'include/function.php'; 

$query = 'SELECT * 
    FROM booking a  
    WHERE a.book_id = :bid ';
$result = $con->prepare($query);
$result->execute(['bid' => $_POST['bid']]);
$rs = $result->fetch();

$query2 = 'SELECT SUM((price * qty)) AS sumall2 FROM booking_detail WHERE book_id = :bid';
$result2 = $con->prepare($query2);
$result2->execute(['bid' => $_POST['bid']]);
$rs2 = $result2->fetch();
?>
<form action="save_review_booking.php" method="post" class="form" enctype="multipart/form-data">
<div class="modal fade" id="review-book" aria-hidden="true">
  	<div class="modal-dialog modal-lg" style="width: 100%;">
      	<div class="modal-content">
          	<div class="modal-header bg-header-modals">
              	<h4 class="modal-title " id="myModalLabel2">ให้คะแนนรีวิว</h4>
              	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
          	</div>
          	<div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label for="score">คะแนน</label>
                        <select name="score" class="form-control select2" required>
                            <option value="">เลือก</option>
                            <option value="5">5 ดีมาก</option>
                            <option value="4">4 ดี</option>
                            <option value="3">3 เฉยๆ</option>
                            <option value="2">2 พอใช้</option>
                            <option value="1">1 ไม่ดี</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label for="note">เขียนรีวิว</label>
                        <textarea name="note" rows="6" class="form-control" required></textarea>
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
            	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึก</button>
            	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> ปิด</button>
          	</div>
          </div>
    </div>
</div>
</form>