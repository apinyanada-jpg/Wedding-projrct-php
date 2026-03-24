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
//ถ้ามีการส่งค่าสถานที่มา
if (!empty($_GET['lid'])) {
    $_SESSION['lid'] = $_GET['lid'];
    unset($_SESSION['lname']);
    unset($_SESSION['lmap']);
}
if (!empty($_GET['fpid'])) {
    $_SESSION['fpid'] = $_GET['fpid'];
}

//รับค่าตัวแปร act 
if (!empty($_GET['act'])) {
    //เพิ่มข้อมูล สินค้า
    if ($_GET['act']=='add') {
        //ถ้ามีรหัสอาหารและเครื่องดื่ม
        if (!empty($_GET['fid'])) {
            //เช็คว่ามีรหัส สินค้า นี้ใรตัวแปร session หรือยัง
            //ถ้ามีแล้ว
            if(isset($_SESSION['cart'][$_GET['fid']])) {
                //ถ้ามีการส่งค่าจำนวนมาด้วย
                $_SESSION['cart'][$_GET['fid']] ++;
            //ถ้ายังไม่มี
            } else {
                //ถ้ามีการส่งค่าจำนวนมาด้วย
                $_SESSION['cart'][$_GET['fid']] = 1;
            }
        }
    //อัปเดทข้อมูลจำนวนรายการอาหารและเครื่องดื่ม
    } else if ($_GET['act']=='update') { 
        //รับค่าตัวแปรจำนวนแบบอาเรย์
        $amount_array = isset($_POST['amount']) ? $_POST['amount'] : '';
        //วนลูปเพื่อเอาจำนวนมาอัปเดทในตัวแปร session
        if ($amount_array!='') {
            foreach($amount_array as $fid => $amount) {
                $_SESSION['cart'][$fid] = $amount;
            }
         }
    //ลบข้อมุลรายการอาหารและเครื่องดื่ม
    } else if ($_GET['act']=='remove') {
        unset($_SESSION['cart'][$_GET['fid']]);
    //ลบตะกร้าสินค้า
    } else if ($_GET['act']=='del') {
        unset($_SESSION['lid']);
        unset($_SESSION['fpid']);
        unset($_SESSION['cart']);
        unset($_SESSION['lname']);
        unset($_SESSION['lmap']);
    } else if ($_GET['act']=='des_loc') {
         unset($_SESSION['lid']);
    } else if ($_GET['act']=='update_loc') {
        if (!empty($_POST['lname'])) {
            $_SESSION['lname'] = $_POST['lname'];
            unset($_SESSION['lid']);
        }
        if (!empty($_POST['lmap'])) {
            $_SESSION['lmap'] = $_POST['lmap'];
            unset($_SESSION['lid']);
        }
    }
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
                <form action="?act=update_loc" method="post">
                <div class="row align-items-center mb-4">
                    <h4 class="mb-1">
                        1.สถานที่ 
                        <?php if (!empty($_SESSION['lid'])) { ?>
                        <a href="locations.php" class="btn btn-warning" style="float: right;">เปลี่ยนสถานที่</a>
                        <a href="add_booking.php?act=des_loc" class="btn btn-danger" style="float: right;">ยกเลิกสถานที่</a>
                        <?php } else { ?>
                        <a href="locations.php" class="btn btn-warning" style="float: right;">เลือกสถานที่</a>
                        <button class="btn btn-info" type="submit" style="float: right;">อัปเดทสถานที่</button>
                        <?php } ?>
                    </h4>
                    <hr class="mt-1">
                    <?php 
                        if (!empty($_SESSION['lid'])) {  
                            $query_loc = 'SELECT * FROM locations WHERE locations_id = :lid';
                            $result_loc = $con->prepare($query_loc);
                            $result_loc->execute(['lid' => $_SESSION['lid']]);
                            if ($result_loc->rowCount()>0) {
                                $rs_loc = $result_loc->fetch();
                    ?>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>
                                    <img src="<?php echo $rs_loc['photo']; ?>" alt="" width="100px">
                                </td>
                                <td><?php echo $rs_loc['name']; ?></td>
                                <td><?php echo number_format($rs_loc['price'], 2); ?> บาท/วัน</td>
                            </tr>
                        </tbody>
                    </table>
                    <input type="hidden" name="locp" id="locp" value="<?php echo $rs_loc['price']; ?>">
                    <?php } } else { ?>
                    <h4>(กรณีที่ไม่ได้ใช้สถานที่ของทางเราคุณต้องป้อนชื่อสถานที่และแนบลิ้งค์แผนที่ให้เรา)</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lname">ชื่อสถานที่</label>
                                <input type="text" class="form-control" name="lname" id="lname" value="<?php if (!empty($_SESSION['lname'])) { echo $_SESSION['lname']; } ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lmap">ลิ้งค์แผนที่</label>
                                <input type="text" class="form-control" name="lmap" id="lmap" value="<?php if (!empty($_SESSION['lmap'])) { echo $_SESSION['lmap']; } ?>">
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                </form>
                <div class="row align-items-center mb-4">
                    <h4 class="mb-1">
                        2.เซ็ทอาหาร
                        <?php if (!empty($_SESSION['lid'])) { ?>
                        <a href="food_package.php" class="btn btn-warning" style="float: right;">เปลี่ยนเซ็ทอาหาร</a>
                        <?php } else { ?>
                        <a href="food_package.php" class="btn btn-warning" style="float: right;">เลือกเซ็ทอาหาร</a>
                        <?php } ?>
                    </h4>
                    <hr class="mt-1">
                    <?php
                        if (!empty($_SESSION['fpid'])) { 
                            $query_fp = 'SELECT * FROM food_package WHERE food_package_id = :fpid ';
                            $result_fp = $con->prepare($query_fp);
                            $result_fp->execute(['fpid' => $_SESSION['fpid']]);
                            $rs_fp = $result_fp->fetch();
                    ?>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>
                                    <img src="<?php echo $rs_fp['photo']; ?>" alt="" width="100px">
                                </td>
                                <td><?php echo $rs_fp['name']; ?></td>
                                <td><?php echo number_format($rs_fp['price_per_qty'], 2); ?> บาท/คน</td>
                            </tr>
                        </tbody>
                    </table>
                    <input type="hidden" name="pqty" id="pqty" value="<?php echo $rs_fp['price_per_qty']; ?>">
                    <?php } ?>
                </div>
                <form action="?act=update" method="post">
                <div class="row align-items-center mb-4">
                    <h4 class="mb-1">
                        3.อาหารจานเดียว
                        <a href="food.php" class="btn btn-warning" style="float: right;">เลือกอาหาร</a>
                        <button type="submit" class="btn btn-info" style="float: right; margin-right: 5px;">แก้ไขจำนวน</button>
                    </h4>
                    <hr class="mt-1">
                    <?php if (!empty($_SESSION['cart'])) { ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                <th style="text-align: center; font-weight: bold;">&nbsp;</th>
                                <th style="text-align: center; font-weight: bold;">รายการ</th>
                                <th style="text-align: center; font-weight: bold;">ราคา/หน่วย</th>
                                <th style="text-align: center; font-weight: bold;">จำนวน</th>
                                <th style="text-align: center; font-weight: bold;">เป็นเงิน (บาท)</th>
                                <th style="text-align: center; font-weight: bold;">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php 
                                //ประกาศค่าตัวแปรที่ใช้ในการคำนวณ
                                $sum_price = $sum_total = $sum_amt = 0;
                                //ตรวจสอบว่าถ้าตัวแปร session ไม่ใช่ค่าว่าง
                                if (!empty($_SESSION['cart'])) { $i=0;
                                    //วนลูปเพื่อดึงข้อมูลรายการอาหารและเครื่องดื่ม
                                    foreach ($_SESSION['cart'] as $fid => $amt) { $i++;
                                        //คิวรี่ดึงข้อมูลรายการอาหารและเครื่องดื่มจากฐานข้อมูล
                                        $query = 'SELECT * 
                                            FROM food 
                                            WHERE food_id = :fid ';
                                        $result = $con->prepare($query);
                                        $result->execute(['fid'  => $fid]);
                                        //ถ้ามีข้อมูลรายการอาหารและเครื่องดื่ม
                                        if ($result->rowCount()>0) {
                                            $rs = $result->fetch();
                                            //คำนวณราคา จำนวน * ราคา
                                            $sum_price = $amt * $rs['price'];
                                            $sum_total += $sum_price;
                                            $sum_amt += $amt;
                            ?>
                            <tr>
                                <td style="text-align: center;"><?php echo $i; ?></td>
                                <td style="text-align: center;">
                                    <img src="<?php echo $rs['photo']; ?>" alt="" width="100px">
                                </td>
                                <td><?php echo $rs['name']; ?></td>
                                <td style="text-align: right;"><?php echo number_format($rs['price']); ?></td>
                                <td style="text-align: center; width: 10%;">
                                    <input type="number" style="text-align: right;" class="form-control" min="1" name="amount[<?php echo $fid; ?>]" value="<?php echo $amt; ?>">
                                </td>
                                <td style="text-align: right;"><?php echo number_format($sum_price); ?></td>
                                <td style="text-align: center;">
                                    <a href="add_booking.php?act=remove&fid=<?php echo $fid; ?>" class="btn btn-danger">ลบ</a>
                                </td>
                            </tr>
                            <?php } } } ?>
                        </tbody>
                    </table>
                    <input type="hidden" name="sumfoodqty" id="sumfoodqty" value="<?php echo $sum_amt; ?>">
                    <input type="hidden" name="sumfood" id="sumfood" value="<?php echo $sum_total; ?>">
                    <?php } ?>
                </div>
                </form>
                
                <form action="save_booking.php" method="post">
                <div class="row align-items-center mb-4">
                    <h4 class="mb-1">4.รายละเอียดการจอง</h4>
                    <hr class="mt-1">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">วันที่จัดงาน</label>
                            <input type="text" class="form-control" name="edate" id="edate" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">ตั้งแต่เวลา</label>
                            <select name="start_time" class="form-control" required>
                                <option value="">เลือก</option>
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
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">ถึงเวลา</label>
                            <select name="end_time" class="form-control" required>
                                <option value="">เลือก</option>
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
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">จำนวนแขกที่มางาน</label>
                            <input type="text" class="form-control" name="guest" id="guest" required>
                        </div>
                    </div>
                    <div class="col-md-8"></div>
                </div>
                <div class="row align-items-center mb-4">
                    <h4 class="mb-1">5.สรุปค่าใช้จ่าย</h4>
                    <hr class="mt-1">
                    <div class="col-md-6">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                    <th style="text-align: center; font-weight: bold;">รายการ</th>
                                    <th style="text-align: center; font-weight: bold;">หน่วยละ</th>
                                    <th style="text-align: center; font-weight: bold;">จำนวน</th>
                                    <th style="text-align: center; font-weight: bold;">เป็นเงิน</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: center;">1.</td>
                                    <td>ค่าสถานที่</td>
                                    <td style="text-align: center;">
                                        <?php 
                                            if (!empty($_SESSION['lid'])) {
                                                echo number_format($rs_loc['price'], 2); 
                                            }
                                        ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php 
                                            if (!empty($_SESSION['lid'])) { 
                                                echo '1'; 
                                            }
                                        ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <?php 
                                            if (!empty($_SESSION['lid'])) {  
                                                echo number_format($rs_loc['price'], 2);
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">2.</td>
                                    <td>ค่าเซ็ทอาหาร</td>
                                    <td style="text-align: center;">
                                        <?php 
                                            if (!empty($_SESSION['fpid'])) {  
                                                echo number_format($rs_fp['price_per_qty'], 2);
                                            }
                                        ?>
                                    </td>
                                    <td style="text-align: center;"><span id="person" style="text-align: right;"></span></td>
                                    <td style="text-align: right;"><span id="sumfoodp" style="text-align: right;"></span></td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">3.</td>
                                    <td>ค่าอาหารจายเดียว</td>
                                    <td style="text-align: center;">-</td>
                                    <td style="text-align: center;">
                                        <?php 
                                            if (!empty($_SESSION['cart'])) {  
                                                echo $sum_amt;
                                            }
                                        ?>
                                    </td>
                                    <td style="text-align: right;">
                                        <?php 
                                            if (!empty($_SESSION['cart'])) {  
                                                echo number_format($sum_total);
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4" style="text-align: center; font-weight: bold;">รวมเป็นเงิน</td>
                                    <td style="text-align: right;">
                                        <span id="sumoverall"></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6 align-self-start">
                        <input type="hidden" name="loc_id" value="<?php if (!empty($rs_loc)) { echo $rs_loc['locations_id']; } ?>" required>
                        <input type="hidden" name="fpid" value="<?php if (!empty($rs_fp['food_package_id'])) { echo $rs_fp['food_package_id']; } ?>" required>
                        <a onclick="sumCost()" class="btn btn-warning">คำนวณค่าใช้จ่ายทั้งหมด</a>
                        <button class="btn btn-success" type="submit">ยืนยันการจอง</button> 
                        <a href="add_booking.php?act=del" class="btn btn-danger">ยกเลิกรายการทั้งหมด</a>
                    </div>
                </div>
                </form>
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

            $('#edate').datepicker({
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
                    text: ' 1 วันจองได้แค่ 2 งาน',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            <?php } } ?>
        });

        function sumCost () {
            var price_per_one = $('#pqty').val();
            var guest = $('#guest').val();

            if (price_per_one=='' || guest=='') {
                Swal.fire({
                    title: 'แจ้งเตือน!',
                    text: 'กรุณาเลือกเซ็ทอาหารและจำนวนแขก',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });
            } else {
                var sum_overall = 0;
                $('#person').append();
                $('#sumfoodp').append();
                $('#sumoverall').append();

                $('#person').append($('#guest').val());
                var sum_food_package = parseInt($('#guest').val()) * parseInt($('#pqty').val());
                $('#sumfoodp').append(sum_food_package.toLocaleString('en-US'));

                /*if ($('#locp').val()!='') {
                    console.log(555);
                    sum_overall+=parseInt($('#locp').val());
                }*/
                if ($('#locp').length > 0 && $('#locp').val() != '') {
                    sum_overall += parseInt($('#locp').val());
                }
                if (sum_food_package!='') {
                    sum_overall+=parseInt(sum_food_package);
                }
                if ($('#sumfood').length > 0 && $('#sumfood').val() != '') {
                    sum_overall += parseInt($('#sumfood').val());
                }
                if (sum_overall!='') {
                    $('#sumoverall').append(sum_overall.toLocaleString('en-US'));
                } 
                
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
