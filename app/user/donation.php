<?php $current_page = "Donation Management List"; // Set the current page title
require('includes/header.php');

$sql = "SELECT dp.* , dm.DFullName, dm.DCN1, dm.DCN2, dm.Email1, dm.DAddL1
FROM donation_pay dp 
JOIN donor_master dm ON dp.DID = dm.DID ORDER BY dp.TranID DESC"; // Adjust the status as needed

$result = $conn->query($sql);
?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<!-- Navbar -->



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-1"></div>
                <div class="col-sm-5">
                    <h1 class="m-0 text-light"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-5">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="index.php" class="text-light">Home</a></li>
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
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Donation</span>
                                        <button type="button" title="Add" data-toggle="modal" data-target=".donation_entry_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                            Donation Entry
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-bordered table-hover nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Donation Date</th>
                                        <th>Donor Name</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Donation Purpose</th>
                                        <th>Remark</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Function to determine the display value and apply styling
                                    function formatValue($value)
                                    {
                                        return htmlspecialchars($value === '' || $value === null ? 'N/A' : $value);
                                    }

                                    function getStyle($value)
                                    {
                                        return $value === 'N/A' ? 'color: red;' : '';
                                    }

                                    // Check if there are results
                                    if ($result->num_rows > 0) {
                                        $count = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $count++ . "</td>";
                                            echo "<td>" . date('d - F - Y', strtotime($row['DonDate'])) . "</td>";

                                            echo "<td>" . htmlspecialchars($row['DFullName']) . "</td>";

                                            // Determine the display value
                                            $displayValue = !empty($row['DCN1']) ? $row['DCN1'] : (!empty($row['DCN2']) ? $row['DCN2'] : (!empty($row['DCN3']) ? $row['DCN3'] : 'N/A'));

                                            // Apply red color style if the display value is 'N/A'
                                            $style = $displayValue === 'N/A' ? 'color: red;' : '';

                                            // Output the value with HTML special characters escaped and inline CSS
                                            echo "<td style=\"$style\">" . htmlspecialchars($displayValue) . "</td>";

                                            // Apply this logic for each column
                                            $email = formatValue($row['Email1']);
                                            $emailStyle = getStyle($email);

                                            $address = formatValue($row['DAddL1']);
                                            $addressStyle = getStyle($address);

                                            $donPur = formatValue($row['DonPur']);
                                            $donPurStyle = getStyle($donPur);

                                            $remark = formatValue($row['Rem']);
                                            $remarkStyle = getStyle($remark);

                                            $amount = formatValue($row['Amo']);
                                            $amountStyle = getStyle($amount);

                                            // Output each column with inline CSS
                                            echo "<td style=\"$emailStyle\">$email</td>";
                                            // echo "<td style=\"$addressStyle\">$address</td>";
                                            echo "<td style=\"$donPurStyle\">$donPur</td>";
                                            echo "<td style=\"$remarkStyle\">$remark</td>";
                                            echo "<td style=\"$amountStyle\">$amount</td>";

                                            echo "<td class='text-center'>
                                                <button data-toggle='modal' title='Edit' data-target='.donation_entry_modal' data-id_for_donation_edit='" . $row['TranID'] . "' class='btn btn-primary btn-sm editDonation' onclick=\"removeValidationDesign()\">
                                                    <i class='fa fa-pencil'></i>
                                                </button>
                                              
                                            </td>";

                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='9'>No records found</td></tr>";
                                    }
                                    ?>
                                      <!-- <button title='Delete' data-id_for_donation_delete='" . $row['TranID'] . "' class='btn btn-danger btn-sm deleteDonation'>
                                                    <i class='fa fa-trash'></i>
                                                </button>
                                    -->
                                </tbody>
                            </table>

                        </div>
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