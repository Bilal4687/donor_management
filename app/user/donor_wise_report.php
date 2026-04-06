<?php $current_page = "Donor Wise Report"; // Set the current page title
require('includes/header.php');



?>
<style>
    @media print {
        .content-wrapper {
            background: linear-gradient(to bottom, #fff 0%, #fff 100%);
        }

        /* Hide the DataTable's control elements */
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate,
        .dataTables_wrapper .dt-buttons {
            /* Hide DataTables buttons */
            display: none;
        }

        /* Reset table styles for printing */
        .dataTable {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 12px;
        }

        .dataTable th,
        .dataTable td {
            padding: 5px;
            border: 1px solid #a9a9a9 !important;
            /* Lighter border color */
        }

        /* Ensure the entire table fits on the page */
        table.dataTable {
            page-break-inside: auto;
        }
    }
</style>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-1"></div>
                <div class="col-sm-5">

                    <h1 class="m-0 text-light"><a href="donation_report.php"><i class="text-light fa-solid fa-circle-arrow-left mr-2"></i></a><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-5">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php" class="text-light">Home</a></li>
                        <li class="breadcrumb-item active text-light"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-sm-1"></div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header">

                            <div class="row justify-content-between">
                                <div class="col-md-10">
                                    <div class="donor_gift_history">

                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-4">
                                                    <label for="">Select Donor</label>
                                                    <select class="form-control" name="donor_name" id="donor_name">
                                                        <option value="" disabled selected>Select Donor</option>
                                                        <option value="all">All</option>
                                                        <?php
                                                        $donor_name = isset($_GET['donor_name']) ? trim($_GET['donor_name']) : 0;

                                                        $selectedDonorId = isset($_GET['donor_name']) ? $_GET['donor_name'] : ''; // Capture selected donor_id from query string

                                                        $sql = "SELECT DFullName FROM `donor_master`";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($row['DFullName'] == $selectedDonorId) ? 'selected' : ''; // Check if the current option should be selected
                                                                echo "<option value='" . $row['DFullName'] . "' $selected>" . $row['DFullName'] . "</option>";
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

                                                        <?php

                                                        if (!empty($donor_name)) {

                                                        ?>
                                                            <div class="col-md-3">
                                                                <button id="printButton" class="btn btn-secondary btn-block" style="width: 130px;">Print Report</button>
                                                            </div>
                                                        <?php
                                                        } else {

                                                        ?>
                                                            <div class="col-md-3">
                                                                <button class="btn btn-secondary disabled" style="width: 130px; ">Print Report</button>
                                                            </div>
                                                        <?php
                                                        }

                                                        ?>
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

                        if (!empty($donor_name)) {

                        ?>

                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                    <div class="text-center">
                                        <h3 style="margin: 0;">
                                            <b>Donor Wise Report</b>
                                        </h3>
                                        <h6 style="margin: 0;" class="totalAmount"> </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive">
                                <table class="table table-bordered table-hover nowrap" id="example1">
                                    <thead>
                                        <tr>
                                            <?php if ($donor_name === 'all') { ?>
                                                <th>#</th>
                                                <th>Donor Name</th>
                                                <th>Total Donation Amount</th>
                                            <?php } else { ?>
                                                <th>#</th>
                                                <th>Donation Date</th>
                                                <th>Donor Name</th>
                                                <th>Contact No</th>
                                                <th>Donation Purpose</th>
                                                <th>Amount</th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $totalAmount = 0;
                                        if ($donor_name === 'all') {
                                            // Query to get total donation amount per donor
                                            $DonorWise = "SELECT dm.DFullName, SUM(dp.Amo) AS TotalAmount
                                            FROM donation_pay dp
                                            JOIN donor_master dm ON dp.DID = dm.DID
                                            GROUP BY dm.DFullName";

                                            $resultDonorWise = $conn->query($DonorWise);
                                            if ($resultDonorWise->num_rows > 0) {
                                                $count = 1;
                                                while ($row = $resultDonorWise->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>" . $count++ . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['DFullName']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['TotalAmount']) . "</td>";
                                                    echo "</tr>";
                                                    $totalAmount += $row['TotalAmount']; // Add to total amount

                                                }
                                            } else {
                                                echo "<tr>";
                                                echo "<td colspan='3' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            // Original query for specific donor
                                            $DonorWise = "SELECT dp.DonDate, dp.Amo, dp.DonPur, dm.DFullName, dm.DCN1
                                                FROM donation_pay dp
                                                JOIN donor_master dm ON dp.DID = dm.DID
                                                WHERE dm.DFullName = '$donor_name'";

                                            $resultDonorWise = $conn->query($DonorWise);
                                            if ($resultDonorWise->num_rows > 0) {
                                                $count = 1;
                                                while ($row = $resultDonorWise->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>" . $count++ . "</td>";
                                                    echo "<td>" . date('d - F - Y', strtotime($row['DonDate'])) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['DFullName']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['DCN1']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['DonPur']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['Amo']) . "</td>";
                                                    echo "</tr>";
                                                    $totalAmount += $row['Amo'];
                                                }
                                            } else {
                                                echo "<tr>";
                                                echo "<td colspan='6' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                                echo "</tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                    <?php

                                    if ($donor_name != 'all') {
                                        echo "<tfoot>";
                                        echo "<tr>";
                                        echo "<td colspan='4'></td>";
                                        echo "<td>Total Amount:</td>";
                                        echo "<td>" . $totalAmount . "</td>";
                                        echo "</tr>";
                                        echo "</tfoot>";
                                    }

                                    ?>

                                </table>
                                <!-- <table id="example10">
                                    <tfoot>
                                        <tr>
                                            <td>Total Amount</td>
                                            <td><?php echo $totalAmount ?></td>
                                        </tr>
                                    </tfoot>
                                </table> -->


                            </div>

                        <?php }  ?>

                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </section>

    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>
<script>
    $(document).ready(function() {
        $('#donor_name').select2({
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