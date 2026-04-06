<?php $current_page = "Member Details"; // Set the current page title
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$sql = "SELECT members.member_type, members.id, members.name, members.address, states.name AS state_name, cities.city AS city_name, members.pincode, members.primary_contact_no, members.alternate_contact_no, members.date_of_birth, members.marriage_date, members.aadhar_no, members.pan_no, members.remark, members.status 
        FROM members
        LEFT JOIN cities ON members.city_id = cities.id
        LEFT JOIN states ON members.state_id = states.id";
$result = $conn->query($sql);

?>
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
                                <div class="col-md-1">
                                    <button type="button" data-toggle="modal" data-target=".member_entry_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                        Member Entry
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-bordered table-hover nowrap" id="example2">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Member Type</th>
                                        <th>Name</th>
                                        <th>Primary Contact No </th>
                                        <th>Alternate Contact No </th>
                                        <th>Address </th>
                                        <th>Pin Code</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Date Of Birth</th>
                                        <th>Aadhar Number</th>
                                        <th>Pan Number</th>
                                        <th>Remark</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {

                                            $id = $row['id'];
                                            $member_type = $row['member_type'];
                                            $member_name = $row['name'];
                                            $address = $row['address'];
                                            $state_name = $row['state_name'];
                                            $city_name = $row['city_name'];
                                            $pincode = $row['pincode'];
                                            $primary_contact_no = $row['primary_contact_no'];
                                            $alternate_contact_no = $row['alternate_contact_no'];
                                            $date_of_birth = $row['date_of_birth'];
                                            $aadhar_no = $row['aadhar_no'];
                                            $pan_no = $row['pan_no'];
                                            $remark = $row['remark'];
                                            $status = $row['status'];
                                    ?>
                                            <tr>
                                                <td><?php echo !empty($id) ? $id : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($member_type) ? $member_type : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($member_name) ? $member_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($primary_contact_no) ? $primary_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($alternate_contact_no) ? $alternate_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($address) ? $address : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($pincode) ? $pincode : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($city_name) ? $city_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($state_name) ? $state_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($date_of_birth) ? $date_of_birth : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($aadhar_no) ? $aadhar_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($pan_no) ? $pan_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo !empty($remark) ? $remark : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td>
                                                <select class="form-control form-control-sm status-dropdown w-100" data-id="<?php echo $id ?>">
                                                    <option value="Active" <?php echo $status == 'Active' ? 'selected' : '' ?>>Active</option>
                                                    <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                                </select>
                                                </td>
                                                <td>
                                                    <button data-toggle="modal" data-target=".member_edit_modal" data-id_for_edit="<?php echo $id ?>" class="btn btn-primary btn-sm editMember">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                    <button data-id_for_delete="<?php echo $id ?>" class="btn btn-danger btn-sm deleteMember">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='14'>No records found</td></tr>";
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php require('includes/footer.php'); ?>
<?php require('modal/member_entry_modal.php'); ?>
<?php require('modal/member_edit_modal.php'); ?>
<?php
// require ('ajax/insert_member_details.js'); 
?>
<script>
    $(document).ready(function() {

        $('#member_state').select2({
            placeholder: "Select State",
            dropdownParent: $('#member_entry_modal')
        });
        $('#member_city').select2({
            placeholder: "Select City",
            dropdownParent: $('#member_entry_modal')
        });
        $('#edit_member_state').select2({
            placeholder: "Select State",
            dropdownParent: $('#member_edit_modal')
        });
        $('#edit_member_city').select2({
            placeholder: "Select City",
            dropdownParent: $('#member_edit_modal')
        });


        // Function to clear form fields
        function clearFormFields() {
            $('.modal-title').text('Member Entry');
            $('#addMember')[0].reset();
            $('#member_state').val('');
            $('#member_city').empty().append('<option value="">Select City</option>');
        }


        // Handle state change (if applicable)
        $('#member_state').change(function() {
            var state_id = $(this).val();
            // AJAX request to fetch cities based on selected state
            $.ajax({
                url: 'actions/members/get_cities.php',
                type: 'POST',
                data: {
                    state_id: state_id
                },
                dataType: 'json',
                success: function(response) {
                    $('#member_city').empty().append('<option value="">Select City</option>');
                    $.each(response, function(index, city) {
                        $('#member_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                }
            });
        });

        // Define the fields to validate
        var fieldsToValidate = [{
                selector: '#member_name',
                errorSpan: '#member_name_error',
                message: 'Full Name is required.'
            },
            {
                selector: '#member_primary_contact_no',
                errorSpan: '#member_primary_contact_no_error',
                message: 'Primary Contact Number is required.'
            },
            {
                selector: '#member_dob',
                errorSpan: '#member_dob_error',
                message: 'Date of Birth is required.'
            },
            {
                selector: '#member_address_line_1',
                errorSpan: '#member_address_line_1_error',
                message: 'Address Line 1 is required.'
            },
            {
                selector: '#member_pan_no',
                errorSpan: '#member_pan_no_error',
                message: 'Pan no is required.'
            },
            {
                selector: '#member_aadhar_no',
                errorSpan: '#member_aadhar_no_error',
                message: 'Aadhar no is required.'
            }
        ];

        // Attach input event listener to each field to remove validation class and error message
        fieldsToValidate.forEach(function(field) {
            $(field.selector).on('input', function() {
                $(this).removeClass('is-invalid');
                $(field.errorSpan).text('');
            });
        });

        // Handle form submission
        $('#StoreMemberBtn').click(function(event) {
            event.preventDefault();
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
                // Show error message using SweetAlert or alert()
                // alert('Please fill in all required fields.');
                return; // Stop the form submission if validation fails
            }

            // Disable the submit button and show loading state
            $("#StoreMemberBtn").prop("disabled", true);
            $("#StoreMemberText").addClass("d-none");
            $("#StoreMemberLoader").removeClass("d-none");

            // Create a FormData object from the form
            var formData = new FormData($('#addMember')[0]);

            // AJAX request to insert member details
            $.ajax({
                type: "POST",
                url: "actions/members/insert_member_details.php", // Adjust the path to your PHP file
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log("AJAX Response:", response); // Log the response for debugging

                    // Enable the submit button and hide loading state
                    $("#StoreMemberBtn").prop("disabled", false);
                    $("#StoreMemberLoader").addClass("d-none");
                    $("#StoreMemberText").removeClass("d-none");

                    // Handle the server response
                    if (response.status === "success") {
                        // Reset the form
                        $('#addMember')[0].reset();

                        // Show success alert
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message
                        })
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                        // .then(function () {
                        //     // Close the modal after SweetAlert OK button is clicked
                        //     $('#member_entry_modal').modal('hide'); // Replace 'yourModalId' with your actual modal ID
                        // });
                    } else {
                        // Show error alert
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: response.message
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", textStatus, errorThrown);

                    // Enable the submit button and hide loading state
                    $("#StoreMemberBtn").prop("disabled", false);
                    $("#StoreMemberLoader").addClass("d-none");
                    $("#StoreMemberText").removeClass("d-none");

                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "AJAX Error!",
                        text: "An error occurred while adding the member."
                    });
                }
            });
        });



        $('body').on('change', '.status-dropdown', function(e) {
            var id = $(this).data('id');
            var newStatus = $(this).val();
            $.ajax({
                type: 'POST',
                url: 'actions/members/update_member_status.php',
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

        // Handle state change (if applicable)
        $('#member_state').change(function() {
            var state_id = $(this).val();

            // AJAX request to fetch cities based on selected state
            $.ajax({
                url: 'actions/members/get_cities.php',
                type: 'POST',
                data: {
                    state_id: state_id
                },
                dataType: 'json',
                success: function(response) {
                    // Clear existing options
                    $('#member_city').empty();

                    // Add default option
                    $('#member_city').append('<option value="">Select City</option>');

                    // Add fetched cities to dropdown
                    $.each(response, function(index, city) {
                        $('#member_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                }
            });
        });
    });

    $('body').on('click', '.deleteMember', function(e) {

        var memberId = $(this).data('id_for_delete');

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
                    url: "actions/members/delete_members.php", // Adjust the path to your PHP file
                    data: {
                        id: memberId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire(
                                'Deleted!',
                                'Member has been deleted.',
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
                            text: "An error occurred while deleting the member.",
                        });
                    },
                });
            }
        });
    });

    function fetchMemberDetails(editmemberId) {
        $.ajax({
            type: 'POST',
            url: 'actions/members/get_member_details.php',
            data: {
                id: editmemberId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var member = response.data;
                    
                    $('#edit_member_state').val(member.state_id).trigger('change'); // Set selected state
                    $('#edit_member_city').val(member.city_id).trigger('change'); // Set selected city
                    // Populate form fields with member details
                    $('#edit_member_id').val(member.id);
                    $('#edit_member_type').val(member.member_type);
                    $('#edit_member_name').val(member.name);
                    $('#edit_member_primary_contact_no').val(member.primary_contact_no);
                    $('#edit_member_alternate_contact_no').val(member.alternate_contact_no);
                    $('#edit_member_dob').val(member.date_of_birth);
                    $('#edit_member_marriage_date').val(member.marriage_date);

                    
                    $('#edit_member_address_line_1').val(member.address);
                    $('#edit_member_pincode').val(member.pincode);
                    $('#edit_member_aadhar_no').val(member.aadhar_no);
                    $('#edit_member_pan_no').val(member.pan_no);
                    $('#edit_member_remark').val(member.remark);
                    $('#edit_member_status').val(member.status);
                    $('#edit_member_state').val(member.state_id); // Set selected state

                    // Populate cities dropdown initially based on member's state
                    fetchCitiesForMember(member.state_id, member.city_id);

                    // Handle state change for city dropdown dynamically
                    $('#edit_member_state').change(function() {
                        var state_id = $(this).val();
                        fetchCitiesForMember(state_id);
                    });

                } else {
                    alert('Failed to fetch member details');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('AJAX Error: Failed to fetch member details');
            }
        });
    }

    function fetchCitiesForMember(state_id, selected_city_id) {
        // AJAX request to fetch cities based on selected state
        $.ajax({
            url: 'actions/members/get_cities.php',
            type: 'POST',
            data: {
                state_id: state_id
            },
            dataType: 'json',
            success: function(cityResponse) {
                // Populate cities dropdown
                $('#edit_member_city').empty(); // Clear existing options
                $.each(cityResponse, function(index, city) {
                    $('#edit_member_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                });
                if (selected_city_id) {
                    $('#edit_member_city').val(selected_city_id); // Set selected city based on member data
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching cities:', error);
            }
        });
    }

    // Event listener when the modal is shown
    $('#member_edit_modal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var editmemberId = button.data('id_for_edit'); // Extract member ID from data-id_for_edit attribute
        fetchMemberDetails(editmemberId); // Fetch and populate member details
    });

    $('#UpdateMemberBtn').click(function(e) {
        e.preventDefault(); // Prevent default form submission

        // Serialize form data
        var formData = $('#editMemberForm').serialize();

        // AJAX request to update member details
        $.ajax({
            type: 'POST',
            url: 'actions/members/update_member_details.php', // Adjust the path to your PHP file
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log(response);
                if (response.success) {
                    // Handle success message or actions
                    Swal.fire(
                        'Updated!',
                        'Member details have been updated.',
                        'success'
                    ).then(function() {
                        $('#member_edit_modal').modal('hide'); // Hide the modal after successful update
                        location.reload(); // Reload the page or update the member details view
                    });
                } else {
                    // Handle failure scenario
                    Swal.fire({
                        icon: 'error',
                        title: 'Error1!',
                        text: response.message || 'Failed to update member details.',
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error2!',
                    text: 'An error occurred while updating member details.',
                });
            }
        });
    });
</script>