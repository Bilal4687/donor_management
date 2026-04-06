<?php $current_page = "Donation Report"; // Set the current page title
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
                    <h1 class="m-0 text-light"><a href="donor_report.php"><i class="text-light fa-solid fa-circle-arrow-left mr-2"></i></a><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-5">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php" style="color : white">Home</a></li>
                        <li class="breadcrumb-item text-light active"><?= $current_page ?></li>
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
                    <a href="period_and_amount_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-info">
                            <span class="info-box-icon bg-info"><i class="far fa-calendar"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h5">Period Wise Report</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="donor_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-success">
                            <span class="info-box-icon bg-success"><i class="fa-solid fa-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h5">Donor Wise Report</span>
                            </div>

                        </div>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="purpose_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-warning">
                            <span class="info-box-icon bg-warning"><i class="fa fa-diagram-project nav-icon"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h5">Purpose Wise Report
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                

                <div class="col-md-1"></div>

                
            </div><!-- /.col -->
            <div class="row mb-2">
                <div class="col-md-1"></div>
                <div class="col-md-3">
                    <a href="amount_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-primary">
                            <span class="info-box-icon bg-primary"><i class="far fa-dollar"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h5">Amount Wise Report</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="receipt_wise_report.php" style="text-decoration: none; color: inherit;">
                        <div class="info-box border border-danger">
                            <span class="info-box-icon bg-danger"><i class="far fa-file"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text h5">Receipt Wise Report</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-1"></div>

                
            </div>
         
            

        </div><!-- /.row -->
</div><!-- /.container-fluid -->

</section>

<!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>