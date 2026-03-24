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
    
    <header class="hero">
        <div class="container hero-grid">
            <div class="hero-images">
                <img src="images/left-couple.jpg.jpg" alt="Wedding couple 1"> 
                <img src="images/center-couple.jpg.jpg" alt="Wedding couple 2">
            </div>
            <div class="hero-text">
                <h1>Wedding Bliss Planner</h1>
                <p>Creating unforgettable moments, one wedding and one meal at a time</p>
            </div>
        </div>
    </header>

    <main>
        <section id="about" class="about">
            <div class="container about-grid">
                <div class="about-image">
                    <img id="parallax-img" src="images/pexels-yusuf-rendecioglu-art-333084496-19950472.avif" alt="Happy couple">
                </div>
                <div class="about-text">
                    <h2>About Us</h2>
                    <p>Wedding Bliss Plannerถูกสร้างขึ้นเพื่อช่วยคู่บ่าวสาวจัดการการเตรียมงานแต่งงานที่เต็มไปด้วยความยุ่งยากและซับซ้อน เราเข้าใจถึงความท้าทายในการวางแผนงานแต่งงานหลายๆ ด้าน ทั้งธีมงาน, สถานที่, เมนู, และการติดต่อผู้ให้บริการต่างๆ โดยเว็บไซต์ของเราถูกออกแบบมาเพื่อให้คุณสามารถจัดการทุกอย่างได้ในที่เดียว สะดวกและไม่ยุ่งยาก เพื่อให้การเตรียมงานแต่งงานกลายเป็นประสบการณ์ที่สนุกสนานและไร้ความเครียด</p>
                    
                    <a href="about.html" class="btn-outline">Learn More</a>
                    
                </div>
            </div>
        </section>

        <section id="services" class="services">
            <div class="container services-grid">
                <div class="service-item">
                    <img src="images/pexels-danny-audiovisual-1769682231-28425149.avif" alt="Food">
                    <h3>01</h3>
                    <p>เลือกเมนูอาหารที่เหมาะสมกับแขกและงบประมาณของคุณ คลิกเพื่อดูตัวเลือกและรายละเอียด</p>
                    <a href="food_package.php" class="btn-outline">View More</a>
                </div>
                
                <div class="service-item"> 
                    <img src="images/pexels-nasim-didar-1990505-9585067 (1).avif" alt="pic and video">
                    <h3>02</h3>
                    <p>ขอบคุณตัวอย่างผลงานที่ผ่านมา ทั้งภาพและวีดีโอ... คลิกเพื่อรับไอเดียและแรงบันดาลใจ</p>
                    <a href="#" class="btn-outline">View More</a>
                </div>
                <div class="service-item">
                    <img src="images/pexels-rain-1529420259-27366698.avif" alt="Mosque">
                    <h3>03</h3>
                    <p>ค้นหาสถานที่จัดงาน, การ์ด, และการสนับสนุนแบบครบวงจรสำหรับงานแต่งงาน... </p>
                    <a href="locations.php" class="btn-outline">View More</a>
                </div>
            </div>
            
        </section>

        <section id="team" class="team">
            <div class="team-header">
                <div class="container">
                    <h2>Why Choose Us</h2>
                </div>
            </div>
            <div class="team-content">
                <div class="container">
                    <div class="team-grid">
                        <?php
                            $query_review = 'SELECT 
                                a.score, a.detail, b.name, a.photo 
                                FROM reviews a 
                                LEFt JOIN member b using(member_id) ';
                            $result_review = $con->prepare($query_review); 
                            $result_review->execute();
                            if ($result_review->rowCount()>0) {
                                foreach ($result_review as $key2 => $value2) {
                        ?>
                        <div class="team-member">
                            <img src="<?php echo $value2['photo']; ?>" alt="Fatimah">
                            <h4><?php echo $value2['name']; ?></h4>
                            <p>Score: <?php echo $value2['score']; ?></p>
                            <p><?php echo $value2['detail']; ?></p>
                        </div>
                        <?php } } ?>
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
