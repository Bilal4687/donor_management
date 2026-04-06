<?php $current_page = "Donor Wise Report"; // Set the current page title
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
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">

                            <div class="row justify-content-between">
                                <div class="col-md-10">
                                    <div class="donor_gift_history">

                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-4">
                                                    <label for="">Select Donor</label>
                                                    <select class="form-control" name="donor_id" id="donor_id">
                                                        <option value="" disabled selected>Select Donor</option>
                                                        <?php
                                                        $selectedDonorId = isset($_GET['donor_id']) ? $_GET['donor_id'] : ''; // Capture selected donor_id from query string

                                                        $sql = "SELECT * FROM `donors` WHERE `status` = 'Active'";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($row['id'] == $selectedDonorId) ? 'selected' : ''; // Check if the current option should be selected
                                                                echo "<option value='" . $row['id'] . "' $selected>" . $row['name'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-5" style="margin-top: 30px;">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <button type="submit" class="btn btn-block" style="width: 130px; background-color: #faaa3a !important;">Apply Filter</button>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button id="printButton" class="btn btn-secondary btn-block" style="width: 130px;">Print Report</button>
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
                        $donor_id = isset($_GET['donor_id']) ? intval($_GET['donor_id']) : 0;

                        if ($donor_id > 0) {

                        ?>

                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                    <div class="text-center">
                                        <h3 style="margin: 0;">
                                            <b>Donor Wise Report</b>
                                        </h3>
                                        <h6 style="margin: 0;">
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive ">
                                <table class="table table-bordered table-hover nowrap" id="example1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Donation Date</th>
                                            <th>Donor Name</th>
                                            <th>Contact No</th>
                                            <th>Donation Purpose</th>
                                            <th>Amount</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $donor_id = !empty($_GET['donor_id']) ? $_GET['donor_id'] : 0;

                                        $DonorWise = "SELECT d.*, dn.name AS donor_name, dn.primary_contact_no, dn.email, dn.address, dp.purpose_name 
                                                            FROM donations d
                                                            JOIN donors dn ON d.donor_id = dn.id
                                                            JOIN donations__purposes dp ON d.donation_purpose_id = dp.id
                                                            where d.donor_id = $donor_id"; // Adjust the status as needed

                                        $resultDonorWise = $conn->query($DonorWise);
                                        if ($resultDonorWise->num_rows > 0) {
                                            $count = 1;
                                            while ($row = $resultDonorWise->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $count++ . "</td>";
                                                echo "<td>" . date('d - F - Y', strtotime($row['donation_date'])) . "</td>";

                                                echo "<td>" . htmlspecialchars($row['donor_name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['primary_contact_no']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['purpose_name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['amount']) . "</td>";


                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr>";
                                            echo "<td colspan='6' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                            echo "</tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
                        <?php }  ?>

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
    $(document).ready(function() {
        $('#donor_id').select2({
            placeholder: "Select Donor Name",

        });
    });
        document.getElementById("printButton").addEventListener("click", function() {
            window.print();
        });
        document.getElementById('clearButton').addEventListener('click', function() {
            // Reset the form
            document.getElementById('filterForm').reset();

            // Remove URL parameters
            window.location.href = window.location.pathname;
        });

        document.getElementById('clearButton').addEventListener('click', function() {
            document.getElementById('donor_id').selectedIndex = 0;
            document.getElementById('filterForm').reset();
        });
</script>