<?php $current_page = "Purpose Wise Report"; // Set the current page title
require('includes/header.php');

$donation_purpose = !empty($_GET['donation_purpose']) ? $_GET['donation_purpose'] : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

// $purposeWise = "SELECT DonDate, RecNo, DonPur, Amo FROM donation_pay WHERE DonPur = '$donation_purpose'";
$purposeWise = "SELECT 
                    dp.DID, 
                    dm.DFullName AS `Donor Name`, 
                    SUM(dp.Amo) AS `Total Amount`
                FROM donation_pay dp
                JOIN donor_master dm ON dp.DID = dm.DID
                WHERE dp.DonPur = '$donation_purpose'";

// Apply date filters
if (!empty($from_date) && !empty($to_date)) {
    $purposeWise .= " AND dp.DonDate BETWEEN '$from_date' AND '$to_date'";
} elseif (!empty($from_date)) {
    $purposeWise .= " AND dp.DonDate = '$from_date'";
} elseif (!empty($to_date)) {
    $purposeWise .= " AND dp.DonDate = '$to_date'";
}

  $purposeWise .= " GROUP BY dp.DID, dm.DFullName";


$resultpurposeWise = $conn->query($purposeWise);

?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<style>
    /* Apply this CSS to remove the background color when printing */
    @media print {
        .content-wrapper {
            background: linear-gradient(to bottom, #fff 0%, #fff 100%);
        }

        /* Optionally, you can also hide other elements during print if needed */
        #printButton {
            display: none;
            /* Hide the Print button when printing */
        }

        /* Hide Print and Excel export buttons */
        .buttons-print,
        .buttons-excel {
            display: none !important;
        }

        /* Hide DataTable column visibility buttons */
        .buttons-colvis {
            display: none !important;
        }

        /* Hide DataTable pagination controls (Next, Previous, page numbers) */
        .dataTables_paginate {
            display: none !important;
        }

        /* Remove DataTable search input field (filter) */
        .dataTables_filter {
            display: none !important;
        }
    }
</style>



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
                        <li class="breadcrumb-item text-light active"><?= $current_page ?></li>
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
                                    <div class="purpose_wise_donation">
                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">
                                                <div class="col-md-2">
                                                    <label for="from_date">From Date</label>
                                                    <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="to_date">To Date</label>
                                                    <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                                </div>

                                                <div class="col-md-3">
                                                    <label for="">Select Purpose</label>
                                                    <select class="form-control" name="donation_purpose" id="donation_purpose">
                                                        <option value="" disabled selected>Select Donation Purpose</option>
                                                        <?php
                                                        $donation_purpose = isset($_GET['donation_purpose']) ? trim($_GET['donation_purpose']) : '';

                                                        $selectedPurposeId = isset($_GET['donation_purpose']) ? $_GET['donation_purpose'] : ''; // Capture selected donation_purpose from query string

                                                        $sql = "SELECT * FROM `donation_purpose` WHERE `status` = 'Active'";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($row['PurName'] == $selectedPurposeId) ? 'selected' : ''; // Check if the current option should be selected
                                                                echo "<option value='" . $row['PurName'] . "' $selected>" . $row['PurName'] . "</option>";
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

                                                        if (!empty($donation_purpose)) {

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

                        if (!empty($donation_purpose)) {

                        ?>
                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                    <div class="text-center">
                                        <h3 style="margin: 0;">
                                            <b>Purpose Wise Report</b>
                                        </h3>
                                        <h5>
                                            <b><?php echo $donation_purpose; ?></b>
                                        </h5>
                                        <h6>
                                                <?php
                                                if (!empty($from_date) && !empty($to_date)) {
                                                    echo  date('d - F - Y', strtotime($from_date)). ' To ' . date('d - F - Y', strtotime($to_date));
                                                } else if (!empty($from_date)) {
                                                    echo date('d - F - Y', strtotime($from_date));
                                                } else if (!empty($to_date)) {
                                                    echo date('d - F - Y', strtotime($to_date));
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
                                            <th>DID</th>
                                            <th>Donor Name</th>
                                            <!-- <th>Donation Purpose</th>
                                            <th>Receipt No</th> -->
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($resultpurposeWise->num_rows > 0) {
                                            $count = 1;
                                            while ($row = $resultpurposeWise->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($row['DID']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['Donor Name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['Total Amount']) . "</td>";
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

        $('#donation_purpose').select2({
            placeholder: "Select Donation Purpose",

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
</script>