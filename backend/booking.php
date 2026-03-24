<?php 
//เรียกใช้ไฟล์ที่เชื่อต่อกับฐานข้อมูล
include '../include/connect_db.php';
//เรียกใช้ไฟล์ที่เก็บตัวแปรและฟังก์ชัน
include '../include/function.php'; 

// ตรวจสอบว่ามีค่า sess_id ในตัวแปร $_SESSION หรือไม่
// empty() จะคืนค่า true ถ้าตัวแปรไม่มีค่า, เป็นค่าว่าง หรือยังไม่ได้ถูกกำหนด
if (empty($_SESSION['sess_id'])) {
    // ถ้าไม่พบ sess_id (ผู้ใช้ยังไม่ได้เข้าสู่ระบบ)
    // เรียกฟังก์ชัน gotopage เพื่อแสดงข้อความแจ้งเตือน
    // และเปลี่ยนหน้าไปยัง index.php (หน้าเข้าสู่ระบบ)
    gotopage('index.php?act=pls_login');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<title><?php echo $system_backend_title; ?></title>
  	<!-- Font Awesome -->
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- DataTable -->
    <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.3.5/af-2.7.1/b-3.2.5/b-html5-3.2.5/b-print-3.2.5/r-3.0.7/sc-2.4.3/datatables.min.css" rel="stylesheet" integrity="sha384-U9PkfTsyw1MgL1qiI7joR9WojGM2HixP0LcT8an5LgUAEZIRVc2qMMscnzH9kMWz" crossorigin="anonymous">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  	<!-- Theme style -->
  	<link rel="stylesheet" href="dist/css/adminlte.min.css">
  	<!-- Google Font Sarabun -->
  	<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@500&display=swap" rel="stylesheet"> 
    <style type="text/css" media="screen">
        body {
            font-family: 'Sarabun', sans-serif;
        }
    </style>
</head>
<!-- Navba Fixed -->
<!-- <body class="hold-transition sidebar-mini layout-navbar-fixed"> -->
<!-- Side bar Collapse -->
<!-- <body class="hold-transition sidebar-mini sidebar-collapse"> -->
<body class="hold-transition sidebar-mini layout-fixed">
	<div class="wrapper">
		<!-- Preloader -->
		<div class="preloader flex-column justify-content-center align-items-center">
			<img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
		</div>
		<?php 
			include 'template/header.php'; 
			include 'template/side_menu.php';
		?>
		<!-- Content Wrapper. Contains page content -->
  		<div class="content-wrapper">

  			<!-- Content Header (Page header) -->
    		<div class="content-header">
      			<div class="container-fluid">
        			<div class="row mb-2">
          				<div class="col-sm-6">
            				<h1 class="m-0">รายการจอง</h1>
          				</div>
          				<!-- /.col -->
	          			<div class="col-sm-6">
	            			<ol class="breadcrumb float-sm-right">
	              				<li class="breadcrumb-item"><a href="dashboard.php">แดชบอร์ด</a></li>
	              				<li class="breadcrumb-item active">รายการจอง</li>
	            			</ol>
	          			</div>
	          			<!-- /.col -->
        			</div>
        			<!-- /.row -->
      			</div>
      			<!-- /.container-fluid -->
    		</div>
    		<!-- /.content-header -->
			
			<!-- Main content -->
    		<section class="content">
      			<div class="container-fluid">
      				<div class="row">
      					<div class="col-md-12">
      						<div class="card card-primary card-outline">
              					<div class="card-header">
                					<h5 class="card-title m-0"></h5>
                                    <div class="card-tools">
                                        <!-- <a href="#" onclick="addFood()" class="btn btn-success"><i class="fas fa-plus-circle"></i> เพิ่มข้อมูลเซ็ทอาหาร</a> -->
                                    </div>
              					</div>
              					<div class="card-body">
	                				<div class="row">
                                        <div class="col-md-12">
                                            <table id="example1" class="table table-bordered table-hover table-responsive">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center; font-weight: bold;">รหัสการจอง</th>
                                                        <th style="text-align: center; font-weight: bold;">วันที่-เวลา</th>
                                                        <th style="text-align: center; font-weight: bold;">สถานที่</th>
                                                        <th style="text-align: center; font-weight: bold;">ผู้จอง</th>
                                                        <th style="text-align: center; font-weight: bold;">ค่าใช้จ่าย</th>
                                                        <th style="text-align: center; font-weight: bold;">สถานะ</th>
                                                        <th>&nbsp;</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                       $query = 'SELECT 
                                                            a.book_id, a.book_date, a.start_time, a.end_time, a.locations_id, 
                                                            a.status,a.locations_name, a.locations_map, a.sum_total, 
                                                            b.name as locations_name1, 
                                                            CASE WHEN a.status = 1 THEN "รับคำสั่งจองแล้ว" 
                                                            WHEN a.status = 2 THEN "รอตรวจสอบการชำระเงิน" 
                                                            WHEN a.status = 3 THEN "ยกเลิกงงาน" 
                                                            WHEN a.status = 4 THEN "ชำระเงินไม่สำเร็จ" 
                                                            WHEN a.status = 5 THEN "ชำระเงินมัดจำแล้ว" 
                                                            WHEN a.status = 6 THEN "เตรียมสถานที่" 
                                                            WHEN a.status = 7 THEN "จัดเตรียมอาหาร" 
                                                            WHEN a.status = 8 THEN "ชำระเงินครบแล้ว" 
                                                            WHEN a.status = 9 THEN "จัดงานเสร็จสิ้น" 
                                                            ELSE "" END AS status_name, 
                                                            d.name as member_name, d.tel as member_tel 
                                                            FROM booking a 
                                                            LEFT JOIN locations b using(locations_id) 
                                                            LEFT JOIN member d using(member_id)  
                                                        ';
                                                        $result = $con->prepare($query);
                                                        $result->execute();
                                                        if ($result->rowCount()>0) {
                                                            foreach ($result as $key => $value) {
                                                    ?>
                                                    <tr>
                                                        <td style="text-align: center;"><?php echo $value['book_id']; ?></td>
                                                        <td style="text-align: center;"><?php echo showDate($value['book_date']).' '.$value['start_time'].' - '.$value['end_time']; ?></td>
                                                        <td>
                                                            <?php
                                                                if (!empty($value['locations_id'])) {
                                                                    echo $value['locations_name1']; 
                                                                } else {
                                                                    echo '<a href="'.$value['locations_map'].'" target="_new">'.$value['locations_name'].'</a>';
                                                                }
                                                             ?>
                                                        </td>
                                                        <td><?php echo $value['member_name'].'<br>'.$value['member_tel']; ?></td> 
                                                        <td style="text-align: center;"><?php echo number_format($value['sum_total']); ?></td> 
                                                        <td style="text-align: center;"><?php echo $value['status_name']; ?></td> 
                                                        <td>
                                                            <div class="btn-group">
                                                                <a onclick="viewBook('<?php echo $value['book_id']; ?>')" class="btn btn-warning" title="ดูรายละเอียด"><i class="fas fa-search"></i></a>
                                                                <?php if ($value['status']>=5) { ?>
                                                                <?php if ($value['status']!=9) { ?>
                                                                <a onclick="addTrack('<?php echo $value['book_id']; ?>')" class="btn btn-success" title="อัปเดสถานะ"><i class="fas fa-cogs"></i></a>  
                                                                <?php } } ?>
                                                                <!-- <a href="#" onclick="delMember('<?php echo $value['branch_id']; ?>')" class="btn btn-danger" title="ลบ"><i class="fas fa-trash-alt"></i></a> -->
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php } } ?>
                                                </tbody>
                                            </table>
                                        </div>               
                                    </div>
              					</div>
            				</div>
            				<!-- End Card -->
      					</div>
      				</div>
      				<!-- End row -->
      			</div>
			</section>
			<!-- End Section -->
  		</div>
  		<!-- End Main Content -->
  		<?php include 'template/footer.php'; ?>
	</div>
	<!-- End Wrapper -->
</body>
</html>
<!-- Modal -->
<div id="booking-modal"></div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<!-- DataTables -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js" integrity="sha384-VFQrHzqBh5qiJIU0uGU5CIW3+OWpdGGJM9LBnGbuIH2mkICcFZ7lPd/AAtI7SNf7" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js" integrity="sha384-/RlQG9uf0M2vcTw3CX7fbqgbj/h8wKxw7C3zu9/GxcBPRKOEcESxaxufwRXqzq6n" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.3.5/af-2.7.1/b-3.2.5/b-html5-3.2.5/b-print-3.2.5/r-3.0.7/sc-2.4.3/datatables.min.js" integrity="sha384-L7cnuC9Jfl9XL8BZg1o4BcOBaR+AXthNTIhuC6SZ2mRID9eBL/nyhOD/6ozUAsKy" crossorigin="anonymous"></script>
<!-- Select 2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Sweetalert 2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<script>
    $(function () {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "autoFill": true,
            "buttons": ["copy", "excel", "print"],
            "layout": { topStart: 'buttons'}
        }).buttons()
        .container();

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
        <?php } else if ($_GET['act']=='save_duplicate') { ?>
            Swal.fire({
                title: 'แจ้งเตือน!',
                text: 'รหัสสาขาซ้ำ',
                icon: 'warning',
                confirmButtonText: 'ตกลง'
            });
        <?php } else if ($_GET['act']=='del_success') { ?>
            Swal.fire({
                title: 'ลบข้อมูลเรียบร้อย',
                icon: 'success',
                confirmButtonText: 'ตกลง'
            });
        <?php } else if ($_GET['act']=='del_error') { ?>
            Swal.fire({
                title: 'ไม่สามารถลบข้อมูลได้!',
                text: 'กรุณาติดต่อผู้ดูแลระบบ',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
        <?php } } ?>
    });

    function viewBook(book_id) {
        let data = new Object();
        data.bid = book_id;

        $('#booking-modal').load('view_booking_modal.php', data, function(){
            $("#view-booking").modal('show');
            //$('.select2').select2({ width: '100%' });
        });
    }

    function addTrack(book_id) {
        let data = new Object();
        data.bid = book_id;

        $('#booking-modal').load('add_booking_track_modal.php', data, function(){
            $("#add-booking-track").modal('show');
            $('.select2').select2({ width: '100%' });
        });
    }

    function updateBook(book_id) {
        Swal.fire({
            title: "ยืนยันการจัดการ?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ยืนยัน',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type : "post",
                    url  : "confirm_wedding.php",
                    data : {bid:book_id},
                    success: function(response){
                        //console.log(response);
                        if (response=='true') {
                            top.window.location='booking.php?act=save_success';
                        } else {
                            top.window.location='booking.php?act=save_error';
                        }
                    }
                });
            }
        });
    }
</script>