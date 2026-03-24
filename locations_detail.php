<?php
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include 'include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include 'include/function.php'; 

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
                        <h1 class="display-4 mb-3"><?php echo $rs['name']; ?></h1>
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
                        </div>
                    </div>

                    <!-- รายละเอียด -->
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-md-12">
                                <h2 class="fw-bold mb-3"><?php echo $rs['name']; ?></h2>
                                <h3 class="text-danger fw-bold mb-4">ค่าบริการเพียง ฿ <?php echo number_format($rs['price_per_hour'], 2); ?> บาท / ชั่วโมง</h3>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>สถานที่จัดงานหรูหรา</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>ขนาดพื้นที่ <?php echo $rs['area']; ?> ตรม.</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>รองรับแขกสูงสุด <?php echo number_format($rs['max_guest']); ?> ท่าน</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>จองได้สูงสุด <?php echo number_format($rs['max_hour']); ?> ชั่วโมง</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>ช่างภาพ + วิดีโอ</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>ตกแต่งเวทีและดอกไม้</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>พิธีกร + ทีมรันคิว</li>
                                </ul>
                            </div>
                        </div>
                        

                        <div class="d-grid gap-3">
                            <?php if (!empty($_SESSION['member_id'])) { ?>
                            <a href="add_booking.php?lid=<?php echo $rs['locations_id']; ?>" class="btn btn-danger btn-lg rounded-pill">
                                <i class="fas fa-calendar-check me-2"></i>จองเลย
                            </a>
                            <?php } else { ?>
                            <a href="login.php" class="btn btn-danger btn-lg rounded-pill">
                                <i class="fas fa-calendar-check me-2"></i>เข้าสู่ระบบ
                            </a>
                            <?php } ?>
                            <a href="contact-us.php" class="btn btn-outline-dark rounded-pill">
                                สอบถามเพิ่มเติม
                            </a>
                        </div>
                    </div>

                </div>
                <br>
                <div class="row">
                    <div class="col-md-7">
                        <?php echo $rs['googlemap']; ?>
                    </div>
                    <div class="col-md-5">
                        <?php echo $rs['detail']; ?>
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
