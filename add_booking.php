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
//ถ้าเลือกเศ็ทอาหาร
if (!empty($_GET['fpid'])) {
    $_SESSION['fpid'] = $_GET['fpid'];
    $currentStep = 1;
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
            $currentStep = 2;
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
         $currentStep = 3;
    //ลบข้อมุลรายการอาหารและเครื่องดื่ม
    } else if ($_GET['act']=='remove') {
        unset($_SESSION['cart'][$_GET['fid']]);
        $currentStep = 2;
    //ลบตะกร้าสินค้า
    } else if ($_GET['act']=='del') {
        unset($_SESSION['lid']);
        unset($_SESSION['fpid']);
        unset($_SESSION['cart']);
        unset($_SESSION['lname']);
        unset($_SESSION['lmap']);
    //ลบรหัสสถานที่
    } else if ($_GET['act']=='des_loc') {
         unset($_SESSION['lid']);
    //รายละเอียดการจอง
    } else if ($_GET['act']=='bdetail') {
        $_SESSION['stdate'] = $_POST['stdate'];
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
        .step {
          display: none;
        }
        .step.active {
          display: block;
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
                <div class="row">
                    <div class="col-md-12">
                        <h5>เริ่มต้นจองงานแต่ง</h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <!-- Step 1 -->
                        <div class="step active">
                            <div class="card">
                                <div class="card-header">
                                    <h5>ขั้นตอนที่ 1: กำหนดสถานที่</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="locations.php">เลือกสถานที่ของเรา</a>หรือใช้สถานที่ของคุณ
                                        </div>
                                    </div>
                                    <?php 
                                        if (!empty($_SESSION['lid'])) { 
                                            $query_loc = 'SELECT * FROM locations WHERE locations_id = :lid';
                                            $result_loc = $con->prepare($query_loc);
                                            $result_loc->execute(['lid' => $_SESSION['lid']]);
                                            if ($result_loc->rowCount()>0) {
                                                $rs_loc = $result_loc->fetch();
                                    ?>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <img src="<?php echo $rs_loc['photo']; ?>" class="img-thumbnail">
                                        </div>
                                        <div class="col-md-6">
                                            <h5><?php echo $rs_loc['name']; ?></h5>
                                            <ul>
                                                <li>ขนาดพื้นที่ <?php echo $rs_loc['area']; ?> ตรม.</li>
                                                <li>รองรับแขกสูงสุด <?php echo number_format($rs_loc['max_guest']); ?> ท่าน</li>
                                                <li>จองได้สูงสุด <?php echo number_format($rs_loc['max_hour']); ?> ชั่วโมง</li>
                                            </ul>
                                            <h5>ค่าบริการเพียง ฿ <?php echo number_format($rs_loc['price_per_hour'], 2); ?> บาท / ชั่วโมง</h5>
                                        </div>
                                        <div class="col-md-2">
                                            <a href="add_booking.php?act=des_loc" class="btn btn-danger" style="float: right;">ยกเลิกสถานที่</a>
                                            <input type="hidden" name="locp" id="locp" value="<?php echo $rs_loc['price_per_hour']; ?>">
                                            <input type="hidden" name="mhour" id="mhour" value="<?php echo $rs_loc['max_hour']; ?>">
                                            <input type="hidden" name="mguest" id="mguest" value="<?php echo $rs_loc['max_guest']; ?>">
                                        </div>
                                    </div>
                                    <?php } } else { ?>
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
                                <div class="card-footer">
                                    <button type="button" class="btn btn-primary nextBtn" style="float: right;">ถัดไป</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ######################################################################################### -->

                <div class="row">
                    <div class="col-md-12">
                        <!-- Step 2 -->
                        <div class="step">
                            <div class="card">
                                <div class="card-header">
                                    <h5>ขั้นตอนที่ 2: เลือกเซ็ทอาหาร</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($_SESSION['fpid'])) {  ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="food_package.php">เลือกเซ็ทอาหาร</a>
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <?php 
                                        if (!empty($_SESSION['fpid'])) { 
                                            $query_fp = 'SELECT * FROM food_package WHERE food_package_id = :fpid ';
                                            $result_fp = $con->prepare($query_fp);
                                            $result_fp->execute(['fpid' => $_SESSION['fpid']]);
                                            $rs_fp = $result_fp->fetch();
                                    ?>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <img src="<?php echo $rs_fp['photo']; ?>" class="img-thumbnail">
                                        </div>
                                        <div class="col-md-6">
                                            <h5><?php echo $rs_fp['name']; ?></h5>
                                            <p>
                                                <?php echo $rs_fp['detail']; ?>
                                            </p>
                                        </div>
                                        <div class="col-md-2">
                                            <a href="food_package.php" class="btn btn-danger" style="float: right;">เปลี่ยนเซ็ท</a>
                                            <input type="hidden" name="pqty" id="pqty" value="<?php echo $rs_fp['price_per_qty']; ?>">
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-secondary prevBtn">ก่อนหน้า</button>
                                    <button type="button" class="btn btn-primary nextBtn" style="float: right;">ถัดไป</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ######################################################################################### -->

                <div class="row">
                    <div class="col-md-12">
                        <!-- Step 3-->
                        <div class="step">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>ขั้นตอนที่ 3: เลือกอาหารจานเดียว (กรณีที่ไม่เลือกสามารถกดถัดไปได้เลย)</h5>
                                        </div>
                                    </div>
                                </div>
                                <form action="?act=update" method="post" id="foodForm">
                                <div class="card-body">
                                    <?php if (!empty($_SESSION['cart'])) { ?>
                                    <div class="row">
                                        <div class="col-md-12">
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
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="food.php" class="btn btn-warning">เลือกอาหาร</a>
                                        </div>
                                    </div>
                                </div>
                                </form>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-secondary prevBtn">ก่อนหน้า</button>
                                    <button type="button" class="btn btn-primary nextBtn" style="float: right;">ถัดไป</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ######################################################################################### -->
                
                <form action="save_booking.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Step 4 -->
                        <div class="step">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>ขั้นตอนที่ 4: รายละเอียดการจอง</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">วันที่จัดงาน</label>
                                                <input type="text" class="form-control" name="edate" id="edate" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">ตั้งแต่เวลา</label>
                                                <select name="start_time" id="start_time" class="form-control" onchange="calTime(this.value)" required>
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">ถึงเวลา</label>
                                                <select name="end_time" id="end_time" class="form-control" required>
                                                    <option value="">เลือก</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">จำนวนแขกที่มางาน</label>
                                                <input type="text" class="form-control" name="guest" id="guest" onchange="chkGuest(this.value)" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">ธีมงานแต่ง</label>
                                                <textarea name="theme" rows="5" class="form-control" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">โทนสี</label>
                                                <input type="text" class="form-control" name="tone" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">รายละเอียดเพิ่มเติมอื่นๆ</label>
                                                <textarea name="note" rows="5" class="form-control"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <input type="hidden" id="total_hour" name="total_hour">
                                    <button type="button" class="btn btn-secondary prevBtn">ก่อนหน้า</button>
                                    <button type="button" class="btn btn-primary nextBtn" style="float: right;">ถัดไป</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ######################################################################################### -->

                <div class="row">
                    <div class="col-md-12">
                        <!-- Step 5 -->
                        <div class="step">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>ขั้นตอนที่ 5: สรุปค่าใช้จ่าย</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>ค่าสถานที่</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                        <th style="text-align: center; font-weight: bold;">รายการ</th>
                                                        <th style="text-align: center; font-weight: bold;">ค่าบริการชั่วโมงละ</th>
                                                        <th style="text-align: center; font-weight: bold;">เวลาจัดงาน (ช.ม.)</th>
                                                        <th style="text-align: center; font-weight: bold;">คิดเป็น (บาท)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($_SESSION['lid'])) { ?>
                                                    <tr>
                                                        <td style="text-align: center;">1</td>
                                                        <td><?php echo $rs_loc['name']; ?></td>
                                                        <td style="text-align: center;"><?php echo number_format($rs_loc['price_per_hour']); ?></td>
                                                        <td style="text-align: center;"><span id="sumhour"></span></td>
                                                        <td style="text-align: center;"><span id="sumlocprice"></span></td>
                                                    </tr>
                                                    <?php } else { ?>
                                                    <tr>
                                                        <td style="text-align: center;">1</td>
                                                        <td><?php echo $_SESSION['lname']; ?></td>
                                                        <td style="text-align: center;">-</td>
                                                        <td style="text-align: center;">-</td>
                                                        <td style="text-align: center;">-</td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>ค่าเซ็ทอาหาร</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                        <th style="text-align: center; font-weight: bold;">รายการ</th>
                                                        <th style="text-align: center; font-weight: bold;">ราคา/คน</th>
                                                        <th style="text-align: center; font-weight: bold;">จำนวนคน</th>
                                                        <th style="text-align: center; font-weight: bold;">คิดเป็น (บาท)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;">1</td>
                                                        <td><?php echo $rs_fp['name']; ?></td>
                                                        <td style="text-align: center;"><?php echo number_format($rs_fp['price_per_qty']); ?></td>
                                                        <td style="text-align: center;"><span id="sumguest"></span></td>
                                                        <td style="text-align: center;"><span id="sumfpprice"></span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>รายการอาหารจากเดียว</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <?php $sum_total = 0; if (!empty($_SESSION['cart'])) { ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                                <th style="text-align: center; font-weight: bold;">&nbsp;</th>
                                                                <th style="text-align: center; font-weight: bold;">รายการ</th>
                                                                <th style="text-align: center; font-weight: bold;">ราคา/หน่วย</th>
                                                                <th style="text-align: center; font-weight: bold;">จำนวน</th>
                                                                <th style="text-align: center; font-weight: bold;">เป็นเงิน (บาท)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                           <?php 
                                                                //ประกาศค่าตัวแปรที่ใช้ในการคำนวณ
                                                                $sum_price = $sum_amt = 0;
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
                                                                <td style="text-align: center; width: 10%;"><?php echo $amt; ?></td>
                                                                <td style="text-align: right;"><?php echo number_format($sum_price); ?></td>
                                                            </tr>
                                                            <?php } } ?>
                                                            <tr>
                                                                <td colspan="5" style="text-align: center; font-weight: bold;">รวมเป็นเงิน</td>
                                                                <td style="text-align: right;"><?php echo number_format($sum_total); ?></td>
                                                            </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <?php } else { ?>
                                            <h5>ไม่ได้เลือก</h5>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>รวมค่าใช้จ่าย</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center; font-weight: bold;">ลำดับ</th>
                                                        <th style="text-align: center; font-weight: bold;">รายการ</th> 
                                                        <th style="text-align: center; font-weight: bold;">ราคา</th>
                                                        <th style="text-align: center; font-weight: bold;">บาท</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;">1</td>
                                                        <td style="text-align: center;">ค่าสถานที่</td>
                                                        <td style="text-align: center;"><span id="locsum"></span></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;">2</td>
                                                        <td style="text-align: center;">ค่าเซ็ทอาหาร</td>
                                                        <td style="text-align: center;"><span id="fpsum"></span></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;">3</td>
                                                        <td style="text-align: center;">ค่าอาหารจานเดียว</td>
                                                        <td style="text-align: center;"><?php echo number_format($sum_total); ?></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="text-align: center;">รวมทั้งหมด</td>
                                                        <td style="text-align: center;"><span id="sumall"></span></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="text-align: center;">ชำระค่ามัดจำ 30% ก่อนเริ่มงาน</td>
                                                        <td style="text-align: center;"><span id="sumdeposit"></span></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="text-align: center;">ชำระยอดคงเหลือ หลังจากเราเตรียมสถานที่เสร็จแล้ว</td>
                                                        <td style="text-align: center;"><span id="sumresult"></span></td>
                                                        <td style="text-align: center;">บาท</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <input type="hidden" name="sumoverall" id="sumoverall">
                                    <button type="button" class="btn btn-secondary prevBtn">ก่อนหน้า</button>
                                    <button type="submit" class="btn btn-success" style="float: right;">ยืนยันการจอง</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
                <!-- ######################################################################################### -->
                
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
                thaiyear: true,              //Set เป็นปี พ.ศ.
                startDate: new Date() 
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

        function checkTime() {
            var start = $('#start_time').val();
            var end   = $('#end_time').val();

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

                // =========================
                // ✅ คำนวณจำนวนชั่วโมง
                // =========================
                let startHour = parseInt(start.split(':')[0]);
                let endHour   = parseInt(end.split(':')[0]);

                let totalHour = endHour - startHour;

                // ใส่ค่าไปใน input
                $('#total_hour').val(totalHour);
                $('#sumhour').append(totalHour);
                let sumloc = parseInt(totalHour) * parseInt($('#locp').val());
                $('#sumlocprice').append(sumloc.toLocaleString('en-US'));
                $('#locsum').append(sumloc.toLocaleString('en-US'));
            }
        }

        function calTime(sttime) {
            const endSelect = document.getElementById("end_time");
            const maxHour = document.getElementById("mhour").value;

            // reset option
            endSelect.innerHTML = '<option value="">เลือก</option>';

            // ❌ ไม่มี max_hour
            if (!maxHour || maxHour == 0) {
                for (let hour = 8; hour <= 24; hour++) {
                    let value, display;

                    if (hour === 24) {
                        value = "23:59:59";
                        display = "24.00";
                    } else {
                        let hh = String(hour).padStart(2, '0');
                        value = hh + ":00:00";
                        display = hh + ".00";
                    }

                    let opt = document.createElement("option");
                    opt.value = value;
                    opt.text = display;

                    endSelect.appendChild(opt);
                }
                return;
            }

            // ❌ ไม่มี start_time
            if (!sttime) return;

            // แปลงเวลาเริ่มต้น
            let [hour, min, sec] = sttime.split(":").map(Number);

            let startHour = hour;
            let max = parseInt(maxHour);

            // วนสร้าง end_time
            for (let i = 1; i <= max; i++) {
                let newHour = startHour + i;

                // กันไม่ให้เกิน 24
                if (newHour > 24) break;

                let value, display;

                if (newHour === 24) {
                    value = "23:59:59";
                    display = "24.00";
                } else {
                    let hh = String(newHour).padStart(2, '0');
                    value = hh + ":00:00";
                    display = hh + ".00";
                }

                // append option
                let opt = document.createElement("option");
                opt.value = value;
                opt.text = display;

                endSelect.appendChild(opt);
            }
        }

        function chkGuest(guest) {
            const mguestEl = document.getElementById("mguest");
            const maxGuest = mguestEl ? mguestEl.value : null;

            // ❗ ไม่มี mguest
            if (!maxGuest || maxGuest == 0) {
                return;
            }

            // แปลงเป็นตัวเลข
            const guestNum = parseInt(guest);
            const maxGuestNum = parseInt(maxGuest);

            // ❗ กันค่า NaN
            if (isNaN(guestNum)) return;

            // ❌ เกินจำนวน
            if (guestNum > maxGuestNum) {
                Swal.fire({
                    title: 'จำนวนแขกเกินกำหนด',
                    text: 'ห้ามเลือกแขกเกิน ' + maxGuestNum + ' คน',
                    icon: 'warning',
                    confirmButtonText: 'ตกลง'
                });

                // reset ค่า (เลือกได้ 2 แบบ)
                //document.getElementById("guest").value = maxGuestNum;
                // หรือถ้าอยากล้างค่า:
                document.getElementById("guest").value = '';

                return false;
            }

            return true;
        }

        const steps = document.querySelectorAll(".step");
        const nextBtns = document.querySelectorAll(".nextBtn");
        const prevBtns = document.querySelectorAll(".prevBtn");

        <?php if (!empty($currentStep)) { ?>
            let currentStep = <?php echo $currentStep; ?>;
            showStep(currentStep);
        <?php } else { ?>
            let currentStep = 0;
        <?php } ?>

        function showStep(index) {
            steps.forEach((step, i) => {
                step.classList.remove("active");
                if (i === index) {
                    step.classList.add("active");
                }
            });
        }

        nextBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep < steps.length - 1) {
                    //console.log(currentStep);
                    var checkForm = true;

                    //เลือกสถานที่
                    if (currentStep==0) { 
                        const locp = $('#locp').val()?.trim();
                        const lname = $('#lname').val()?.trim();
                        const lmap = $('#lmap').val()?.trim();

                        if (!locp && !lname && !lmap) {
                            checkForm = false;

                            Swal.fire({
                                title: 'กรุณาเลือกสถานที่',
                                icon: 'warning',
                                confirmButtonText: 'ตกลง'
                            });
                        }

                        if (!lname && !lmap) {
                            $.ajax({
                                url: 'save_session.php',
                                type: 'POST',
                                data: {
                                    lname: lname,
                                    lmap: lmap
                                },
                                success: function(res) {}
                            });
                        }
                    }

                    //อาหารจานเดียว
                    if (currentStep==2) { 
                        $('#foodForm').submit();
                    }

                    //รายละเอียดการจัดงาน
                    if (currentStep==3) { 
                        //ข้อมูลเซ็ทอาหาร
                        $('#sumguest').append($('#guest').val());
                        let foodpackage_price = parseInt($('#guest').val()) * parseInt($('#pqty').val());
                        $('#sumfpprice').append(foodpackage_price.toLocaleString('en-US'));
                        $('#fpsum').append(foodpackage_price.toLocaleString('en-US'));

                        //รวมทั้งหมด
                        let sumloc = 0;
                        let sumfood = 0;
                        let sumdep = 0;
                        let sumresult = 0;
                        if ($('#locp').val()) {
                            sumloc = parseInt($('#total_hour').val()) * parseInt($('#locp').val());
                        }
                        if ($('#sumfood').val()) {
                            sumfood = $('#sumfood').val();
                        }
                        
                        let sumall = parseInt(sumloc) + parseInt(foodpackage_price) + parseInt(sumfood);
                        $('#sumall').append(sumall.toLocaleString('en-US'));

                        //ค่ามัดจำ 30%
                        sumdep = (30 / 100) * parseInt(sumall);
                        $('#sumdeposit').append(sumdep.toLocaleString('en-US'));

                        //จ่ายส่วนที่เหลือ
                        sumresult = parseInt(sumall) - parseInt(sumdep);
                        $('#sumresult').append(sumresult.toLocaleString('en-US'));

                        $('#sumoverall').val(sumall);
                    }

                    if (checkForm==true) {
                        currentStep++;
                        showStep(currentStep);
                    }
                }
            });
        });

        prevBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });

        /*document.getElementById("multiStepForm").addEventListener("submit", function(e) {
            e.preventDefault();
            alert("ส่งข้อมูลเรียบร้อย!");
        });*/
    </script>
    
</body>
</html>