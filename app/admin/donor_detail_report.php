<?php $current_page = "Donor Detail Report"; // Set the current page title
require('includes/header.php');

?>
<style>
    .table th,
    .table td {
        vertical-align: middle;
    }

    .table td {
        padding: 10px;
    }

    .table thead th {
        background-color: #f8f9fa;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .table tbody tr:nth-child(odd) {
        background-color: #ffffff;
    }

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

    /* Add the CSS to center the text in the table
        #donorDetailTable td, #donorDetailTable th {
            text-align: center;
            vertical-align: middle;
        }  */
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
                    <h1 class="m-0 text-light"><a href="donor_report.php"><i class="text-light fa-solid fa-circle-arrow-left mr-2"></i></a><?= $current_page ?></h1>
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
                                    <div class="donor_gift_history">
                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">

                                                <div class="col-md-4">
                                                    <label for="">Select Donor</label>
                                                    <select class="form-control" name="donor_name" id="donor_name">
                                                        <option value="" disabled selected>Select Donor</option>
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
                                            <b>Donor Detail Report</b>
                                        </h3>
                                        <h6 style="margin: 0;">
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive ">

                                <table class="table table-bordered table-hover" id="example1">
                                    <thead>
                                        <tr>
                                            <th>Field</th>
                                            <th>Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($_GET['donor_name'])) {
                                            $donor_name = trim($_GET['donor_name']);  // Secure the donor_id

                                            $DonorWise = "SELECT * FROM donor_master
                                                        WHERE DFullName = '$donor_name'";

                                            $resultDonorWise = $conn->query($DonorWise);

                                            if ($resultDonorWise->num_rows > 0) {
                                                $row = $resultDonorWise->fetch_assoc();
                                                $dateOfBirth = !empty($row['DOB']) ? date('d - F - Y', strtotime($row['DOB'])) : 'Not Updated';
                                                // $marriageDate = !empty($row['marriage_date']) ? date('d - F - Y', strtotime($row['marriage_date'])) : 'Not Updated';
                                        ?>
                                                <tr>
                                                    <td><strong>Total Donated Amount - </strong></td>
                                                    <td><?php echo !empty($row['DonatedAmt']) ? "<strong>" . htmlspecialchars($row['DonatedAmt']) . "</strong>" : "<span style='color: red;' >Not Donated Yet</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Full Name - </strong></td>
                                                    <td><?php echo !empty($row['DFullName']) ? htmlspecialchars($row['DFullName']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Reference By - </strong></td>
                                                    <td><?php echo !empty($row['RefByN']) ? htmlspecialchars($row['RefByN']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Email - </strong></td>
                                                    <td><?php echo !empty($row['Email1']) ? htmlspecialchars($row['Email1']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Contact No - </strong></td>
                                                    <td><?php echo !empty($row['DCN1']) || !empty($row['DCN2']) ? htmlspecialchars($row['DCN1']) . ', ' . htmlspecialchars($row['DCN2']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Pin Code - </strong></td>
                                                    <td><?php echo !empty($row['PinCode']) ? htmlspecialchars($row['PinCode']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Address - </strong></td>
                                                    <td><?php echo !empty($row['DAddL1']) ? htmlspecialchars($row['DAddL1']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>City - </strong></td>
                                                    <td><?php echo !empty($row['City']) ? htmlspecialchars($row['City']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>State - </strong></td>
                                                    <td><?php echo !empty($row['State']) ? htmlspecialchars($row['State']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Date of Birth - </strong></td>
                                                    <td><?php echo $dateOfBirth; ?></td>
                                                </tr>
                                                <!-- <tr>
                                                    <td><strong>Anniversary Day - </strong></td>
                                                    <td><?php echo $marriageDate; ?></td>
                                                </tr> -->
                                                <tr>
                                                    <td><strong>Aadhar No - </strong></td>
                                                    <td><?php echo !empty($row['AadharNumber']) ? htmlspecialchars($row['AadharNumber']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>PAN No - </strong></td>
                                                    <td><?php echo !empty($row['PanNumber']) ? htmlspecialchars($row['PanNumber']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <!-- <tr>
                                                    <td><strong>Nature of Involvement - </strong></td>
                                                    <td><?php echo !empty($row['nature_of_involvement']) ? htmlspecialchars($row['nature_of_involvement']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <tr>
                                                    <td><strong>Remark - </strong></td>
                                                    <td><?php echo !empty($row['Rem']) ? htmlspecialchars($row['Rem']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <!-- <tr>
                                                    <td><strong>Place of Birth - </strong></td>
                                                    <td><?php echo !empty($row['place_of_birth']) ? htmlspecialchars($row['place_of_birth']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <!-- <tr>
                                                    <td><strong>Marital Status - </strong></td>
                                                    <td><?php echo !empty($row['marital_status']) ? htmlspecialchars($row['marital_status']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Name of Spouse - </strong></td>
                                                    <td><?php echo !empty($row['name_of_the_spouse']) ? htmlspecialchars($row['name_of_the_spouse']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>No of Children - </strong></td>
                                                    <td><?php echo !empty($row['no_of_childrens']) ? htmlspecialchars($row['no_of_childrens']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <!-- <tr>
                                                    <td><strong>Language Spoken - </strong></td>
                                                    <td><?php echo !empty($row['language_spoken']) ? htmlspecialchars($row['language_spoken']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Education - </strong></td>
                                                    <td><?php echo !empty($row['education']) ? htmlspecialchars($row['education']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Hobbies - </strong></td>
                                                    <td><?php echo !empty($row['hobbies']) ? htmlspecialchars($row['hobbies']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <tr>
                                                    <td><strong>Occupation - </strong></td>
                                                    <td><?php echo !empty($row['Occupation']) ? htmlspecialchars($row['Occupation']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <!-- <tr>
                                                    <td><strong>Name of Employer - </strong></td>
                                                    <td><?php echo !empty($row['name_of_the_employer']) ? htmlspecialchars($row['name_of_the_employer']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Business Name - </strong></td>
                                                    <td><?php echo !empty($row['name_of_the_business']) ? htmlspecialchars($row['name_of_the_business']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Business Contact No - </strong></td>
                                                    <td><?php echo !empty($row['business_contact_no']) ? htmlspecialchars($row['business_contact_no']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Business Address - </strong></td>
                                                    <td><?php echo !empty($row['business_address']) ? htmlspecialchars($row['business_address']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <!-- <tr>
                                                    <td><strong>Other NGO Involvement - </strong></td>
                                                    <td><?php echo !empty($row['other_ngo_involvement']) ? htmlspecialchars($row['other_ngo_involvement']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                                <!-- <tr>
                                                    <td><strong>Status - </strong></td>
                                                    <td>
                                                        <?php
                                                        $status = !empty($row['status']) ? htmlspecialchars($row['status']) : 'Not Updated';
                                                        if ($status === 'Active') {
                                                            echo "<span class='badge badge-primary'>Active</span>";
                                                        } else if ($status === 'Inactive') {
                                                            echo "<span class='badge badge-danger'>Inactive</span>";
                                                        } else {
                                                            echo "<span style='color: red;'>Not Updated</span>";
                                                        }
                                                        ?>
                                                    </td>
                                                </tr> -->

                                                <!-- <tr>
                                                    <td><strong>Created At - </strong></td>
                                                    <td><?php echo !empty($row['created_at']) ? htmlspecialchars(date('d - F - Y H:i:s', strtotime($row['created_at']))) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Updated At - </strong></td>
                                                    <td><?php echo !empty($row['updated_at']) ? htmlspecialchars(date('d - F - Y H:i:s', strtotime($row['updated_at']))) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Created By - </strong></td>
                                                    <td><?php echo !empty($row['created_by']) ? htmlspecialchars($row['created_by']) : "<span style='color: red;'>Not Updated</span>"; ?></td>
                                                </tr> -->
                                        <?php
                                            } else {
                                                echo "<tr><td colspan='2' class='text-center' style='background-color: #faaa3a;'>No records found</td></tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>

                                </table>
                            </div>

                    </div>
                <?php }  ?>

                <!-- /.card-body -->
                </div>
                <div class="col-md-1"></div>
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
</script>