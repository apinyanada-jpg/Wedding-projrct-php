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

$query = 'SELECT * FROM locations WHERE locations_id = :pid';
$result = $con->prepare($query);
$result->execute(['pid' => $_GET['pid']]);
$rs = $result->fetch();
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
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style type="text/css" media="screen">
        .package-detail h2 {
            font-family: 'Playfair Display', serif;
        }

        .package-detail .btn-danger {
            background: linear-gradient(45deg, #c2185b, #e91e63);
            border: none;
        }

        .package-detail .btn-danger:hover {
            opacity: 0.9;
        }
    </style>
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
                        <h1 class="display-4 mb-3">Make Your Wedding Special</h1>
                        <p class="lead text-muted mb-4">
                            เราพร้อมดูแลทุกช่วงเวลาสำคัญของคุณ ด้วยทีมงานมืออาชีพ
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="package-detail services py-5">
            <div class="container">
                <div class="row g-5 align-items-center">

                    <!-- รูปแพ็คเกจ -->
                    <div class="col-lg-6">
                        <div class="position-relative">
                            <img src="<?php echo $rs['photo']; ?>" class="img-fluid rounded-4 shadow" alt="Wedding Package">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2">
                                Best Seller
                            </span>
                            <p>&nbsp;</p>
                            <?php echo $rs['detail']; ?>
                        </div>
                    </div>

                    <!-- รายละเอียด -->
                    <div class="col-lg-6">
                        <form action="save_booking.php" method="post">
                        <h2 class="fw-bold mb-3"><?php echo $rs['name']; ?></h2>
                        <h4>ราคา <?php echo number_format($rs['price']); ?> บาท/วัน</h4>
                        <div class="form-group">
                            <input type="text" class="form-control" name="bdate" id="bdate" placeholder="เลือกวันที่" required>
                        </div>
                        <br>
                        <div class="form-group">
                            <select name="start_time" class="form-control select2" required>
                                <option value="">ตั้งแต่เวลา</option>
                                <?php
                                    for ($hour = 8; $hour <= 24; $hour++) {
                                        if ($hour == 24) {
                                            $value = "23:59:59";   // สำหรับฐานข้อมูล
                                            $display = "24.00";    // สำหรับแสดงผล
                                        } else {
                                            $value = str_pad($hour, 2, "0", STR_PAD_LEFT) . ":00:00";
                                            $display = str_pad($hour, 2, "0", STR_PAD_LEFT) . ".00";
                                        }
                                        echo "<option value=\"$value\">$display</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="form-group">
                            <select name="end_time" class="form-control select2" required>
                                <option value="">ถึงเวลา</option>
                                <?php
                                    for ($hour = 8; $hour <= 24; $hour++) {
                                        if ($hour == 24) {
                                            $value = "23:59:59";   // สำหรับฐานข้อมูล
                                            $display = "24.00";    // สำหรับแสดงผล
                                        } else {
                                            $value = str_pad($hour, 2, "0", STR_PAD_LEFT) . ":00:00";
                                            $display = str_pad($hour, 2, "0", STR_PAD_LEFT) . ".00";
                                        }
                                        echo "<option value=\"$value\">$display</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="gorm-group">
                            <select name="food" id="food" class="form-control select2" required>
                                <option value="">เลือกเซ็ทอาหาร</option>
                                <?php 
                                    $query2 = 'SELECT * FROM food ';
                                    $result2 = $con->prepare($query2);
                                    $result2->execute();
                                    if ($result2->rowCount()>0) {
                                        foreach ($result2 as $key2 => $value2) {
                                            echo '<option value="'.$value2['food_id'].'">'.$value2['name'].'</option>';
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="gorm-group">
                            <input type="text" class="form-control" name="guest" id="guest" placeholder="จำนวนแขก" required>
                        </div>
                        <br>
                        <div class="gorm-group" id="cost"></div>
                        <br>
                        <div class="d-grid gap-3">
                            <a onclick="Calculate()" class="btn btn-outline-dark rounded-pill">
                                คำนวณค่าใช้จ่าย
                            </a>
                            <button type-="submit" class="btn btn-danger btn-lg rounded-pill">
                                <i class="fas fa-calendar-check me-2"></i>ยืนยันการจอง
                            </button>
                            <input type="hidden" name="loc_price" id="loc_price" value="<?php echo $rs['price']; ?>">
                            <input type="hidden" name="loc_id" value="<?php echo $rs['locations_id']; ?>">
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>

        <section class="bg-light py-5">
            <div class="container">
                <h3 class="fw-bold text-center mb-4">รายละเอียดแพ็คเกจ</h3>
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        <i class="fas fa-utensils fa-3x text-danger mb-3"></i>
                        <h5>อาหารคุณภาพ</h5>
                        <p class="text-muted">คัดสรรวัตถุดิบพรีเมียมโดยเชฟมืออาชีพ</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-camera fa-3x text-danger mb-3"></i>
                        <h5>ภาพถ่ายระดับมืออาชีพ</h5>
                        <p class="text-muted">เก็บทุกโมเมนต์สำคัญของคุณ</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-music fa-3x text-danger mb-3"></i>
                        <h5>ระบบแสง สี เสียง</h5>
                        <p class="text-muted">ครบครันระดับงานโรงแรม 5 ดาว</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="services py-5">
            <div class="container">
                <h2 class="text-center mb-5">Food Package</h2>
                <div class="row g-4">
                     <?php
                        $query = 'SELECT * FROM food ORDER BY rand()';
                        $result = $con->prepare($query); 
                        $result->execute();
                        if ($result->rowCount()>0) {
                            foreach ($result as $key => $value) {
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="<?php echo $value['photo']; ?>" class="card-img-top" alt="">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo $value['name']; ?></h5>
                                <p class="card-text text-muted">
                                    <?php echo $value['detail']; ?>
                                </p>
                                <p>
                                    ราคา <?php echo number_format($value['price_per_qty']); ?> / คน
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php } } ?>

                </div>
            </div>
        </section>
        
        <!-- footer -->
        <?php include 'template/footer.php'; ?>

    </main>

    <!-- Scroll to top -->
    <a href="#" id="scrollToTopBtn" class="scroll-to-top-btn">
        <i class="fas fa-arrow-up"></i> 
    </a>

    <!-- jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- custom js -->
    <script src="js/jsscript.js" type="text/javascript"></script>
    <!-- Date Picker -->
    <script type="text/javascript" src="backend/plugins/datepicker/dist/js/bootstrap-datepicker-custom.js"></script>
    <script type="text/javascript" src="backend/plugins/datepicker/dist/locales/bootstrap-datepicker.th.min.js" charset="UTF-8"></script>
    <!-- Sweetalert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Select 2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $(function(){
            $('.select2').select2()

            $('#bdate').datepicker({
                format: 'dd/mm/yyyy',
                todayBtn: true,
                language: 'th',             //เปลี่ยน label ต่างของ ปฏิทิน ให้เป็น ภาษาไทย   (ต้องใช้ไฟล์ bootstrap-datepicker.th.min.js นี้ด้วย)
                thaiyear: true              //Set เป็นปี พ.ศ.
            });  //กำหนดเป็นวันปัจุบัน

            $('select[name="start_time"], select[name="end_time"]').on('change', function() {
                checkTime();
            });

            <?php 
                if (!empty($_GET['act'])) { 
                    if ($_GET['act']=='save_success') {
            ?>
                Swal.fire({
                    title: 'บันทึกข้อมูลเรียบร้อย',
                    icon: 'success',
                    confirmButtonText: 'ตกลง',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        top.window.location='my_booking.php';
                    }
                });
            <?php } else if ($_GET['act']=='save_error') { ?>
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด!',
                    text: 'ไม่สามารถบันทึกข้อมูลได้',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='booking_duplicate') { ?>
                Swal.fire({
                    title: 'ไม่สามารถจองซ้ำได้!',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            <?php } } ?>
        });

        function Calculate () {
            var food = $('#food').val();
            var guest = $('#guest').val();

            if (food=='' || guest=='') {
                Swal.fire({
                    title: 'แจ้งเตือน!',
                    text: 'กรุณาเลือกเซ็ทอาหารและจำนวนแขก',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            } else {
                $.ajax({
                    type : "post",
                    url  : "get_food.php",
                    data : {fid:food},
                    success: function(response){
                        //console.log(response);
                        var sumtotal = parseInt($('#loc_price').val()) + (parseInt(guest) * parseInt(response));
                        var showHtml = '';
                        showHtml += '<p>';
                        showHtml += '<b>ค่าสถานที่: </b>' + parseInt($('#loc_price').val()).toLocaleString()  + ' บาท';
                        showHtml += '<br><b>ค่าอาหาร: </b>' + response + ' บาท / คน';
                        showHtml += '<br><b>จำนวนแขก: </b>' + guest + ' คน';
                        showHtml += '<br><b>คำนวณค่าใช้จ่าย: </b>' + parseInt($('#loc_price').val()).toLocaleString() + ' ( ' + response + ' x ' + guest + ' )';
                        showHtml += '<br><b>รวมค่าใช้จ่ายทั้งสิ้น: </b> ' + sumtotal.toLocaleString() + ' บาท';
                        showHtml += '</p>';

                        $('#cost').html(showHtml);
                    }
                });
            }
        }

        function checkTime() {
            var start = $('select[name="start_time"]').val();
            var end   = $('select[name="end_time"]').val();

            if (start && end) {

                if (start === end) {
                    alert('ไม่สามารถเลือกเวลาเดียวกันได้');
                    $('select[name="end_time"]').val('').trigger('change');
                    return;
                }

                if (end <= start) {
                    alert('เวลาเลิกต้องมากกว่าเวลาเริ่ม');
                    $('select[name="end_time"]').val('').trigger('change');
                    return;
                }
            }
        }
    </script>
    
</body>
</html>
