<?php $current_page = "User Management List"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM users"; // Adjust the status as needed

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
                                        <span>Users</span>
                                        <button type="button" data-toggle="modal" data-target=".user_modal" class="btn btn-sm float-right" style="background-color: #faaa3a" onclick="clearFormFields()">
                                            Add User
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-bordered table-hover nowrap" id="example2">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact No</th>
                                        <th>Account Type</th>
                                        <th>Account Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $count = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $count++ . "</td>";
                                            echo "<td>" . $row['user_full_name'] . "</td>";

                                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['contact_no_1']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['user_type']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                                            echo "<td class='text-center'>
                                                    <button data-toggle='modal' data-target='.user_modal' data-id_for_edit='" . $row['user_id'] . "' class='btn btn-primary btn-sm editUser' onclick=\"removeValidationDesign()\">
                                                        <i class='fa fa-pencil'></i>
                                                    </button>
                                                    <button data-id_for_delete='" . $row['user_id'] . "' class='btn btn-danger btn-sm deleteUser'>
                                                        <i class='fa fa-trash'></i>
                                                    </button>
                                                </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='9'>No records found</td></tr>";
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
<?php require('modal/user_modal.php') ?>

<script>
    function removeValidationDesign() {
        // Remove is-invalid class from all form inputs
        document.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });

        // Clear all error messages
        document.querySelectorAll('.text-danger').forEach(element => {
            element.textContent = '';
        });
    }

    function clearFormFields() {
        // Change modal title to Edit Donation Purpose
        $('.modalTitleDynamic').text('Add User');
        $('#user_id').val('')
        $('#action_type').val('add')
        $('#UserStore')[0].reset();
        removeValidationDesign()
    }
    $(document).ready(function() {

        // Define the fields to validate
        var fieldsToValidate = [{
                selector: '#user_full_name',
                errorSpan: '#user_full_name_error',
                message: 'User Full Name is required.'
            },
            {
                selector: '#contact_no_1',
                errorSpan: '#contact_no_1_error',
                message: 'Contact Number is required.'
            },
            {
                selector: '#email',
                errorSpan: '#email_error',
                message: 'Email is required.'
            },
            {
                selector: '#status',
                errorSpan: '#status_error',
                message: 'Status is required.'
            },
            {
                selector: '#user_type',
                errorSpan: '#user_type_error',
                message: 'User Type is required.'
            }
        ];

        // Attach input event listener to each field to remove validation class and error message
        fieldsToValidate.forEach(function(field) {
            $(field.selector).on('input', function() {
                $(this).removeClass('is-invalid');
                $(field.errorSpan).text('');
            });
        });

        $('#UserBtn').click(function(e) {
            e.preventDefault(); // Prevent default form submission behavior

            // Reset previous validation
            $('.is-invalid').removeClass('is-invalid');
            fieldsToValidate.forEach(function(field) {
                $(field.errorSpan).text('');
            });

            // Perform validation for each field
            var isValid = true;
            fieldsToValidate.forEach(function(field) {
                var value = $(field.selector).val();
                if (!value) {
                    $(field.selector).addClass('is-invalid');
                    $(field.errorSpan).text(field.message);
                    isValid = false;
                }
            });

            // Custom validation for contact numbers
            var contactFields = [{
                    selector: '#contact_no_1',
                    errorSpan: '#contact_no_1_error',
                    message: 'Contact Number must be 10 digits.'
                },
                {
                    selector: '#contact_no_2',
                    errorSpan: '#contact_no_2_error',
                    message: 'Contact Number must be 10 digits.'
                },
                {
                    selector: '#contact_no_3',
                    errorSpan: '#contact_no_3_error',
                    message: 'Contact Number must be 10 digits.'
                }
            ];

            contactFields.forEach(function(field) {
                var value = $(field.selector).val();
                if (value && value.length !== 10) {
                    $(field.selector).addClass('is-invalid');
                    $(field.errorSpan).text(field.message);
                    isValid = false;
                }
            });

            if (!isValid) {
                return; // Stop the form submission if validation fails
            }

            // Disable the submit button and show loading state
            $("#UserBtnBtn").prop("disabled", true);
            $("#UserBtnText").addClass("d-none");
            $("#UserBtnLoader").removeClass("d-none");

            // Create a FormData object from the form
            var formData = new FormData($('#UserStore')[0]);

            $.ajax({
                type: "POST",
                url: "actions/user/add_user.php", // Adjust the path to your PHP file
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Parse the JSON response
                    var jsonResponse = JSON.parse(response);

                    // Enable the submit button and hide loading state
                    $("#UserBtnBtn").prop("disabled", false);
                    $("#UserBtnLoader").addClass("d-none");
                    $("#UserBtnText").removeClass("d-none");

                    if (jsonResponse.status === "success") {
                        // Reset the form
                        $('#UserStore')[0].reset();

                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: jsonResponse.message,
                        });

                        setTimeout(() => {
                            window.location.href = "users.php";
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
                    $("#UserBtnBtn").prop("disabled", false);
                    $("#UserBtnLoader").addClass("d-none");
                    $("#UserBtnText").removeClass("d-none");

                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "An error occurred while adding the member.",
                    });
                },
            });
        });
    });

    $('body').on('click', '.editUser', function(e) {

        var userId = $(this).data('id_for_edit');

        // Fetch the existing data for the selected donation
        $.ajax({
            type: "POST",
            url: "actions/user/get_user.php", // Adjust the path to your PHP file
            data: {
                id: userId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === "success") {

                    // Populate the form fields with the fetched data
                    $('#user_id').val(response.data.user_id);
                    $('#user_full_name').val(response.data.user_full_name);
                    $('#contact_no_1').val(response.data.contact_no_1);
                    $('#contact_no_2').val(response.data.contact_no_2);
                    $('#contact_no_3').val(response.data.contact_no_3);
                    $('#nature_of_work').val(response.data.nature_of_work);
                    $('#email').val(response.data.email);
                    $('#user_type').val(response.data.user_type);
                    $('#status').val(response.data.status);

                    $('#action_type').val('edit');
                    // Change modal title to Edit Donation
                    $('.modalTitleDynamic').text('Edit User');

                    // Show the modal
                    $('#UserModal').modal('show');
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
    $('body').on('click', '.deleteUser', function(e) {

        var userId = $(this).data('id_for_delete');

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
                    url: "actions/user/delete_user.php", // Adjust the path to your PHP file
                    data: {
                        id: userId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire(
                                'Deleted!',
                                'User has been deleted.',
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
</script>