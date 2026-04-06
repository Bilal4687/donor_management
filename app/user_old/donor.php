<?php $current_page = "Donor Details"; // Set the current page title
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$sql = "SELECT 
    donors.name_title,
    donors.id, 
    donors.reference_by, 
    donors.name, 
    donors.address, 
    states.name AS state_name, 
    cities.city AS city_name, 
    donors.pin_code, 
    donors.primary_contact_no, 
    donors.alternate_contact_no, 
    donors.email, 
    donors.aadhar_no, 
    donors.pan_no, 
    donors.nature_of_involvement, 
    donors.remark, 
    donors.date_of_birth, 
    donors.place_of_birth, 
    donors.marital_status, 
    donors.marriage_date, 
    donors.name_of_the_spouse, 
    donors.no_of_childrens, 
    donors.language_spoken, 
    donors.education, 
    donors.hobbies, 
    donors.occupation, 
    donors.name_of_the_employer, 
    donors.name_of_the_business, 
    donors.business_contact_no, 
    donors.business_address, 
    donors.other_ngo_involvement, 
    states.id AS state_id, 
    cities.id AS city_id, 
    donors.created_at, 
    donors.updated_at, 
    donors.created_by,
    members.name AS reference_name
FROM 
    donors
LEFT JOIN 
    cities ON donors.city_id = cities.id
LEFT JOIN 
    states ON donors.state_id = states.id
LEFT JOIN 
    members ON donors.reference_by = members.id";
$result = $conn->query($sql);

