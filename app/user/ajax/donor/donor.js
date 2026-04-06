$(document).ready(function () {
    $("#donor_state").select2({
      placeholder: "Select Donor State",
      dropdownParent: $(".donor_entry_modal"),
    });
    $("#donor_city").select2({
      placeholder: "Select Donor State",
      dropdownParent: $(".donor_entry_modal"),
    });
  });

      $(document).ready(function() {
        function loadCities(state_name) {
            // AJAX request to fetch cities based on selected state
            $.ajax({
                url: 'actions/donors/get_cities.php',
                type: 'POST',
                data: {
                    state_name: state_name
                },
                dataType: 'json',
                success: function(response) {
                    $('#donor_city').empty().append('<option value="">Select City</option>');
                    if (response.status === 'success') {
                        $.each(response.data, function(index, city) {
                            $('#donor_city').append('<option value="' + city + '">' + city + '</option>');
                        });
                    } else {
                        console.error('No cities found for the selected state.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                }
            });
        }

        // Load cities for the default state on page load
        var defaultState = $('#donor_state').val();
        if (defaultState) {
            loadCities(defaultState);
        }

        // Fetch cities when the state changes
        $('#donor_state').change(function() {
            var state_name = $(this).val();
            console.log('state_name', state_name);
            
            if (state_name) {
                loadCities(state_name);
            } else {
                $('#donor_city').empty().append('<option value="">Select City</option>');
            }
        });

    });

  

    $(document).ready(function() {
        // Function to clear form fields
        function clearFormFields() {
            $('.modal-title').text('Donor Entry');
            $('#addDonor')[0].reset();
            $('#donor_state').val('');
            $('#donor_city').empty().append('<option value="">Select City</option>');
        }

     
        

        // Define the fields to validate
        var fieldsToValidate = [
            {
                selector: '#name_title',
                errorSpan: '#title_error',
                message: 'Name Title is required.'
            },
            {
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
            // {
            //     selector: '#donor_address_line_1',
            //     errorSpan: '#donor_address_line_1_error',
            //     message: 'Address is required.'
            // }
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
                var value = $(field.selector).val();
                if (value === '') {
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
                            window.location.href = 'donor.php';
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


    // Function to fetch cities based on state
    function fetchCitiesForDonor(state, selectedCity = null) {
        $.ajax({
            type: 'POST',
            url: 'actions/donors/get_cities_for_edit.php', // Create this file to handle city fetching based on state
            data: {
                state: state
            },
            dataType: 'json',
            success: function(response) {
                var cityDropdown = $('#donor_city_for_edit');
                cityDropdown.empty();
                cityDropdown.append('<option value="">Select City</option>');
                
                $.each(response.cities, function(index, city) {
                    var selected = (city === selectedCity) ? 'selected' : '';
                    cityDropdown.append('<option value="' + city + '" ' + selected + '>' + city + '</option>');
                });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    // Trigger fetch cities on state change
    $('#donor_state_for_edit').change(function() {
        var state = $(this).val();
        fetchCitiesForDonor(state);
    });
     // When edit button is clicked, fetch donor details and set values
     $('body').on('click', '.editDonorBtn', function(e) {
        var donorId = $(this).data('id_for_edit');
    
        $.ajax({
            type: 'POST',
            url: 'actions/donors/get_donor_details.php',
            data: { id: donorId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var donor = response.data;
                    
                    // Populate form fields with donor details
                    $('#edit_donor_id').val(donor.DID);
                    $('#edit_title').val(donor.DNL);
                    $('#edit_donor_first_name').val(donor.DFN);
                    $('#edit_donor_middle_name').val(donor.DMN);
                    $('#edit_donor_last_name').val(donor.DLN);
                    
                    // Populate the reference name and id
                    $('#edit_donor_reference_id').val(donor.RefByID);
                    $('#edit_donor_reference').val(donor.RefByN);
                
                    
                    
                    $('#donor_state_for_edit').val(donor.State).trigger('change');
                
                    // Fetch and set cities dropdown
                    fetchCitiesForDonor(donor.State, donor.City);
    
                    // Populate remaining fields
                    $('#edit_donor_remark').val(donor.Rem);
                    $('#edit_donor_address_line_1').val(donor.DAddL1);
                    $('#edit_donor_pincode').val(donor.PinCode);
                    $('#edit_donor_email').val(donor.Email1);
                    $('#edit_donor_primary_contact_no').val(donor.DCN1);
                    $('#edit_donor_alternate_contact_no').val(donor.DCN2);
                    $('#edit_donor_occupation').val(donor.Occupation);
                    $('#edit_donor_aadhar_no').val(donor.AadharNumber);
                    $('#edit_donor_pan_no').val(donor.PanNumber);
                    $('#edit_donor_date_of_birth').val(donor.DOB);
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
            success: function(response) {
                try {
                    var data = JSON.parse(response);
    
                    if (data.status === 'success') {
                        Swal.fire(
                            'Updated!',
                            data.message || 'Donor details have been updated successfully.',
                            'success'
                        ).then(function() {
                            $('#donor_edit_modal').modal('hide'); // Hide the modal after successful update
                            location.reload(); // Reload the page or update the donor details view
                        });
                    } else if (data.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message || 'Failed to update donor details.',
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Unexpected Error!',
                            text: 'An unexpected response was received from the server.',
                        });
                    }
                } catch (e) {
                    console.error('Failed to parse JSON:', e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while processing the server response.',
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating donor details. Please try again.',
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
            data: { id: donorId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var data = response.data;
    
                    // Utility function to handle undefined or null values
                    function getDisplayValue(value) {
                        return value !== undefined && value !== null && value.trim() !== '' ? value : '<span style="color: red;">N/A</span>';
                    }
    
                    var full_name = `${getDisplayValue(data.DNL)} ${getDisplayValue(data.DFullName)}`;
                    
                    $('#total_donated').html(getDisplayValue(data.DonatedAmt));
                    $('#name').html(full_name);
                    $('.reference_by').html(getDisplayValue(data.RefByN));
                    $('#email').html(getDisplayValue(data.Email1));
                    $('#primary_contact_no').html(getDisplayValue(data.DCN1));
                    $('#pin_code').html(getDisplayValue(data.PinCode));
                    $('#address').html(getDisplayValue(data.DAddL1));
                    $('#address2').html(getDisplayValue(data.DAddL2));
                    $('#city').html(getDisplayValue(data.City));
                    $('#state').html(getDisplayValue(data.State));
                    $('#date_of_birth').html(getDisplayValue(data.DOB));
                    $('#aadhar_no').html(getDisplayValue(data.AadharNumber));
                    $('#pan_no').html(getDisplayValue(data.PanNumber));
                    $('.remark').html(getDisplayValue(data.Rem));
                    $('#occupation').html(getDisplayValue(data.Occupation));
                    
                    // You can uncomment and use this if needed
                    // $('#status').html(getDisplayValue(data.status));
    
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
    
    


    document.getElementById('reference_by').addEventListener('input', function() {
        var input = this.value;
        var options = document.querySelectorAll('#donor_names option');
        var selectedId = '';

        options.forEach(function(option) {
            if (option.value === input) {
                selectedId = option.getAttribute('data-id');
            }
        });

        // Set the id in the hidden input
        document.getElementById('reference_by_id').value = selectedId;
    }); 
    // Event listener for input changes in the Reference By field
document.getElementById('edit_donor_reference').addEventListener('input', function() {
    var input = this.value;
    var options = document.querySelectorAll('#donor_names_edit option');
    var selectedId = '';

    options.forEach(function(option) {
        if (option.value === input) {
            selectedId = option.getAttribute('data-id_for_edit');
        }
    });

    // Set the id in the hidden input
    document.getElementById('edit_donor_reference_id').value = selectedId;
});
