<?php
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

// ตรวจสอบว่ามีค่า sess_id ในตัวแปร $_SESSION หรือไม่
// empty() จะคืนค่า true ถ้าตัวแปรไม่มีค่า, เป็นค่าว่าง หรือยังไม่ได้ถูกกำหนด
if (empty($_SESSION['sess_id'])) {
    // ถ้าไม่พบ sess_id (ผู้ใช้ยังไม่ได้เข้าสู่ระบบ)
    // เรียกฟังก์ชัน gotopage เพื่อแสดงข้อความแจ้งเตือน
    // และเปลี่ยนหน้าไปยัง index.php (หน้าเข้าสู่ระบบ)
    gotopage('login.php?act=pls_login');
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $system_fontend_title; ?></title>
    <!-- google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500&display=swap" rel="stylesheet">
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- custom css -->
    <link rel="stylesheet" href="css/style.css"> 
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Date Picker -->
    <link rel="stylesheet" href="backend/plugins/datepicker/dist/css/bootstrap-datepicker.css"  />
</head>
<body>
    <!-- Preload -->
    <div id="preloader">
        <div class="loader-container">
            <span class="food-emoji">🍽️</span> 
        </div>
    </div>

    <!-- Menu -->
    <?php include 'template/menu.php'; ?>

    <main>
       <section class="hero py-5">
            <div class="container">
                <div class="row align-items-center g-4">
                    <!-- ข้อความ -->
                    <div class="col-lg-12 text-center text-lg-start">
                        <h1 class="display-4 mb-3">รายการจอง</h1>
                        <p class="lead text-muted mb-4">
                            เราพร้อมดูแลทุกช่วงเวลาสำคัญของคุณ ด้วยทีมงานมืออาชีพ
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="services py-5">
            <div class="container">

                <div class="row g-4">
                    <div class="col-md-6 col-lg-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center; font-weight: bold;">รหัสการจอง</th>
                                            <th style="text-align: center; font-weight: bold;">วันที่-เวลา</th>
                                            <th style="text-align: center; font-weight: bold;">รวมค่าใช้จ่าย</th>
                                            <th style="text-align: center; font-weight: bold;">สถานะ</th>
                                            <th style="text-align: center; font-weight: bold;">&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $query = 'SELECT 
                                                a.book_id, a.book_date, a.start_time, a.end_time, 
                                                a.status, a.sum_total, 
                                                CASE WHEN a.status = 1 THEN "รับคำสั่งจองแล้ว" 
                                                WHEN a.status = 2 THEN "รอตรวจสอบการชำระเงิน" 
                                                WHEN a.status = 3 THEN "ยกเลิกงงาน" 
                                                WHEN a.status = 4 THEN "ชำระเงินไม่สำเร็จ" 
                                                WHEN a.status = 5 THEN "ชำระเงินมัดจำแล้ว" 
                                                WHEN a.status = 6 THEN "เตรียมสถานที่" 
                                                WHEN a.status = 7 THEN "จัดเตรียมอาหาร" 
                                                WHEN a.status = 8 THEN "ชำระเงินครบแล้ว" 
                                                WHEN a.status = 9 THEN "จัดงานเสร็จสิ้น" 
                                                ELSE "" END as status_name
                                                FROM booking a 
                                                WHERE a.member_id = :mid ';
                                            $result = $con->prepare($query);
                                            $result->execute(['mid' => $_SESSION['member_id']]);
                                            if ($result->rowCount()>0) {
                                                foreach ($result as $key => $value) {
                                        ?>
                                        <tr>
                                            <td style="text-align: center;"><?php echo $value['book_id']; ?></td>
                                            <td style="text-align: center;"><?php echo showDate($value['book_date']).' '.$value['start_time'].' - '.$value['end_time']; ?></td>
                                            <td style="text-align: right;"><?php echo number_format($value['sum_total']); ?></td>
                                            <td style="text-align: center;"><?php echo $value['status_name']; ?></td>
                                            <td>
                                                <a onclick="viewBook(<?php echo $value['book_id']; ?>)" class="btn btn-warning" title="ดูรายละเอียด"><i class="fas fa-search"></i></a>
                                                <?php if ($value['status']!=3 AND $value['status']!=8 AND $value['status']!=9) { ?>
                                                <a onclick="paidBook(<?php echo $value['book_id']; ?>)" class="btn btn-success" title="ชำระเงิน"><i class="fas fa-comment-dollar"></i></a>
                                                <?php } ?>
                                                <?php if ($value['status']<3) { ?>
                                                <a onclick="cnclBook(<?php echo $value['book_id']; ?>)" class="btn btn-danger" title="ยกเลิก"><i class="fas fa-times"></i></a>
                                                <?php } ?>
                                                <?php 
                                                    if ($value['status']==9) { 
                                                        $query_review = 'SELECT * FROM reviews WHERE book_id = :bid ';
                                                        $result_review = $con->prepare($query_review);
                                                        $result_review->execute(['bid' => $value['book_id'] ]);
                                                        if ($result_review->rowCount()>0) {} else {
                                                ?>
                                                <a onclick="reviewBook(<?php echo $value['book_id']; ?>)" class="btn btn-success" title="ให้คะแนนรีวิว"><i class="fas fa-star"></i></a>
                                                <?php } } ?>
                                            </td>
                                        </tr>
                                        <?php } } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
        <!-- footer -->
        <?php include 'template/footer.php'; ?>

    </main>

    <!-- Modal -->
    <div id="member-modal"></div>

    <!-- Scroll to top -->
    <a href="#" id="scrollToTopBtn" class="scroll-to-top-btn">
        <i class="fas fa-arrow-up"></i> 
    </a>

    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- Sweetalert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- custom js -->
    <script src="js/jsscript.js" type="text/javascript"></script>
    <!-- Date Picker -->
    <script type="text/javascript" src="backend/plugins/datepicker/dist/js/bootstrap-datepicker-custom.js"></script>
    <script type="text/javascript" src="backend/plugins/datepicker/dist/locales/bootstrap-datepicker.th.min.js" charset="UTF-8"></script>
    <script type="text/javascript">
        $(function() {
            <?php 
                if (!empty($_GET['act'])) { 
                    if ($_GET['act']=='save_success') {
            ?>
                Swal.fire({
                    title: 'บันทึกข้อมูลสำเร็จ',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='save_error') { ?>
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถบันทึกข้อมูลได้',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='save_duplicate') { ?>
                Swal.fire({
                    title: 'แจ้งเตือน',
                    text: 'รหัส หรือ ชื่อซ้ำ',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='upload_error') { ?>
                Swal.fire({
                    title: 'แจ้งเตือน',
                    text: 'ไม่สามารถอัปโหลดไฟล์ได้',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='del_success') { ?>
                Swal.fire({
                    title: 'ยกเลิกรายการจองสำเร็จ',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='del_error') { ?>
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถยกเลิกรายการจองได้',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
            <?php } } ?>
        });

        function viewBook (book_id) {
            let data = new Object();
            data.bid = book_id;

            $('#member-modal').load('view_booking_modal.php', data, function(){
                $("#view-book").modal('show');
            });
        }

        function paidBook (book_id) {
            let data = new Object();
            data.bid = book_id;

            $('#member-modal').load('paid_booking_modal.php', data, function(){
                $("#paid-book").modal('show');

                $('#pdate').datepicker({
                    format: 'dd/mm/yyyy',
                    todayBtn: true,
                    language: 'th',             //เปลี่ยน label ต่างของ ปฏิทิน ให้เป็น ภาษาไทย   (ต้องใช้ไฟล์ bootstrap-datepicker.th.min.js นี้ด้วย)
                    thaiyear: true              //Set เป็นปี พ.ศ.
                });  //กำหนดเป็นวันปัจุบัน
            });
        }

        function reviewBook (book_id) {
            let data = new Object();
            data.bid = book_id;

            $('#member-modal').load('add_review_modal.php', data, function(){
                $("#review-book").modal('show');
                $('.select2').select2();
            });
        }

        function cnclBook (book_id) {
            Swal.fire({
                title: "คุณแน่ใจหรือว่าต้องการยกเลิกรายการนี้?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'ยืนยัน',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type : "post",
                        url  : "cncl_booking.php",
                        data : {id_del:book_id},
                        success: function(response){
                            //console.log(response);
                            if (response=='true') {
                                top.window.location='my_booking.php?act=del_success';
                            } else {
                                top.window.location='my_booking.php?act=del_error';
                            }
                        }
                    });
                }
            });
        }
    </script>
    
</body>
</html>
