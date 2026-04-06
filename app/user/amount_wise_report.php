<?php $current_page = "Amount  Wise Report"; // Set the current page title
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


<?php

// Initialize variables
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$from_amount = isset($_GET['from_amount']) ? $_GET['from_amount'] : '';
$to_amount = isset($_GET['to_amount']) ? $_GET['to_amount'] : '';

// Build the SQL query
$sql = "SELECT dp.DID, dp.DonDate, dp.Amo, dp.RecNo, dp.DonPur, dm.DFullName
FROM donation_pay dp 
JOIN donor_master dm ON dp.DID = dm.DID WHERE 1=1";

if (!empty($from_date) && !empty($to_date)) {
    $sql .= " AND dp.DonDate BETWEEN '$from_date' AND '$to_date'";
} elseif (!empty($from_date)) {
    $sql .= " AND dp.DonDate = '$from_date'";
} elseif (!empty($to_date)) {
    $sql .= " AND dp.DonDate = '$to_date'";
}

if (!empty($from_amount) && !empty($to_amount)) {
    $sql .= " AND dp.Amo BETWEEN $from_amount AND $to_amount";
} elseif (!empty($from_amount)) {
    $sql .= " AND dp.Amo = $from_amount";
} elseif (!empty($to_amount)) {
    $sql .= " AND dp.Amo = $to_amount";
}

if (!empty($from_date) && !empty($from_amount) && !empty($to_amount)) {
    $sql .= " AND (dp.DonDate = '$from_date' OR (dp.Amo BETWEEN $from_amount AND $to_amount))";
} elseif (!empty($to_date) && !empty($from_amount) && !empty($to_amount)) {
    $sql .= " AND (dp.DonDate = '$to_date' OR (dp.Amo BETWEEN $from_amount AND $to_amount))";
}



// Execute the query only if any filter is set
if (!empty($from_date) || !empty($to_date) || !empty($from_amount) || !empty($to_amount)) {
    $result = $conn->query($sql);
}

// Close the connection

?>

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
                        <li class="breadcrumb-item text-light"><a href="index.php" class="text-light">Home</a></li>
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
                                    <div class="period_wise_donation">

                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">

                                                <!-- <div class="col-md-2">
                                                    <label for="from_date">From Date</label>
                                                    <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="to_date">To Date</label>
                                                    <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                                </div>

                                                <span style="margin-top: 28px;">OR</span> -->

                                                <div class="col-md-2">
                                                    <label for="from_amount">From Amount</label>
                                                    <input type="text" id="from_amount" name="from_amount" class="form-control" placeholder="Enter Amount" value="<?= isset($_GET['from_amount']) ? $_GET['from_amount'] : '' ?>">
                                                </div>

                                                <div class="col-md-2">
                                                    <label for="to_amount">To Amount</label>
                                                    <input type="text" id="to_amount" name="to_amount" class="form-control" placeholder="Enter Amount" value="<?= isset($_GET['to_amount']) ? $_GET['to_amount'] : '' ?>">
                                                </div>

                                                <div class="col-md-3" style="margin-top: 30px;">
                                                    <div class="row">
                                                        <div class="d-flex justify-content-around">
                                                            <div class="col-md-3">
                                                                <button type="submit" class="btn btn-block" style="width: 130px; background-color: #faaa3a !important;">Apply Filter</button>
                                                            </div>
                                                            <?php

                                                            if (!empty($from_date) || !empty($to_date) || !empty($from_amount) || !empty($to_amount)) {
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
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <!-- /.card-header -->
                                <?php if (!empty($from_date) || !empty($to_date)) :

                                ?>


                                    <div class="d-flex justify-content-center align-items-center mt-4">
                                        <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                        <div class="text-center">
                                            <h3 style="margin: 0;"><b> Period Wise Report</b></h3>
                                            <h6>
                                                <?php
                                                if (!empty($from_date) && !empty($to_date)) {
                                                    echo $from_date . ' - ' . $to_date;
                                                } else if (!empty($from_date)) {
                                                    echo $from_date;
                                                } else if (!empty($to_date)) {
                                                    echo $to_date;
                                                }
                                                ?>
                                            </h6>

                                        </div>

                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($from_amount) || !empty($to_amount)) : ?>
                                    <div class="d-flex justify-content-center align-items-center mt-4">
                                        <div class="d-flex align-items-center">
                                            <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                            <div class="text-center">
                                                <h3 style="margin: 0;"><b>Amount Wise Report</b></h3>
                                                <h5>
                                                    <?php
                                                    if (!empty($from_amount) && !empty($to_amount)) {
                                                        echo  $from_amount . ' - ' . $to_amount;
                                                    } else if (!empty($from_amount)) {
                                                        echo $from_amount;
                                                    } else if (!empty($to_amount)) {
                                                        echo $to_amount;
                                                    }
                                                    ?>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>


                                <?php

                                if (!empty($from_date) || !empty($to_date) || !empty($from_amount) || !empty($to_amount)) {

                                ?>

                                    <div class="card-body table-responsive">
                                        <table class="table table-bordered table-hover nowrap" id="example1">
                                            <thead>
                                                <tr>
                                                    <!-- <th>#</th> -->
                                                    <th>Date</th>
                                                    <th>DID</th>
                                                    <th>Donor Name</th>
                                                    <th>Amount</th>
                                                    <th>Donation Purpose</th>
                                                    <th>Receipt No</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $totalAmount = 0;
                                                if ($result->num_rows > 0) {
                                                    $count = 1;
                                                    while ($row = $result->fetch_assoc()) {
                                                        $totalAmount += $row['Amo']; // Add each amount to the total

                                                        echo "<tr>";
                                                        // echo "<td>" . $count++ . "</td>";
                                                        echo "<td>" . date('d - F - Y', strtotime($row['DonDate'])) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['DID']) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['DFullName']) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['Amo']) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['DonPur']) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['RecNo']) . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr>";
                                                    echo "<td colspan='6' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                            <!-- <tfoot>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total Donated Amount:</th>
                                                    <th><?php echo number_format($totalAmount, 2); ?></th>
                                                    <th colspan="2"></th>
                                                </tr>
                                            </tfoot> -->
                                        </table>
                                    </div>

                                <?php

                                }

                                ?>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </section>


    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php'); ?>

<script>
    $(document).ready(function() {
        function toggleFields() {
            if ($('#from_date').val() || $('#to_date').val()) {
                $('#from_amount').prop('disabled', true);
                $('#to_amount').prop('disabled', true);
            } else {
                $('#from_amount').prop('disabled', false);
                $('#to_amount').prop('disabled', false);
            }

            if ($('#from_amount').val() || $('#to_amount').val()) {
                $('#from_date').prop('disabled', true);
                $('#to_date').prop('disabled', true);
            } else {
                $('#from_date').prop('disabled', false);
                $('#to_date').prop('disabled', false);
            }
        }

        $('#from_date, #to_date, #from_amount, #to_amount').on('input', toggleFields);

        // Initial check on page load
        toggleFields();

        $('#clearButton').on('click', function() {
            $('#from_date').val('');
            $('#to_date').val('');
            $('#from_amount').val('');
            $('#to_amount').val('');
            toggleFields();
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