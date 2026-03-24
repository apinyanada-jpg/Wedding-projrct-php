<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo $system_backend_title; ?></title>
	<!-- Font Awesome -->
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  	<!-- Theme style -->
  	<link rel="stylesheet" href="dist/css/adminlte.css">
  	<!-- Google Font Sarabun -->
  	<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@500&display=swap" rel="stylesheet"> 
    <style type="text/css" media="screen">
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>
<body class="hold-transition login-page">
	<div class="login-box">
		<!-- <div class="login-logo">
    		<img src="images/villa-logo1.png" alt="" width="250">
  		</div> -->
        <div>
            <h5 class="text-center"><?php echo $system_backend_title; ?></h5>
        </div>

  		<!-- /.login-logo -->
  		<div class="card">
    		<div class="card-body login-card-body">
      			<p class="login-box-msg">Sign in to start your session</p>
      			<form action="check_login.php" method="post">
        			<div class="input-group mb-3">
          				<input type="text" class="form-control" name="email" placeholder="อีเมล" autofocus required>
          				<div class="input-group-append">
            				<div class="input-group-text">
              					<span class="fas fa-envelope"></span>
            				</div>
          				</div>
        			</div>
        			<div class="input-group mb-3">
          				<input type="password" class="form-control" name="pass" placeholder="รหัสผ่าน" required>
          				<div class="input-group-append">
            				<div class="input-group-text">
              					<span class="fas fa-lock"></span>
            				</div>
          				</div>
        			</div>
        			<div class="row">
          				<div class="col-12">
            				<button type="submit" class="btn btn-primary btn-block">เข้าสู่ระบบ</button>
                            <a href="../index.php" class="btn btn-warning btn-block">กลับหน้าเว็บ</a>
          				</div>
          				<!-- /.col -->
        			</div>
      			</form>

      			<!-- <p class="mb-1">
                    <br>
        			<a href="forgot_password.php">ลืมรหัสผ่าน</a>
      			</p> -->
    		</div>
    		<!-- /.login-card-body -->
  		</div>
	</div>
</body>
</html>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<!-- Sweetalert 2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<script>
    $(function () {
        <?php 
            if (!empty($_GET['act'])) { 
                if ($_GET['act']=='login_error') {
        ?>
            Swal.fire({
                title: 'อีเมลหรือรหัสผ่านผิด',
                icon: 'warning',
                confirmButtonText: 'ตกลง'
            });
        <?php } } ?>
    });
</script>