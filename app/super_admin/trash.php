<?php $current_page = "Donor Trash"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM donor_master WHERE is_deleted = 1";

$result = $conn->query($sql);

?>
<style>
    @media print {

        /* Hide the DataTable's control elements */
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            display: none;
        }

        /* Reset table styles for printing */
        .dataTable {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 15px;
        }

        .dataTable th,
        .dataTable td {
            padding: 5px;
            border: 1px solid #ddd !important;
            /* Make border lighter */
        }

        /* Ensure the entire table fits on the page */
        table.dataTable {
            page-break-inside: auto;
        }

        /* Ensure tfoot is visible */
        tfoot {
            display: table-footer-group;
        }
    }

    .star {
        font-size: 18px;
        font-weight: 600;
    }

    #donor_complete_detail {
        width: 100%;
        border-collapse: collapse;
    }

    #donor_complete_detail th,
    #donor_complete_detail td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }

    #donor_complete_detail th {
        background-color: #f2f2f2;
    }

    .text-center {
        text-align: center;
    }

    .text-danger {
        color: red;
    }
</style>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake"
        src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo"
        height="80" width="80">
</div> -->
<!-- Navbar -->
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<!-- /.sidebar -->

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
                        <li class="breadcrumb-item text-light"><a href="index.php" class="text-light">Home</a></li>
                        <li class="breadcrumb-item active text-light"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-md-1"></div>
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-1">

                </div>
                <div class="col-md-10">
                    <div class="card">
                        <!-- <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div> -->
                        <!-- <div class="col-md-1">
                                    <button type="button" title="Add" data-toggle="modal" data-target=".donor_entry_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                        Add Donor
                                    </button>
                                </div> -->
                        <!-- </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-bordered table-hover nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>Donor ID</th>
                                        <th>Name</th>
                                        <th>Primary Contact No </th>
                                        <th>Alternate Contact No </th>
                                        <th>Email</th>
                                        <th>Pin Code</th>
                                        <th>Donated Amount in Rs</th>
                                        <th>Restored</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sum_total_donated_amount = 0;
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            $id = $row['DID'];
                                            $name = $row['DFullName'];
                                            $address = $row['DAddL1'];
                                            $state_name = $row['State'];
                                            $city_name = $row['City'];
                                            $pincode = $row['PinCode'];
                                            $primary_contact_no = $row['DCN1'];
                                            $alternate_contact_no = $row['DCN2'];
                                            $email = $row['Email1'];
                                            $total_donated_amount = $row['DonatedAmt'];
                                            $sum_total_donated_amount += $row['DonatedAmt'];
                                    ?>
                                            <tr>
                                                <td><?php echo isset($id) ? $id : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($name) ? $name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($primary_contact_no) ? $primary_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($alternate_contact_no) ? $alternate_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($email) ? $email : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($pincode) ? $pincode : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($total_donated_amount) ? $total_donated_amount : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td>
                                                      <!-- Select Dropdown for Status -->
                                                      <select class="form-control status-select" data-id="<?php echo $id ?>" style="width: 120px;">
                                                        <option value="pending" selected>Pending</option>
                                                        <option value="restored">Restored</option>
                                                    </select>
                                                </td>
                                                <td>
                                                  
                                                    <button data-toggle="modal" title="View" data-target=".donor_detail_modal" data-id_for_show_detail="<?php echo $id ?>" class="btn btn-info btn-sm displayDonor">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <!-- <button title="Delete" data-id_for_delete="<?php echo $id ?>" class="btn btn-danger btn-sm deleteDonor">
                                                        <i class="fa fa-trash"></i>
                                                    </button> -->
                                                </td>
                                            </tr>

                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='14'>No records found</td></tr>";
                                    }
                                    ?>
                                    <!-- <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">Total Donated Amount:</th>
                                        <th><?php echo number_format($sum_total_donated_amount, 2); ?></th>
                                        <th></th>
                                    </tr>
                                </tfoot> -->
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="col-md-1">

                </div>
            </div>
        </div>
    </section>

    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php require('includes/footer.php'); ?>


<?php
// require ('ajax/insert_donor_details.js'); 
?>

<script>$(document).ready(function() {
    // Handle change event for the status select dropdown
    $('.status-select').on('change', function() {
        var selectedValue = $(this).val();
        var donorId = $(this).data('id'); // Get the donor ID

        if (selectedValue === 'restored') {
            // Show SweetAlert confirmation when "Restored" is selected
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to restore this donor?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Restore it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send AJAX request to update the donor record in the database
                    $.ajax({
                        url: 'actions/donors/restore_donor.php',  // URL to your PHP script to update the status
                        type: 'POST',
                        data: {
                            id: donorId,
                            is_deleted: 0  // Set is_deleted to 0 (restored)
                        },
                        dataType: 'json',  // Expecting a JSON response
                        success: function(response) {
                            console.log('response', response);  // Debugging the response

                            if (response.status === 'success') {
                                Swal.fire(
                                    'Restored!',
                                    response.message,  // Display the message returned from PHP
                                    'success'
                                );
                                window.location.href = 'donor.php';
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,  // Display the error message
                                    'error'
                                );
                            }
                        },
                        error: function() {
                            // Handle AJAX error
                            Swal.fire(
                                'Error!',
                                'An error occurred while restoring the donor.',
                                'error'
                            );
                        }
                    });
                } else {
                    // If the user cancels the action, reset the dropdown back to "Pending"
                    $(this).val('pending');
                }
            });
        }
    });
});

</script>