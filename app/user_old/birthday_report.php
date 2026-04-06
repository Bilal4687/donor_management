<?php $current_page = "Birth Day Date Report"; // Set the current page title
require('includes/header.php');

?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<!-- Navbar -->
<?php require('includes/navbar.php');  ?>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<?php require('includes/sidebar.php');  ?>
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-10">
                                    <div class="city_wise_donation">
                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">

                                                <div class="col-md-4">
                                                    <label for="">Select Birthday Date</label>
                                                    <input type="date" id="date" name="date" class="form-control" value="<?= isset($_GET['date']) ? $_GET['date'] : '' ?>">
                                                </div>

                                                <div class="col-md-5" style="margin-top: 30px;">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <button type="submit" class="btn btn-block" style="width: 130px; background-color: #faaa3a !important;">Apply Filter</button>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button id="printButton" class="btn btn-secondary btn-block" style="width: 130px; ">Print Report</button>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->

                        <?php
                        if (!empty($_GET['date'])) {
                            $date = $conn->real_escape_string($_GET['date']); // Secure the date input
                         $BirthOrAnniversaryWise = "
                                            SELECT d.*, c.city 
                                            FROM donors d 
                                            JOIN cities c ON d.city_id = c.id
                                            WHERE DATE(d.date_of_birth) = DATE('$date')
                                        ";
                            $resultBirthOrAnniversaryWise = $conn->query($BirthOrAnniversaryWise);
                        ?>
                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; margin-bottom: 15px; height: 50px;">
                                    <div class="text-center">
                                        <h3 style="margin-top: 0;"><b>Birthday Wise Donor Report</b></h3>
                                        <h6>
                                        <?php
                                        if (!empty($date)) {
                                            echo $date;
                                        }
                                        ?>
                                    </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive ">
                                <table class="table table-bordered table-hover nowrap" id="example1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Primary Contact No</th>
                                            <th>Alternate Contact No</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Birthday Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($resultBirthOrAnniversaryWise->num_rows > 0) {
                                            $count = 1;
                                            while ($row = $resultBirthOrAnniversaryWise->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $count++ . "</td>";
                                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['primary_contact_no']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['alternate_contact_no']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['city']) . "</td>";
                                                echo "<td>" . date('d - F - Y', strtotime($row['date_of_birth'])) . "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr>";
                                            echo "<td colspan='7' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                            echo "</tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } ?>


                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>
<script>
    document.getElementById('clearButton').addEventListener('click', function() {
        // Reset the form
        document.getElementById('filterForm').reset();

        // Remove URL parameters
        window.location.href = window.location.pathname;
    });
</script>
<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>