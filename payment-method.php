<?php
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 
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
                        <h1 class="display-4 mb-3">วิธีการชำระเงิน</h1>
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
                            <img src="images/service1.jpg" class="card-img-top" alt="">
                            <div class="card-body text-center">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="card-title">Wedding Planning</h5>
                                        <p class="card-text text-muted">
                                            หากลูกค้าหรือสมาชิกทำการจองงาน และระบบยังไม่ตรวจสอบการชำระเงินกรุณาติดต่อเจ้าหน้าที่
                                        </p>
                                        <a href="#" class="btn btn-outline-dark btn-sm">ดูรายละเอียด</a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p>
                                            ธนาคาร: กสิกรไทย <br>
                                            เลขบัญชี: XXX-X-XXXXX-X <br>
                                            ชื่อบัญชี: Chillax Catering
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p>Scan QR เพื่อชำระเงิน</p>
                                        <img src="images/unnamed.png" alt="" width="150px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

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
    <script type="text/javascript">
        $(function(){
        });
    </script>
    
</body>
</html>