?>
<style>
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
                                    <button type="button" data-toggle="modal" data-target=".donor_entry_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFields()">
                                        Add Donor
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
                                        <th>Name</th>
                                        <th>Primary Contact No </th>
                                        <th>Alternate Contact No </th>
                                        <th>Email</th>
                                        <th>Pin Code</th>
                                        <!-- <th>Address</th>
                                        <th>State</th>
                                        <th>City</th> -->
                                        <!-- <th>Referance by</th>
                                        <th>Date Of Birth</th>
                                        <th>Aadhar Number</th>
                                        <th>pan Number</th>
                                        <th>Remark</th> -->
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            $id = $row['id'];
                                            $name = $row['name_title'] . ' ' . $row['name'];
                                            $address = explode(' ', $row['address'], 2);
                                            $address1 = isset($address[0]) ? $address[0] : 'NA';
                                            $state_name = $row['state_name'];
                                            $city_name = $row['city_name'];
                                            $pincode = $row['pin_code'];
                                            $primary_contact_no = $row['primary_contact_no'];
                                            $alternate_contact_no = $row['alternate_contact_no'];
                                            $email = $row['email'];
                                            // $reference_name = $row['reference_by'];
                                            // $date_of_birth = $row['date_of_birth'];
                                            // $aadhar_no = $row['aadhar_no']; // Make sure this field exists in your database
                                            // $pan_no = $row['pan_no']; // Make sure this field exists in your database
                                            // $remark = $row['remark'];
                                            // $id = $row['id'];
                                            // $donor_name = $row['name'];
                                            // $address = explode('|', $row['address'], 2);
                                            // $address1 = isset($address[0]) ? $address[0] : 'NA';
                                            // $address2 = isset($address[1]) ? $address[1] : 'NA';
                                            // $state_name = $row['state_name'];
                                            // $city_name = $row['city_name'];
                                            // $pincode = $row['pin_code'];
                                            // $email = $row['email'];
                                            // $nature_of_involvement = $row['nature_of_involvement'];
                                            // $primary_contact_no = $row['primary_contact_no'];
                                            // $alternate_contact_no = $row['alternate_contact_no'];
                                            // $date_of_birth = $row['date_of_birth'];
                                            // $place_of_birth = $row['place_of_birth'];
                                            // $marital_status = $row['marital_status'];
                                            // $marriage_date = $row['marriage_date'];
                                            // $name_of_the_spouse = $row['name_of_the_spouse'];
                                            // $no_of_childrens = $row['no_of_childrens'];
                                            // $language_spoken = $row['language_spoken'];
                                            // $education = $row['education'];
                                            // $hobbies = $row['hobbies'];
                                            // $occupation = $row['occupation'];
                                            // $name_of_the_employer = $row['name_of_the_employer'];
                                            // $name_of_the_business = $row['name_of_the_business'];
                                            // $business_contact_no = $row['business_contact_no'];
                                            // $business_address = $row['business_address'];
                                            // $other_ngo_involvement = $row['other_ngo_involvement'];
                                            // $remark = $row['remark'];
                                            // $created_at = $row['created_at'];
                                            // $updated_at = $row['updated_at'];
                                            // $created_by = $row['created_by'];
                                            // $reference_name = $row['reference_name'];
                                    ?>
                                            <tr>
                                                <td><?php echo isset($id) ? $id : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($name) ? $name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($primary_contact_no) ? $primary_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($alternate_contact_no) ? $alternate_contact_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($email) ? $email : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($pincode) ? $pincode : '<span class="text-danger">N/A</span>'; ?></td>
                                                <!-- <td><?php echo isset($address1) ? $address1 : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($state_name) ? $state_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($city_name) ? $city_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($reference_name) ? $reference_name : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($date_of_birth) ? $date_of_birth : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($aadhar_no) ? $aadhar_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($pan_no) ? $pan_no : '<span class="text-danger">N/A</span>'; ?></td>
                                                <td><?php echo isset($remark) ? $remark : '<span class="text-danger">N/A</span>'; ?></td> -->

                                                <td>
                                                    <button data-toggle="modal" data-target=".donor_detail_modal" data-id_for_show_detail="<?php echo $id ?>" class="btn btn-info btn-sm displayDonor">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button data-toggle="modal" data-target=".donor_edit_modal" data-id_for_edit="<?php echo $id ?>" class="btn btn-primary btn-sm editDonorBtn">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>

                                                    <button data-id_for_delete="<?php echo $id ?>" class="btn btn-danger btn-sm deleteDonor">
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
<?php require('modal/donor_entry_modal.php'); ?>
<?php require('modal/donor_edit_modal.php'); ?>
<?php require('modal/donor_detail_modal.php'); ?>
<?php
// require ('ajax/insert_donor_details.js'); 
?>
<script>
    $(document).ready(function() {
        // $('#donor_city').select2({
        //     placeholder: "Select City",
        //     dropdownParent: $('#donor_entry_modal')
        // });
        // $('#edit_donor_city').select2({
        //     placeholder: "Select City",
        //     dropdownParent: $('#edit_donor_edit_modal')
        // });
        // $('#donor_reference').select2({
        //     placeholder: "Select Donor Name",
        //     dropdownParent: $('#donor_entry_modal')
        // });
        // $('#edit_donor_state').select2({
        //     placeholder: "Select State",
        //     dropdownParent: $('#edit_donor_edit_modal')
        // });
        // $('#donor_state').select2({
        //     placeholder: "Select State",
        //     dropdownParent: $('.donor_entry_modal')
        // });
    });
    $(document).ready(function() {
        // Function to clear form fields
        function clearFormFields() {
            $('.modal-title').text('Donor Entry');
            $('#addDonor')[0].reset();
            $('#donor_state').val('');
            $('#donor_city').empty().append('<option value="">Select City</option>');
        }

        // Handle state change (if applicable)
        $('#donor_state').change(function() {
            var state_id = $(this).val();
            // AJAX request to fetch cities based on selected state
            $.ajax({
                url: 'actions/donors/get_cities.php',
                type: 'POST',
                data: {
                    state_id: state_id
                },
                dataType: 'json',
                success: function(response) {
                    $('#donor_city').empty().append('<option value="">Select City</option>');
                    $.each(response, function(index, city) {
                        $('#donor_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                }
            });
        });

        // Define the fields to validate
        var fieldsToValidate = [{
                selector: '#donor_first_name',
                errorSpan: '#donor_first_name_error',
                message: 'First Name is required.'
            },
            {
                selector: '#donor_last_name',
                errorSpan: '#donor_last_name_error',
                message: 'Last Name is required.'
            },
            {
                selector: '#donor_primary_contact_no',
                errorSpan: '#donor_primary_contact_no_error',
                message: 'Primary Contact Number is required.'
            },
            // {
            //     selector: '#donor_date_of_birth',
            //     errorSpan: '#donor_date_of_birth_error',
            //     message: 'Date of Birth is required.'
            // },
            {
                selector: '#donor_address_line_1',
                errorSpan: '#donor_address_line_1_error',
                message: 'Address is required.'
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
        $('#StoreDonorBtn').click(function(event) {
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
                // Show error message using SweetAlert
                Swal.fire({
                    icon: "error",
                    title: "Validation Error",
                    text: "Please fill in all required fields."
                });
                return; // Stop the form submission if validation fails
            }

            // Disable the submit button and show loading state
            $("#StoreDonorBtn").prop("disabled", true);
            $("#StoreDonorText").addClass("d-none");
            $("#StoreDonorLoader").removeClass("d-none");

            // Create a FormData object from the form
            var formData = new FormData($('#addDonor')[0]);

            // AJAX request to insert Donor details
            $.ajax({
                type: "POST",
                url: "actions/donors/insert_donor_details.php", // Adjust the path to your PHP file
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log("AJAX Response:", response); // Log the response for debugging

                    // Enable the submit button and hide loading state
                    $("#StoreDonorBtn").prop("disabled", false);
                    $("#StoreDonorLoader").addClass("d-none");
                    $("#StoreDonorText").removeClass("d-none");

                    // Handle the server response
                    if (response.status === "success") {
                        // Reset the form
                        $('#addDonor')[0].reset();

                        // Show success alert
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message
                        });
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                        // .then(function () {
                        //     // Close the modal after SweetAlert OK button is clicked
                        //     $('#donor_entry_modal').modal('hide'); // Replace 'yourModalId' with your actual modal ID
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
                    $("#StoreDonorBtn").prop("disabled", false);
                    $("#StoreDonorLoader").addClass("d-none");
                    $("#StoreDonorText").removeClass("d-none");

                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "AJAX Error!",
                        text: "An error occurred while adding the donor."
                    });
                }
            });


        });

        // Handle Next button click
        $('#nextButton').click(function() {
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

            if (isValid) {
                // Show the detail information section
                $('#detailInformationSection').show();
            } else {
                // Hide the detail information section
                $('#detailInformationSection').hide();
            }
        });

        $('body').on('change', '.status-dropdown', function(e) {
            var id = $(this).data('id');
            var newStatus = $(this).val();
            $.ajax({
                type: 'POST',
                url: 'actions/donors/update_donor_status.php',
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
        $('#donor_state').change(function() {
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
                    $('#donor_city').empty();

                    // Add default option
                    $('#donor_city').append('<option value="">Select City</option>');

                    // Add fetched cities to dropdown
                    $.each(response, function(index, city) {
                        $('#donor_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                }
            });
        });
    });



    $('body').on('click', '.deleteDonor', function(e) {

        var donorId = $(this).data('id_for_delete');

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
                    url: "actions/donors/delete_donors.php", // Adjust the path to your PHP file
                    data: {
                        id: donorId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire(
                                'Deleted!',
                                'Donor has been deleted.',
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
                            text: "An error occurred while deleting the donor.",
                        });
                    },
                });
            }
        });
    });

    function fetchDonorDetails(donorId) {
        $.ajax({
            type: 'POST',
            url: 'actions/donors/get_donor_details.php',
            data: {
                id: donorId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var donor = response.data;

                    // Populate form fields with donor details
                    $('#edit_donor_id').val(donor.id);

                    // Split name based on |
                    var nameParts = donor.name.split(' ');

                    $('#edit_donor_first_name').val(nameParts[0] ? nameParts[0].trim() : '');
                    $('#edit_donor_middle_name').val(nameParts[1] ? nameParts[1].trim() : '');
                    $('#edit_donor_last_name').val(nameParts[2] ? nameParts[2].trim() : '');

                    // Set Select2 dropdown values and trigger change
                    $('#edit_donor_reference').val(donor.reference_by);
                    $('#edit_donor_state').val(donor.state_id).trigger('change'); // Set selected state
                    $('#edit_donor_city').val(donor.city_id).trigger('change'); // Set selected city
                    $('#edit_donor_remark').val(donor.remark);

                    $('#edit_donor_address_line_1').val(donor.address);
                    // Populate other fields
                    $('#edit_donor_pincode').val(donor.pin_code);
                    $('#edit_donor_email').val(donor.email);
                    $('#edit_donor_primary_contact_no').val(donor.primary_contact_no);
                    $('#edit_donor_alternate_contact_no').val(donor.alternate_contact_no);
                    $('#edit_donor_nature_of_involvement').val(donor.nature_of_involvement);
                    $('#edit_donor_occupation').val(donor.occupation);

                    $('#edit_donor_aadhar_no').val(donor.aadhar_no);
                    $('#edit_donor_pan_no').val(donor.pan_no);
                    $('#edit_donor_date_of_birth').val(donor.date_of_birth);
                    $('#edit_donor_place_of_birth').val(donor.place_of_birth);
                    $('#edit_donor_marital_status').val(donor.marital_status);
                    $('#edit_donor_marriage_date').val(donor.marriage_date);

                    // Split spouse and children information based on |
                    $('#edit_donor_spouse_name').val(donor.name_of_the_spouse ? donor.name_of_the_spouse.trim() : '');
                    $('#edit_donor_number_of_children').val(donor.no_of_childrens ? donor.no_of_childrens.trim() : '');

                    $('#edit_donor_language').val(donor.language_spoken ? donor.language_spoken.trim() : '');
                    $('#edit_title').val(donor.name_title ? donor.name_title.trim() : '');
                    $('#edit_donor_education').val(donor.education ? donor.education.trim() : '');
                    $('#edit_donor_hobbies').val(donor.hobbies ? donor.hobbies.trim() : '');

                    $('#edit_donor_name_of_employer').val(donor.name_of_the_employer ? donor.name_of_the_employer.trim() : '');
                    $('#edit_donor_business_name').val(donor.name_of_the_business ? donor.name_of_the_business.trim() : '');
                    $('#edit_donor_business_contact').val(donor.business_contact_no ? donor.business_contact_no.trim() : '');
                    $('#edit_donor_business_address').val(donor.business_address ? donor.business_address.trim() : '');
                    $('#edit_donor_other_ngo_involvements').val(donor.other_ngo_involvement ? donor.other_ngo_involvement.trim() : '');

                    // Populate cities dropdown initially based on donor's state
                    fetchCitiesForDonor(donor.state_id, donor.city_id);

                    // Handle state change for city dropdown dynamically
                    $('#edit_donor_state').change(function() {

                        var state_id = $(this).val();
                        fetchCitiesForDonor(state_id);
                    });

                } else {
                    alert('Failed to fetch donor details');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('AJAX Error: Failed to fetch donor details');
            }
        });
    }


    function fetchCitiesForDonor(state_id, selected_city_id) {
        $.ajax({
            url: 'actions/members/get_cities.php',
            type: 'POST',
            data: {
                state_id: state_id
            },
            dataType: 'json',
            success: function(cityResponse) {
                $('#edit_donor_city').empty(); // Clear existing options
                $.each(cityResponse, function(index, city) {
                    $('#edit_donor_city').append('<option value="' + city.id + '">' + city.name + '</option>');
                });
                if (selected_city_id) {
                    $('#edit_donor_city').val(selected_city_id); // Set selected city based on donor data
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching cities:', error);
            }
        });
    }




    // $('.editDonorBtn').click(function(e) {
    //     e.preventDefault();
    //     var donorId = $(this).data('id_for_edit'); // Extract donor ID from data-id_for_edit attribute
    //     console.log('donorId', donorId);

    //     fetchDonorDetails(donorId); // Fetch and populate donor details
    // });

    $('body').on('click', '.editDonorBtn', function(e) {

        var donorId = $(this).data('id_for_edit');

        $.ajax({
            type: 'POST',
            url: 'actions/donors/get_donor_details.php',
            data: {
                id: donorId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var donor = response.data;

                    // Populate form fields with donor details
                    $('#edit_donor_id').val(donor.id);

                    // Split name based on |
                    var nameParts = donor.name.split(' ');

                    $('#edit_donor_first_name').val(nameParts[0] ? nameParts[0].trim() : '');
                    $('#edit_donor_middle_name').val(nameParts[1] ? nameParts[1].trim() : '');
                    $('#edit_donor_last_name').val(nameParts[2] ? nameParts[2].trim() : '');

                    // Set Select2 dropdown values and trigger change
                    $('#edit_donor_reference').val(donor.reference_by);
                    $('#edit_donor_state').val(donor.state_id).trigger('change'); // Set selected state
                    $('#edit_donor_city').val(donor.city_id).trigger('change'); // Set selected city
                    $('#edit_donor_remark').val(donor.remark);

                    $('#edit_donor_address_line_1').val(donor.address);
                    // Populate other fields
                    $('#edit_donor_pincode').val(donor.pin_code);
                    $('#edit_donor_email').val(donor.email);
                    $('#edit_donor_primary_contact_no').val(donor.primary_contact_no);
                    $('#edit_donor_alternate_contact_no').val(donor.alternate_contact_no);
                    $('#edit_donor_nature_of_involvement').val(donor.nature_of_involvement);
                    $('#edit_donor_occupation').val(donor.occupation);

                    $('#edit_donor_aadhar_no').val(donor.aadhar_no);
                    $('#edit_donor_pan_no').val(donor.pan_no);
                    $('#edit_donor_date_of_birth').val(donor.date_of_birth);
                    $('#edit_donor_place_of_birth').val(donor.place_of_birth);
                    $('#edit_donor_marital_status').val(donor.marital_status);
                    $('#edit_donor_marriage_date').val(donor.marriage_date);

                    // Split spouse and children information based on |
                    $('#edit_donor_spouse_name').val(donor.name_of_the_spouse ? donor.name_of_the_spouse.trim() : '');
                    $('#edit_donor_number_of_children').val(donor.no_of_childrens ? donor.no_of_childrens.trim() : '');

                    $('#edit_donor_language').val(donor.language_spoken ? donor.language_spoken.trim() : '');
                    $('#edit_title').val(donor.name_title ? donor.name_title.trim() : '');
                    $('#edit_donor_education').val(donor.education ? donor.education.trim() : '');
                    $('#edit_donor_hobbies').val(donor.hobbies ? donor.hobbies.trim() : '');

                    $('#edit_donor_name_of_employer').val(donor.name_of_the_employer ? donor.name_of_the_employer.trim() : '');
                    $('#edit_donor_business_name').val(donor.name_of_the_business ? donor.name_of_the_business.trim() : '');
                    $('#edit_donor_business_contact').val(donor.business_contact_no ? donor.business_contact_no.trim() : '');
                    $('#edit_donor_business_address').val(donor.business_address ? donor.business_address.trim() : '');
                    $('#edit_donor_other_ngo_involvements').val(donor.other_ngo_involvement ? donor.other_ngo_involvement.trim() : '');

                    // Populate cities dropdown initially based on donor's state
                    fetchCitiesForDonor(donor.state_id, donor.city_id);

                    // Handle state change for city dropdown dynamically
                    $('#edit_donor_state').change(function() {

                        var state_id = $(this).val();
                        fetchCitiesForDonor(state_id);
                    });

                } else {
                    alert('Failed to fetch donor details');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('AJAX Error: Failed to fetch donor details');
            }
        });


    });

    $('#UpdateDonorBtn').click(function(e) {
        e.preventDefault(); // Prevent default form submission

        // Serialize form data
        var formData = new FormData($('#editDonor')[0]); // Use FormData to handle multipart/form-data

        // AJAX request to update donor details
        $.ajax({
            type: 'POST',
            url: 'actions/donors/update_donor_details.php',
            data: formData,
            processData: false, // Prevent jQuery from automatically transforming the data into a query string
            contentType: false, // Prevent jQuery from setting the content type header
            // success: function (response) {
            //     if (response.success) {
            //         Swal.fire(
            //             'Updated!',
            //             'Donor details have been updated.',
            //             'success'
            //         ).then(function () {
            //             $('#donor_edit_modal').modal('hide'); // Hide the modal after successful update
            //             location.reload(); // Reload the page or update the donor details view
            //         });
            //     } else {
            //         Swal.fire({
            //             icon: 'error',
            //             title: 'Error1!',
            //             text: response.message || 'Failed to update donor details.',
            //         });
            //     }
            // },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    if (data.success) {
                        Swal.fire(
                            'Updated!',
                            'Donor details have been updated.',
                            'success'
                        ).then(function() {
                            $('#donor_edit_modal').modal('hide'); // Hide the modal after successful update
                            location.reload(); // Reload the page or update the donor details view
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error1!',
                            text: data.message || 'Failed to update donor details.',
                        });
                    }
                } catch (e) {
                    console.error('Failed to parse JSON:', e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error2!',
                        text: 'An error occurred while processing the server response.',
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error2!',
                    text: 'An error occurred while updating donor details.',
                });
            }
        });
    });
    $('#donor_detail_modal').on('show.bs.modal', function(event) {

        var button = $(event.relatedTarget); // Button that triggered the modal
        var donorId = button.data('id_for_show_detail'); // Extract donor ID from data-id_for_show_detail attribute
        fetchDonorDetailsForDisplay(donorId); // Fetch and populate donor details
    });

    function fetchDonorDetailsForDisplay(donorId) {
        $.ajax({
            type: 'POST',
            url: 'actions/donors/get_donor_details_for_display.php',
            data: {
                id: donorId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Populate the table with fetched data
                    console.log('response.data', response.data.total_donated);
                    var full_name = `${response.data.name_title} ${response.data.name}`;
                    $('#total_donated').text(response.data.total_donated);
                    $('#name').text(full_name);
                    $('.reference_by').text(response.data.reference_by);
                    $('#email').text(response.data.email);
                    $('#primary_contact_no').text(response.data.primary_contact_no);
                    $('#pin_code').text(response.data.pin_code);
                    $('#address').text(response.data.address);
                    $('#city').text(response.data.city);
                    $('#state').text(response.data.state);
                    $('#date_of_birth').text(response.data.date_of_birth);
                    $('#aadhar_no').text(response.data.aadhar_no);
                    $('#pan_no').text(response.data.pan_no);
                    $('#remark').text(response.data.remark);
                    $('#occupation').text(response.data.occupation);
                    $('#status').text(response.data.status);
                } else {
                    alert('Failed to fetch donor details');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('AJAX Error: Failed to fetch donor details');
            }
        });
    }
    $(document).ready(function() {
    $('#donor_pincode').on('input', function() {
        var pincode = $(this).val();
        console.log('pincode', pincode);
        
        if (pincode.length === 6) { // Assuming pin codes are 6 digits
            $.ajax({
                url: 'actions/donors/fetch_pincode_details.php',
                type: 'POST',
                data: { pincode: pincode },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        $('#donor_state_for_display').val(data.state);
                        $('#donor_city_for_display').val(data.city);
                        $('#donor_state').val(data.state);
                        $('#donor_city').val(data.city);
                    } else {
                        $('#donor_state_for_display').val('Not Available');
                        $('#donor_city_for_display').val('Not Available');
                        $('#donor_state').val('Not Available');
                        $('#donor_city').val('Not Available');
                    }
                }
            });
        }
    });
});
</script>