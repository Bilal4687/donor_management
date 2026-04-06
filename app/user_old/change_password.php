<?php
$current_page = "Change Password";
// Set the current page title 
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <?= $current_page ?>
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">
                            <?= $current_page ?>
                        </li>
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
                    <div class="card curve-card">
                        <div class="card-header">
                            <span>Change Password</span>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="editadmin">
                                    <form id="ChangePasswordForm" class="custom-form quickForm">
                                        <div class="card-header">
                                            <h3 class="card-title text-center">
                                                <i class="fa-solid fa-tag"></i>
                                                <strong>Change Password:</strong>
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="old_password">Old Password</label>
                                                <input type="password" class="form-control" id="old_password" placeholder="Enter Old Password" name="old_password" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="new_password">New Password</label>
                                                <input type="password" class="form-control" id="new_password" placeholder="Enter New Password" name="new_password" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="confirm_new_password">Confirm New Password</label>
                                                <input type="password" class="form-control" id="confirm_new_password" placeholder="Enter New Password" name="confirm_new_password" required>
                                            </div>
                                            <div class="mt-4">
                                                <button type="submit" form="ChangePasswordForm" class="btn" style="background-color: #faaa3a;" id="ChangePasswordBtn">
                                                    <span id="ChangePasswordBtnText">Change Password</span>
                                                    <span id="ChangePasswordBtnLoader" class="d-none">
                                                        <i class="fas fa-spinner fa-spin"></i> Changing...
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php require('includes/footer.php'); ?>
<script>
    $(document).ready(function() {

        $("#ChangePasswordForm").validate({
            rules: {
                old_password: {
                    required: true,
                    minlength: 6,
                    digits: true, // Ensure the password consists only of digits
                    maxlength: 6,
                },
                new_password: {
                    required: true,
                    minlength: 6,
                    digits: true, // Ensure the password consists only of digits
                    maxlength: 6, // Ensure the password has exactly 6 digits
                },
                confirm_new_password: {
                    required: true,
                    minlength: 6,
                    digits: true, // Ensure the password consists only of digits
                    maxlength: 6, // Ensure the password has exactly 6 digits
                },

            },
            messages: {

                old_password: {
                    required: "Please provide a password",
                    minlength: "Your password must be at least 6 characters long",
                    digits: "Password must contain only digits",
                    maxlength: "Password must be exactly 6 digits long",
                },
                new_password: {
                    required: "Please provide a password",
                    minlength: "Your password must be at least 6 characters long",
                    digits: "Password must contain only digits",
                    maxlength: "Password must be exactly 6 digits long",
                },
                confirm_new_password: {
                    required: "Please provide a password",
                    minlength: "Your password must be at least 6 characters long",
                    digits: "Password must contain only digits",
                    maxlength: "Password must be exactly 6 digits long",
                },

            },
            errorElement: "span",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback");
                element.closest(".form-group").append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form) {

                // Disable the submit button and show loading state
                $('#ChangePasswordBtn').prop('disabled', true);
                $('#ChangePasswordText').addClass('d-none');
                $('#ChangePasswordLoader').removeClass('d-none');

                var formData = new FormData(form);
                $.ajax({
                    type: "POST",
                    url: "actions/settings/change_password.php",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);

                        // Enable the submit button and hide loading state
                        $('#ChangePasswordBtn').prop('disabled', false);
                        $('#ChangePasswordLoader').addClass('d-none');
                        $('#ChangePasswordText').removeClass('d-none');

                        // Handle the response
                        if (response === "success") {
                            // Reset the form
                            form.reset();
                            // Show success alert
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Password changed successfully!',
                            });
                            setTimeout(() => {
                                window.location.href = "index.php";
                            }, 500);
                        } else if (response === "password_mismatch") {
                            // Show error alert for password mismatch
                            Swal.fire({
                                icon: 'warning',
                                title: 'Password Mismatch!',
                                text: 'The new password and confirm password do not match.',
                            });
                        } else if (response === "incorrect_old_password") {
                            // Show error alert for incorrect old password
                            Swal.fire({
                                icon: 'error',
                                title: 'Incorrect Old Password!',
                                text: 'Please provide the correct old password.',
                            });
                        } else {
                            // Show error alert for other errors
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'An error occurred while changing the password.',
                            });
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error: " + textStatus, errorThrown);

                        // Enable the submit button and hide loading state
                        $('#ChangePasswordBtn').prop('disabled', false);
                        $('#ChangePasswordLoader').addClass('d-none');
                        $('#ChangePasswordText').removeClass('d-none');

                        // Show error alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while changing the password.',
                        });
                    }
                });

            }
        });
    });
</script>