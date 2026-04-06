<?php $current_page = "City Wise Report"; // Set the current page title
require('includes/header.php');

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
                    <h1 class="m-0 text-light"><a href="donor_report.php"><i class="text-light fa-solid fa-circle-arrow-left mr-2"></i></a><?= $current_page ?></h1>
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
                                    <div class="city_wise_donation">
                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">

                                                <div class="col-md-4">
                                                    <label for="">Select City</label>
                                                    <select class="form-control" name="city_name" id="city_name">
                                                        <option value="" disabled selected>Select City</option>
                                                        <?php

                                                        $city_name = isset($_GET['city_name']) ? trim($_GET['city_name']) : '';


                                                        $sql = "SELECT ID, City FROM `india_pincode` WHERE City != '#N/A' AND City != '24 Parganas' GROUP BY City";

                                                        $selectedCityId = isset($_GET['city_name']) ? $_GET['city_name'] : ''; // Capture selected donor_id from query string
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($row['City'] == $selectedCityId) ? 'selected' : ''; // Check if the current option should be selected
                                                                echo "<option value='" . $row['City'] . "' $selected>" . $row['City'] . "</option>";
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

                                                        if (!empty($city_name)) {

                                                        ?>
                                                            <div class="col-md-3">
                                                                <button id="printButton" class="btn btn-secondary btn-block" style="width: 130px; ">Print Report</button>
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

                        if (!empty($city_name)) {

                        ?>

                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                    <div class="text-center">
                                        <h3 style="margin: 0;">
                                            <b>City Wise Donor Report</b>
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
                                            <th>Sr no</th>
                                            <th>Name</th>
                                            <th>Contact No</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Total Donation</th>
                                            <!-- <th>Birthday </th> -->
                                            <!-- <th>Anniversary Day</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $city_name = !empty($_GET['city_name']) ? $_GET['city_name'] : 0;

                                        $DonorWise = "SELECT dm.DID, dm.DFullName, dm.DonatedAmt, dm.DAddL1, dm.City, dm.DCN1, dm.DOB FROM donor_master dm 
                                                    where City = '$city_name'"; // Adjust the status as needed

                                        $resultDonorWise = $conn->query($DonorWise);
                                        if ($resultDonorWise->num_rows > 0) {
                                            $count = 1;
                                            while ($row = $resultDonorWise->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $count++ . "</td>";

                                                echo "<td>" . (!empty($row['DFullName']) ? htmlspecialchars($row['DFullName']) : "<span style='color: red;' title='Please Update This Detail'>N/A</span>") . "</td>";
                                                echo "<td>" . (!empty($row['DCN1']) ? htmlspecialchars($row['DCN1']) : "<span style='color: red;' title='Please Update This Detail'>N/A</span>") . "</td>";
                                                echo "<td>" . (!empty($row['DAddL1']) ? htmlspecialchars($row['DAddL1']) : "<span style='color: red;' title='Please Update This Detail'>N/A</span>") . "</td>";
                                                echo "<td>" . (!empty($row['City']) ? htmlspecialchars($row['City']) : "<span style='color: red;' title='Please Update This Detail'>N/A</span>") . "</td>";
                                                echo "<td>" . (!empty($row['DonatedAmt']) ? htmlspecialchars($row['DonatedAmt']) : "<span style='color: red;' title='Not Donated Yet'>N/A</span>") . "</td>";
                                                // echo "<td>" . (!empty($row['DOB']) ? htmlspecialchars($row['DOB']) : "<span style='color: red;' title='Please Update'>N/A</span>") . "</td>";
                                                // echo "<td>" . (!empty($row['marriage_date']) ? date('d - F - Y', strtotime($row['marriage_date'])) : "<span style='color: red;' title='Please Update'>N/A</span>") . "</td>";

                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr>";
                                            echo "<td colspan='8' class='text-center' style='background-color: #faaa3a'>No records found</td>";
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

        $('#city_name').select2({
            placeholder: "Select Donor's City",

        });

    });
</script>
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