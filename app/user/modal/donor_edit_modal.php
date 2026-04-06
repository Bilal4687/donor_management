<div class="modal fade donor_edit_modal" id="edit_donor_edit_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h4 class="">
                                            <span><i class="nav-icon fa-solid fa-donate m-1"></i></span>
                                            <span class="modalTitleDynamic">Edit Donor Details </span>
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h4>
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Icon" width="50" height="50" class="mr-2">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- <ul class="nav nav-tabs" id="edit_myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="edit_primary-info-tab" data-toggle="tab" href="#primary-info" role="tab" aria-controls="primary-info" aria-selected="true">Primary Information</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="edit_detail-info-tab" data-toggle="tab" href="#detail-info" role="tab" aria-controls="detail-info" aria-selected="false">Detail
                                            Information</a>
                                    </li>
                                </ul> -->
                                <form id="editDonor" enctype="multipart/form-data">

                                    <div class="modal-body">
                                        <input type="hidden" id="edit_donor_id" name="edit_donor_id">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_first_name">Name Title</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <select name="edit_title" id="edit_title" class="form-control">
                                                        <option value="Mr" Selected>Select Name Title</option>
                                                        <option value="Mr">Mr</option>
                                                        <option value="Miss">Miss</option>
                                                        <option value="M/s">Ms</option>
                                                        <option value="Mrs">Mrs</option>
                                                        <option value="Smt">Smt</option>
                                                        <option value="Dr">Dr</option>
                                                    </select>
                                                    <span class="text-danger" id="edit_title_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_first_name">First Name</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <input placeholder="Enter First Name" type="text" class="form-control" name="edit_donor_first_name" id="edit_donor_first_name">
                                                    <span class="text-danger" id="edit_donor_first_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_middle_name">Middle Name</label>
                                                    <input placeholder="Enter Middle Name" type="text" class="form-control" name="edit_donor_middle_name" id="edit_donor_middle_name">
                                                    <span class="text-danger" id="edit_donor_middle_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_last_name">Last Name</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <input placeholder="Enter Last Name" type="text" class="form-control" name="edit_donor_last_name" id="edit_donor_last_name">
                                                    <span class="text-danger" id="edit_donor_last_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_date_of_birth">Date of Birth</label>
                                                    <!-- <span class="text-danger star">*</span></label> -->
                                                    <input placeholder="Enter " type="date" class="form-control" name="edit_donor_date_of_birth" id="edit_donor_date_of_birth">
                                                    <span class="text-danger" id="edit_donor_date_of_birth_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="edit_donor_reference">Reference by</label>

                                                    <!-- Input for the reference name -->
                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        name="edit_donor_reference"
                                                        id="edit_donor_reference"
                                                        placeholder="Enter Reference By Name"
                                                        list="donor_names_edit"
                                                        value="">

                                                    <!-- Datalist to provide auto-suggestions -->
                                                    <datalist id="donor_names_edit">
                                                        <?php
                                                        // Fetch donor names and ids from the database
                                                        $query = "SELECT DID, DFullName FROM donor_master";
                                                        $result = mysqli_query($conn, $query);

                                                        // Check if query executed successfully
                                                        if ($result) {
                                                            // Loop through results and populate options
                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                echo '<option data-id_for_edit="' . $row['DID'] . '" value="' . $row['DFullName'] . '">';
                                                            }
                                                        } else {
                                                            // Display error if query fails
                                                            echo "Error fetching names: " . mysqli_error($conn);
                                                        }
                                                        ?>
                                                    </datalist>

                                                    <!-- Hidden input to store the selected reference ID -->
                                                    <input
                                                        type="hidden"
                                                        name="edit_donor_reference_id"
                                                        id="edit_donor_reference_id"
                                                        value="">

                                                    <span class="text-danger" id="edit_donor_reference_error"></span>
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_primary_contact_no">Contact no.</label>
                                                    <span class="text-danger star">*</span>
                                                    <input placeholder="Enter Primary Contact no." type="text" class="form-control" name="edit_donor_primary_contact_no" id="edit_donor_primary_contact_no" pattern="^[6-9][0-9]{9}$" title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                    <span class="text-danger" id="edit_donor_primary_contact_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_alternate_contact_no">Alternate Contact no.</label>
                                                    <input placeholder="Enter Alternate Contact no." type="text" class="form-control" name="edit_donor_alternate_contact_no" id="edit_donor_alternate_contact_no" pattern="^[6-9][0-9]{9}$" title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_email">Email</label>
                                                    <input placeholder="Enter Email" type="email" class="form-control" name="edit_donor_email" id="edit_donor_email">
                                                    <span class="text-danger" id="edit_donor_email_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_aadhar_no">Aadhar Number</label>
                                                    <input placeholder="Enter Aadhar Number" type="text" class="form-control" name="edit_donor_aadhar_no" id="edit_donor_aadhar_no">
                                                    <span class="text-danger" id="edit_donor_aadhar_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_pan_no">Pan Number</label>
                                                    <input placeholder="Enter Pan Number" type="text" class="form-control" name="edit_donor_pan_no" id="edit_donor_pan_no">
                                                    <span class="text-danger" id="edit_donor_pan_no_error"></span>
                                                </div>
                                            </div>



                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_occupation">Occupation</label>
                                                    <input placeholder="Enter Occupation" type="text" class="form-control" name="edit_donor_occupation" id="edit_donor_occupation">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_remark">Remark</label>
                                                    <input placeholder="Enter Remark" type="text" class="form-control" name="edit_donor_remark" id="edit_donor_remark">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_pincode">Pin Code</label>
                                                    <input placeholder="Enter Pin Code" type="text" class="form-control" name="edit_donor_pincode" id="edit_donor_pincode">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="donor_state_for_edit">State</label>
                                                    <select class="form-control select2" name="donor_state_for_edit" id="donor_state_for_edit">
                                                        <option value="">Select State</option>
                                                        <?php
                                                        // Fetch states from the database
                                                        $sql = "SELECT State FROM `india_pincode` GROUP BY State";
                                                        $result = $conn->query($sql);

                                                        // This value should come from the donor's details via AJAX
                                                        $selectedState = ''; // Start with no selection

                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                // Check if this state is the one that needs to be selected
                                                                $selected = ($row['State'] == $selectedState) ? 'selected' : '';
                                                                echo '<option value="' . $row['State'] . '" ' . $selected . '>' . $row['State'] . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>


                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="donor_city_for_edit">City</label>
                                                    <select class="form-control select2" name="donor_city_for_edit" id="donor_city_for_edit">
                                                        <option value="">Select City</option>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="donor_address_line_1">Address</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <textarea placeholder="Enter Address" class="form-control" cols="5" rows="3" name="edit_donor_address_line_1" id="edit_donor_address_line_1"></textarea>
                                                    <!-- <input placeholder="Enter Address" type="text" class="form-control" name="edit_donor_address_line_1" id="edit_donor_address_line_1"> -->
                                                    <span class="text-danger" id="edit_donor_address_line_1_error"></span>
                                                </div>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="modal-footer d-flex justify-content-center">
                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card ml-2" id="UpdateDonorBtn">
                                            <span id="edit_StoreDonorText">Save</span>
                                            <span id="edit_StoreDonorLoader" class="d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Saving...
                                            </span>
                                        </button>
                                    </div>


                                    <!-- <div class="tab-content" id="edit_myTabContent">
                                        <div class="tab-pane fade show active" id="edit_primary-info" role="tabpanel" aria-labelledby="primary-info-tab">
                                            

                                            <div class="modal-footer">
                                                <span class="mr-auto">Please fill out all fields marked with <i class="text-danger star">*</i> as they are required</span>
                                                <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                                <button type="button" class="btn my-btn-primary-color curve-card" id="edit_nextButton">Next</button>
                                            </div>

                                        </div>
                                      
                                        <div class="tab-pane fade" id="edit_detail-info" role="tabpanel" aria-labelledby="detail-info-tab">
                                           
                                         <div class="modal-body">
                                                <div class="row">
                                                   
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_place_of_birth">Place of Birth</label>
                                                            <input placeholder="Enter Place of Birth" type="text" class="form-control" name="edit_donor_place_of_birth" id="edit_donor_place_of_birth">
                                                        </div>
                                                    </div>


                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_language">Language spoken</label>
                                                            <input placeholder="Enter " type="text" class="form-control"
                                                                name="edit_donor_language" id="edit_donor_language">
                                                        </div>
                                                    </div> 

                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_education">Education</label>
                                                            <input placeholder="Enter Education" type="text" class="form-control" name="edit_donor_education" id="edit_donor_education">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_hobbies">Hobbies</label>
                                                            <input placeholder="Enter Hobbies" type="text" class="form-control" name="edit_donor_hobbies" id="edit_donor_hobbies">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_name_of_employer">Name of the
                                                                Employer</label>
                                                            <input placeholder="Enter Name of the Employer" type="text" class="form-control" name="edit_donor_name_of_employer" id="edit_donor_name_of_employer">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_name">Name of the
                                                                Business</label>
                                                            <input placeholder="Enter Name of the Business" type="text" class="form-control" name="edit_donor_business_name" id="edit_donor_business_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_contact">Business Contact
                                                                Number</label>
                                                            <input placeholder="Enter Business Contact Number" type="text" class="form-control" name="edit_donor_business_contact" id="edit_donor_business_contact">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_address">Business Address</label>
                                                            <input placeholder="Enter Business Address" type="text" class="form-control" name="edit_donor_business_address" id="edit_donor_business_address">
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                          
                                        </div>
                                    </div> -->

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('edit_nextButton').addEventListener('click', function() {
        $('#edit_detail-info-tab').tab('show');
    });
</script>