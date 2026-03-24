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
  	<!-- fullCalendar -->
    <link rel="stylesheet" href="plugins/fullcalendar/main.css">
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
            				<h1 class="m-0">แดชบอร์ด</h1>
          				</div>
          				<!-- /.col -->
	          			<div class="col-sm-6">
	            			<ol class="breadcrumb float-sm-right">
	              				<li class="breadcrumb-item active">แดชบอร์ด</li>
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
                    <!-- <form action="" method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <select name="month" class="form-control select2" required>
                                                    <option value="">เลือกเดือน</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <select name="ltype" class="form-control select2" required>
                                                    <option value="">เลือกประเภทการลา</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-warning"><i class="fas fa-search"></i> แสดงข้อมูล</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </form> -->

                    <div class="row">
                        <div class="col-lg-3 col-6">
                        <!-- small box -->
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <?php 
                                        $query = 'SELECT COUNT(book_id) AS sumbook FROM booking WHERE status >= 5 ';
                                        $result = $con->prepare($query);
                                        $result->execute();
                                        $rs = $result->fetch();
                                    ?>
                                    <h3><?php echo $rs['sumbook']; ?></h3>
                                    <p>จำนวนงาน</p>
                                </div>
                                <div class="icon"><i class="fa-solid fa-users"></i></div>
                            </div>
                        </div>
                        <!-- ./col -->

                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <?php 
                                        $query = 'SELECT COALESCE(SUM(sum_total), 0) AS sum_income
                                            FROM booking 
                                            WHERE status >= 5 ';
                                        $result = $con->prepare($query);
                                        $result->execute();
                                        $rs = $result->fetch();
                                    ?>
                                    <h3><?php echo number_format($rs['sum_income']); ?></h3>
                                    <p>รายได้รวม</p>
                                </div>
                                <div class="icon"><i class="fa-regular fa-calendar-days"></i></div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <?php 
                                        $query = 'SELECT COUNT(book_id) AS sumbook FROM booking WHERE status = 1 ';
                                        $result = $con->prepare($query);
                                        $result->execute();
                                        $rs = $result->fetch();
                                    ?>
                                    <h3><?php echo $rs['sumbook']; ?></h3>
                                    <p>งานที่ยังไม่จ่าย</p>
                                </div>
                                <div class="icon"><i class="fa-solid fa-cash-register"></i></div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <!-- <div class="small-box bg-success">
                                <div class="inner">
                                    <?php 
                                        /*$query = 'SELECT COUNT(category_id) AS ccategory 
                                            FROM category 
                                        ';
                                        $result = $con->prepare($query);
                                        $result->execute();
                                        $rs = $result->fetch();*/
                                    ?>
                                    <h3><?php //echo $rs['ccategory']; ?></h3>
                                    <p>หมวดหมู่</p>
                                </div>
                                <div class="icon"><i class="fas fa-sitemap"></i></div>
                            </div> -->

                        </div>
                    </div>
                    <!-- End row -->

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="calendar"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="bar_chart"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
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
<div id="dashboard-modal"></div>

<!-- Jquery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<!-- fullCalendar 2.2.5 -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/fullcalendar/main.js"></script>
<!-- Google chart -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<!-- DataTable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js" integrity="sha384-VFQrHzqBh5qiJIU0uGU5CIW3+OWpdGGJM9LBnGbuIH2mkICcFZ7lPd/AAtI7SNf7" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js" integrity="sha384-/RlQG9uf0M2vcTw3CX7fbqgbj/h8wKxw7C3zu9/GxcBPRKOEcESxaxufwRXqzq6n" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.3.5/af-2.7.1/b-3.2.5/b-html5-3.2.5/b-print-3.2.5/r-3.0.7/sc-2.4.3/datatables.min.js" integrity="sha384-L7cnuC9Jfl9XL8BZg1o4BcOBaR+AXthNTIhuC6SZ2mRID9eBL/nyhOD/6ozUAsKy" crossorigin="anonymous"></script>
<!-- Sweetalert 2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Select 2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<script>
    $(function(){
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "autoFill": true
        });
        
        $('.select2').select2({
            width: '100%'
        });

        <?php 
            if (htmlspecialchars($_GET['act'] ?? '')) { 
                if ($_GET['act']=='save_success') {
        ?>
            Swal.fire({
                title: 'Save Success',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php } else if ($_GET['act']=='save_error') { ?>
            Swal.fire({
                title: 'Save Error!',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        <?php } else if ($_GET['act']=='save_duplicate') { ?>
            Swal.fire({
                title: 'Warning!',
                text: 'Duplicate Course',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        <?php } else if ($_GET['act']=='del_success') { ?>
            Swal.fire({
                title: 'Delete Success',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        <?php } else if ($_GET['act']=='del_error') { ?>
            Swal.fire({
                title: 'Delete Error!',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        <?php } } ?>

        /* initialize the calendar
         -----------------------------------------------------------------*/
        //Date for the calendar events (dummy data)
        var date = new Date()
        var d    = date.getDate(),
            m    = date.getMonth(),
            y    = date.getFullYear()

        var Calendar = FullCalendar.Calendar;
        var calendarEl = document.getElementById('calendar');

        var calendar = new Calendar(calendarEl, {
            headerToolbar: {
                left  : 'prev,next today',
                center: 'title',
                right : 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            initialView: 'dayGridMonth',
            locale: 'th',
            themeSystem: 'bootstrap',
            eventClick: function(eventObj) {
                //functionname(eventObj.event.id);
            },
            //Random default events
            events: 'fetch_calendar.php',
            eventClick: function (info) {
                info.jsEvent.preventDefault();

                // ⭐ ส่งค่า leave_id ไปให้ function
                viewBooking(info.event.extendedProps.book_id);
            }
        });

        calendar.render();

        /* google chart
         -----------------------------------------------------------------*/
        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(loadData);
    });

    function viewBooking (book_id) {
        let data = new Object();
        data.bid = book_id;

        $('#dashboard-modal').load('view_booking_modal.php', data, function(){
            $("#view-booking").modal('show');
            //$('.select2').select2({ width: '100%' });
        });
    }

    function loadData() {
        fetch('report_monthly.php')
            .then(response => response.json())
            .then(result => {
                var chartData = [['เดือน', 'ยอดขาย']];
                result.forEach(row => {
                    chartData.push([row.month, row.total]);
                });

            drawChart(chartData);
        });
    }

    function drawChart(chartData) {
        var data = google.visualization.arrayToDataTable(chartData);
        var options = {
            chart: {
                title: 'กราฟสรุปยอดขายย้อนหลัง 12 เดือน',
            },
            bars: 'vertical',
            height: 400
        };
        var chart = new google.charts.Bar(document.getElementById('bar_chart'));
        chart.draw(data, google.charts.Bar.convertOptions(options));
    }
</script>