    <nav class="navbar">
	    <div class="container">
	        <a class="logo" href="#"><?php echo $system_fontend_name; ?></a>

	        <ul class="nav-links">
	            <li><a href="index.php">หน้าแรก</a></li>
	            <li><a href="locations.php">สถานที่</a></li>
	            <li class="dropdown">
	                <a href="#">อาหาร ▾</a>
	                <ul class="dropdown-menu">
	                    <li><a href="food_package.php">เซ็ทอาหาร</a></li>
	                    <li><a href="food.php">อาหารจานเดียว</a></li>
	                </ul>
	            </li>
	            <li><a href="payment-method.php">วิธีการชำระเงิน</a></li>
	            <?php if (!empty($_SESSION['member_id'])) { ?>
	            <li><a href="add_booking.php">จองงานแต่ง</a></li>
	            <?php } ?>
				<!-- เมนู 2 ชั้น -->
	            <li class="dropdown">
	                <a href="#">สมาชิก ▾</a>
	                <ul class="dropdown-menu">
	                	<?php if (!empty($_SESSION['member_id'])) { ?>
	                    <li><a href="my_profile.php">ข้อมูลส่วนตัว</a></li>
	                    <li><a href="my_booking.php">รายการจอง</a></li>
	                    <li><a href="logout.php">ออกจากระบบ</a></li>
	                    <?php } else { ?>
	                    <li><a href="register.php">ลงทะเบียน</a></li>
	                    <li><a href="login.php">เข้าสู่ระบบ</a></li>
	            		<?php } ?>
	                </ul>
	            </li>
	            <li><a href="contact-us.php">ติดต่อเรา</a></li>
	        </ul>
	    </div>
	</nav>