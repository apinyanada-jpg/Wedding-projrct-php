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
} else {
    $query = 'SELECT * FROM member WHERE member_id = :mid ';
    $result = $con->prepare($query);
    $result->execute(['mid' => $_SESSION['member_id']]);
    $rs = $result->fetch();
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
                        <h1 class="display-4 mb-3">Member Profile</h1>
                        <p class="lead text-muted mb-4">
                            เราพร้อมดูแลทุกช่วงเวลาสำคัญของคุณ ด้วยทีมงานมืออาชีพ
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="services py-5">
            <div class="container">
                <form action="update_member.php" method="post">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">ชื่อ-นามสกุล</label>
                                            <input type="text" class="form-control" name="name" value="<?php echo $rs['name']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="tel">เบอร์โทรศัพท์</label>
                                            <input type="text" class="form-control" name="tel" value="<?php echo $rs['tel']; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">อีเมล</label>
                                            <input type="text" class="form-control" name="email" value="<?php echo $rs['email']; ?>" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label for="pass">รหัสผ่าน</label>
                                            <input type="password" class="form-control" name="pass">
                                        </div>
                                        <br>
                                        <input type="hidden" name="id_edit" value="<?php echo $rs['member_id']; ?>">
                                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> บันทึกข้อมูล</button>
                                    </div>
                                </div>
                                <br>
                            </div>
                        </div>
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
    <!-- Sweetalert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        $(function(){
            <?php 
                if (!empty($_GET['act'])) { 
                    if ($_GET['act']=='save_success') {
            ?>
                Swal.fire({
                    title: 'บันทึกข้อมูลเรียบร้อย',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                });
            <?php } else if ($_GET['act']=='save_error') { ?>
                Swal.fire({
                    title: 'ไม่สามารถบันทึกข้อมูลได้!',
                    text: 'กรุณาติดต่อผู้ดูแลระบบ',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
            <?php } } ?>
        });
    </script>
    
</body>
</html>
