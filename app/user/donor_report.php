<?php $current_page = "Donor Report"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM users"; // Adjust the status as needed

$result = $conn->query($sql);
?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<!-- Navbar -->


<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-1"></div>
                <div class="col-sm-5">
                    <h1 class="m-0 text-light"><a href="donation_report.php"><i class="text-light fa-solid fa-circle-arrow-left mr-2"></i></a><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-5">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php" class="text-light">Home</a></li>
                        <li class="breadcrumb-item active text-light"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-md-1"></div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">

        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-1"></div>
                <div class="col-md-3">
                    <a href="city_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-primary">
                            <span class="info-box-icon bg-primary"><i class="fa fa-city"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h4">City Wise Report</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="birthday_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-danger">
                            <span class="info-box-icon bg-danger"><i class="fa-solid fa-calendar"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h4">Birthday Wise Report</span>
                            </div>

                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="donor_detail_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-secondary">
                            <span class="info-box-icon bg-secondary"><i class="fa fa-user nav-icon"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h4">Donor's Detail Report
                                </span>
                            </div>
                        </div>
                    </a>
                </div>


                <div class="col-md-1"></div>
            </div><!-- /.col -->

        </div><!-- /.row -->
</div><!-- /.container-fluid -->

</section>

<!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>