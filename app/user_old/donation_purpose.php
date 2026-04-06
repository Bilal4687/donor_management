<?php $current_page = "Donation Purpose Management List"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM donations__purposes";
$result = $conn->query($sql);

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
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Donation Purpose</span>
                                        <button type="button" data-toggle="modal" data-target=".donation_purpose_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                            Add Purpose
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover nowrap" id="example2">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Purpose Name</th>
                                        <th>Remark</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {

                                            $id = $row['id'];
                                            $purpose_name = $row['purpose_name'];
                                            $remark = $row['remark'];
                                            $status = $row['status'];
                                    ?>
                                            <tr>
                                                <td><?php echo $id ?></td>
                                                <td><?php echo $purpose_name ?></td>
                                                <td><?php echo $remark ?></td>
                                                <td>
                                                    <select class="form-control form-control-sm status-dropdown w-50" data-id="<?php echo $id ?>">
                                                        <option value="Active" <?php echo $status == 'Active' ? 'selected' : '' ?>>Active</option>
                                                        <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button data-toggle="modal" data-target=".donation_purpose_modal" data-id_for_edit="<?php echo $id ?>" class="btn btn-primary btn-sm editPurpose">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                    <button data-id_for_delete="<?php echo $id ?>" class="btn btn-danger btn-sm deletePurpose">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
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
<?php require('modal/donation_purpose_modal.php') ?>
<script>
    function removeValidationDesign(){
        $('#purpose_name').removeClass('is-invalid')
                        $('#purpose_name_error').text('');
                        $('#remark').removeClass('is-invalid')
                        $('#remark_error').text('');
    }
    function clearFormFields() {
        // Change modal title to Edit Donation Purpose
        $('.modalTitleDynamic').text('Add Donation Purpose');
        $('#purpose_id').val('')
        $('#action_type').val('add')
        $('#DonationPurpose')[0].reset();
        removeValidationDesign()
    }
    $(document).ready(function() {

        // Define the fields to validate
        var fieldsToValidate = [{
                selector: '#purpose_name',
                errorSpan: '#purpose_name_error',
                message: 'Donation Purpose Name is required.'
            },
            {
                selector: '#remark',
                errorSpan: '#remark_error',
                message: 'Remark is required.'
            }
        ];

        // Attach input event listener to each field to remove validation class and error message
        fieldsToValidate.forEach(function(field) {
            $(field.selector).on('input', function() {
                $(this).removeClass('is-invalid');
                $(field.errorSpan).text('');
            });
        });

        $('#StoreDonationPurposeBtn').click(function(e) {
            e.preventDefault(); // Prevent default form submission behavior

            // Reset previous validation
            $('.is-invalid').removeClass('is-invalid');
            fieldsToValidate.forEach(function(field) {
                $(field.errorSpan).text('');
            });

            // Perform validation for each field
            var isValid = true;
            fieldsToValidate.forEach(function(field) {
                var value = $(field.selector).val().trim();
                if (!value) {
                    $(field.selector).addClass('is-invalid');
                    $(field.errorSpan).text(field.message);
                    isValid = false;
                }
            });

            if (!isValid) {
                return; // Stop the form submission if validation fails
            }

            // Disable the submit button and show loading state
            $("#StoreDonationPurposeBtn").prop("disabled", true);
            $("#StoreDonationPurposeText").addClass("d-none");
            $("#StoreDonationPurposeLoader").removeClass("d-none");

            // Create a FormData object from the form
            var formData = new FormData($('#DonationPurpose')[0]);

            $.ajax({
                type: "POST",
                url: "actions/donation_purpose/add_donation_purpose.php", // Adjust the path to your PHP file
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Parse the JSON response
                    var jsonResponse = JSON.parse(response);

                    // Enable the submit button and hide loading state
                    $("#StoreDonationPurposeBtn").prop("disabled", false);
                    $("#StoreDonationPurposeLoader").addClass("d-none");
                    $("#StoreDonationPurposeText").removeClass("d-none");

                    if (jsonResponse.status === "success") {
                        // Reset the form
                        $('#DonationPurpose')[0].reset();

                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: jsonResponse.message,
                        });

                        setTimeout(() => {
                            window.location.href = "donation_purpose.php";
                        }, 500);
                    } else {
                        // Show error alert
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: jsonResponse.message,
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: " + textStatus, errorThrown);

                    // Enable the submit button and hide loading state
                    $("#StoreDonationPurposeBtn").prop("disabled", false);
                    $("#StoreDonationPurposeLoader").addClass("d-none");
                    $("#StoreDonationPurposeText").removeClass("d-none");

                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "An error occurred while adding the member.",
                    });
                },
            });
        });

        $('body').on('click', '.editPurpose', function(e) {

            var purposeId = $(this).data('id_for_edit');

            // Fetch the existing data for the selected purpose (use AJAX or other methods)
            $.ajax({
                type: "POST",
                url: "actions/donation_purpose/get_donation_purpose.php", // Adjust the path to your PHP file
                data: {
                    id: purposeId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === "success") {
                        var purpose = response.data;
                        $('#purpose_id').val(purpose.id);
                        $('#purpose_name').val(purpose.purpose_name);
                        $('#remark').val(purpose.remark);
                        $('#action_type').val('edit');
                        // Change modal title to Edit Donation Purpose
                        $('.modalTitleDynamic').text('Edit Donation Purpose');
                        // Show the modal
                        $('#DonationPurposeModal').modal('show');
                        removeValidationDesign();
                    } else {
                        // Show error alert
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: response.message,
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: " + textStatus, errorThrown);

                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "An error occurred while fetching the data.",
                    });
                },
            });
        });
    });
    $('body').on('change', '.status-dropdown', function(e) {
        var id = $(this).data('id');
        var newStatus = $(this).val();
        $.ajax({
            type: 'POST',
            url: 'actions/donation_purpose/update_donation_purpose_status.php',
            data: {
                id: id,
                status: newStatus
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message,
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating the status.',
                });
            }
        });
    });
    $('body').on('click', '.deletePurpose', function(e) {

        var purposeId = $(this).data('id_for_delete');

        // Show confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with the deletion
                $.ajax({
                    type: "POST",
                    url: "actions/donation_purpose/delete_donation_purpose.php", // Adjust the path to your PHP file
                    data: {
                        id: purposeId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire(
                                'Deleted!',
                                'Donation Purpose has been deleted.',
                                'success'
                            );
                            // Optionally refresh the page or remove the row from the table
                            setTimeout(() => {
                                location.reload(); // Refreshes the page
                            }, 1000);
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error!",
                                text: response.message,
                            });
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error: " + textStatus, errorThrown);
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "An error occurred while deleting the donation purpose.",
                        });
                    },
                });
            }
        });
    });


    // Handle the edit button click
</script>