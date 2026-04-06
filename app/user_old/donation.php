<?php $current_page = "Donation Management List"; // Set the current page title
require('includes/header.php');

$sql = "SELECT d.*, dn.name AS donor_name, dn.primary_contact_no, dn.email, dn.address, dp.purpose_name 
    FROM donations d
    JOIN donors dn ON d.donor_id = dn.id
    JOIN donations__purposes dp ON d.donation_purpose_id = dp.id;"; // Adjust the status as needed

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
                                        <span>Donation</span>
                                        <button type="button" data-toggle="modal" data-target=".donation_entry_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                            Donation Entry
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
                                        <th>Donation Date</th>
                                        <th>Donor Name</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Donation Purpose</th>
                                        <th>Remark</th>
                                        <th>Amount</th>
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
                                            echo "<td>" . date('d - F - Y', strtotime($row['donation_date'])) . "</td>";

                                            echo "<td>" . htmlspecialchars($row['donor_name']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['primary_contact_no']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['purpose_name']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['remark']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                                            echo "<td class='text-center'>
                                            <button data-toggle='modal' data-target='.donation_entry_modal' data-id_for_edit='" . $row['id'] . "' class='btn btn-primary btn-sm editDonation' onclick=\"removeValidationDesign()\">
                                                <i class='fa fa-pencil'></i>
                                            </button>
                                            <button data-id_for_delete='" . $row['id'] . "' class='btn btn-danger btn-sm deleteDonation'>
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
<?php require('modal/donation_entry_modal.php') ?>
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

    $(document).ready(function() {
        $('#donor_id').select2({
            placeholder: "Select Donor Name",
            dropdownParent: $('.donation_entry_modal')
        });
        $('#donation_purpose_id').select2({
            placeholder: "Select Donation Purpose",
            dropdownParent: $('.donation_entry_modal')
        });

    });

    function clearFormFields() {
        $('.modalTitleDynamic').text('Add Donation');
        $('#donation_id').val('')
        $('#action_type').val('add')
        $('#donationStore')[0].reset();
        $('#donor_id').val('').trigger('change');
        $('#donation_purpose_id').val('').trigger('change');
        removeValidationDesign();
    }
    $(document).ready(function() {

        // Initialize Select2 for donor_id and donation_purpose_id
        $('#donor_id').select2({
            placeholder: "Select Donor Name",
            dropdownParent: $('.donation_entry_modal')
        });

        $('#donation_purpose_id').select2({
            placeholder: "Select Donation Purpose",
            dropdownParent: $('.donation_entry_modal')
        });

        // Setup form validation
        $('#donationStore').validate({
            errorClass: "is-invalid", // Use Bootstrap's is-invalid class for error styling
            errorElement: "div", // Error elements should be styled as divs
            rules: {
                donor_id: {
                    required: true
                },
                donation_purpose_id: {
                    required: true
                },
                reference_no: {
                    required: true
                },
                receipt_no: {
                    required: true
                },
                donation_date: {
                    required: true
                },
                payment_method: {
                    required: true
                },
                amount: {
                    required: true
                },
                remark: {
                    required: true
                }
            },
            messages: {
                donor_id: {
                    required: "<span class='text-danger'>Select a donor is required.</span>"
                },
                donation_purpose_id: {
                    required: "<span class='text-danger'>Select a donation purpose is required.</span>"
                },
                reference_no: {
                    required: "<span class='text-danger'>Reference No is required.</span>"
                },
                receipt_no: {
                    required: "<span class='text-danger'>Receipt No is required.</span>"
                },
                donation_date: {
                    required: "<span class='text-danger'>Select a donation date is required.</span>"
                },
                payment_method: {
                    required: "<span class='text-danger'>Select a payment method is required.</span>"
                },
                amount: {
                    required: "<span class='text-danger'>Amount is required.</span>"
                },
                remark: {
                    required: "<span class='text-danger'>Remark is required.</span>"
                }
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2-container'));
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass(errorClass).removeClass(validClass);
                if ($(element).hasClass("select2-hidden-accessible")) {
                    $(element).next('.select2-container').addClass(errorClass);
                }
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass(errorClass).addClass(validClass);
                if ($(element).hasClass("select2-hidden-accessible")) {
                    $(element).next('.select2-container').removeClass(errorClass);
                }
            },
            submitHandler: function(form) {
                // Disable the submit button and show loading state
                $("#DonationEntryBtn").prop("disabled", true);
                $("#DonationEntryText").addClass("d-none");
                $("#DonationEntryLoader").removeClass("d-none");
                // Create a FormData object from the form
                var formData = new FormData(form);

                $.ajax({
                    type: "POST",
                    url: "actions/donation/add_donation.php",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        var jsonResponse = JSON.parse(response);
                        // Enable the submit button and hide loading state
                        $("#DonationEntryBtn").prop("disabled", false);
                        $("#DonationEntryLoader").addClass("d-none");
                        $("#DonationEntryText").removeClass("d-none");

                        if (jsonResponse.status === "success") {
                            $('#donationStore')[0].reset();
                            Swal.fire({
                                icon: "success",
                                title: "Success!",
                                text: jsonResponse.message,
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1000);
                        } else {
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
                        $("#DonationEntryBtn").prop("disabled", false);
                        $("#DonationEntryLoader").addClass("d-none");
                        $("#DonationEntryText").removeClass("d-none");

                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "An error occurred while saving the donation.",
                        });
                    }
                });

            }
        });

        // Handle form submission
        $('body').on('click', '#DonationEntryBtn', function(e) {
            e.preventDefault(); // Prevent default button action
            $('#donationStore').submit(); // Manually trigger form submission with validation
        });
    });


    $('body').on('click', '.editDonation', function(e) {

        var donationId = $(this).data('id_for_edit');

        // Fetch the existing data for the selected donation
        $.ajax({
            type: "POST",
            url: "actions/donation/get_donation.php", // Adjust the path to your PHP file
            data: {
                id: donationId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === "success") {
                    var donation = response.data;
                    console.log('donation.donation_date', donation.donation_date);
                    // Format the date for the input field
                    var formattedDate = new Date(donation.donation_date);
                    var year = formattedDate.getFullYear();
                    var month = ('0' + (formattedDate.getMonth() + 1)).slice(-2); // Adding 1 because getMonth() returns 0-based index
                    var day = ('0' + formattedDate.getDate()).slice(-2);
                    var formattedDateString = `${year}-${month}-${day}`;
                    console.log('formattedDateString', formattedDateString);
                    // Set the selected donor_id
                    $('#donor_id').val(donation.donor_id).trigger('change');

                    // Set the selected donation_purpose_id
                    $('#donation_purpose_id').val(donation.donation_purpose_id).trigger('change');


                    $('#donation_id').val(donation.id);
                    $('#reference_no').val(donation.reference_no);
                    $('#receipt_no').val(donation.receipt_no);
                    $('#donation_date').val(formattedDateString); // Set formatted date
                    $('#payment_method').val(donation.payment_method);
                    $('#amount').val(donation.amount);
                    $('#remark').val(donation.remark);
                    $('#action_type').val('edit');

                    // Change modal title to Edit Donation
                    $('.modalTitleDynamic').text('Edit Donation');

                    // Show the modal   

                    $('#DonationPurposeModal').modal('show');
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
    $('body').on('click', '.deleteDonation', function(e) {

        var donationId = $(this).data('id_for_delete');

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
                    url: "actions/donation/delete_donation.php", // Adjust the path to your PHP file
                    data: {
                        id: donationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire(
                                'Deleted!',
                                'Donation has been deleted.',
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