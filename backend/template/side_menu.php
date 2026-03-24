<!-- Sidebar Menu -->
<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">WEDDING</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <?php if (!empty($_SESSION['user_photo'])) { ?>
                <img src="../images/user/<?php echo $_SESSION['user_photo']; ?>" class="img-circle elevation-2" alt="User Image">
                <?php } else { ?>
                <img src="../images/user/avatar.png" class="img-circle elevation-2" alt="User Image">
                <?php } ?>
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    Administrator
                    <?php //echo $_SESSION['user_name'].'<br>'.$_SESSION['role_name']; ?>
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
                <li class="nav-header">เมนูหลัก</li>
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p> แดชบอร์ด</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="member.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>ข้อมูลสมาชิก </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="locations.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-location-dot"></i>
                        <p>ข้อมูลสถานที่ </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="food_package.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-utensils"></i>
                        <p>ข้อมูลเซ็ทอาหาร </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="food.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-bowl-rice"></i> 
                        <p>ข้อมูลอาหาร </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="booking.php" class="nav-link">
                        <i class="nav-icon fa-regular fa-calendar-days"></i>
                        <p>รายการจอง </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="paid.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-cash-register"></i>
                        <p>รายการแจ้งชำระเงิน </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reviews.php" class="nav-link">
                        <i class="nav-icon fa-solid fa-star-half-stroke"></i>
                        <p>คะแนนและรีวิว </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="nav-icon fas fa-door-open text-danger"></i>
                        <p>ออกจากระบบ </p>
                    </a>
                </li>
            </ul>
        </nav>
    <!-- /.sidebar-menu -->
    </div>
<!-- /.sidebar -->
</aside>