<div class="modal fade donor_entry_modal" id="donor_entry_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                                            <span class="modalTitleDynamic">Donor Entry </span>
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h4>
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Icon" width="50" height="50" class="mr-2">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="primary-info-tab" data-toggle="tab" href="#primary-info" role="tab" aria-controls="primary-info" aria-selected="true">Primary Information</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="detail-info-tab" data-toggle="tab" href="#detail-info" role="tab" aria-controls="detail-info" aria-selected="false">Detail
                                            Information</a>
                                    </li>
                                </ul> -->
                                <form id="addDonor" enctype="multipart/form-data">

                                    <div class="modal-body">
                                        <input type="hidden" id="donor_id" name="donor_id">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_first_name">Name Title</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <select name="name_title" id="name_title" class="form-control">
                                                        <option value="" Selected disabled>Select Name Title</option>
                                                        <option value="Mr">Mr</option>
                                                        <option value="Miss">Miss</option>
                                                        <option value="M/s">Ms</option>
                                                        <option value="Mrs">Mrs</option>
                                                        <option value="Smt">Smt</option>
                                                        <option value="Dr">Dr</option>
                                                    </select>
                                                    <span class="text-danger" id="title_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_first_name">First Name</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <input placeholder="Enter First Name" type="text" class="form-control" name="donor_first_name" id="donor_first_name">
                                                    <span class="text-danger" id="donor_first_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_middle_name">Middle Name</label>
                                                    <input placeholder="Enter Middle Name" type="text" class="form-control" name="donor_middle_name" id="donor_middle_name">
                                                    <span class="text-danger" id="donor_middle_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_last_name">Last Name</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <input placeholder="Enter Last Name" type="text" class="form-control" name="donor_last_name" id="donor_last_name">
                                                    <span class="text-danger" id="donor_last_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_date_of_birth">Date of Birth</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <input placeholder="Enter " type="date" class="form-control" name="donor_date_of_birth" id="donor_date_of_birth">
                                                    <span class="text-danger" id="donor_date_of_birth_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_reference">Reference by</label>
                                                    <input type="text" class="form-control" name="reference_by" id="reference_by" placeholder="Enter Reference By Name" list="donor_names">
                                                    <datalist id="donor_names">
                                                        <?php
                                                        // Fetch donor names from the database
                                                        $query = "SELECT id, name FROM donors";
                                                        $result = mysqli_query($conn, $query);

                                                        // Check if query executed successfully
                                                        if ($result) {
                                                            // Loop through results and populate options
                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                echo '<option value="' . $row['name'] . '">';
                                                            }
                                                        } else {
                                                            // Display error if query fails
                                                            echo "Error fetching names: " . mysqli_error($conn);
                                                        }
                                                        ?>
                                                    </datalist>
                                                    <span class="text-danger" id="reference_by_error"></span>
                                                </div>

                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_primary_contact_no">Contact no.</label>
                                                    <span class="text-danger star">*</span>
                                                    <input placeholder="Enter Primary Contact no." type="text" class="form-control" name="donor_primary_contact_no" id="donor_primary_contact_no" pattern="^[6-9][0-9]{9}$" title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                    <span class="text-danger" id="donor_primary_contact_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_alternate_contact_no">Alternate Contact no.</label>
                                                    <input placeholder="Enter Alternate Contact no." type="text" class="form-control" name="donor_alternate_contact_no" id="donor_alternate_contact_no" pattern="^[6-9][0-9]{9}$" title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_email">Email</label>
                                                    <input placeholder="Enter Email" type="email" class="form-control" name="donor_email" id="donor_email">
                                                    <span class="text-danger" id="donor_email_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_aadhar_no">Aadhar Number</label>
                                                    <input placeholder="Enter Aadhar Number" type="text" class="form-control" name="donor_aadhar_no" id="donor_aadhar_no">
                                                    <span class="text-danger" id="donor_aadhar_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_pan_no">Pan Number</label>
                                                    <input placeholder="Enter Pan Number" type="text" class="form-control" name="donor_pan_no" id="donor_pan_no">
                                                    <span class="text-danger" id="donor_pan_no_error"></span>
                                                </div>
                                            </div>



                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_occupation">Occupation</label>
                                                    <input placeholder="Enter Occupation" type="text" class="form-control" name="donor_occupation" id="donor_occupation">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_remark">Remark</label>
                                                    <input placeholder="Enter Remark" type="text" class="form-control" name="donor_remark" id="donor_remark">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="donor_pincode">Pin Code</label>
                                                    <input placeholder="Enter Pin Code" type="text" class="form-control" name="donor_pincode" id="donor_pincode">
                                                </div>
                                            </div>




                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="donor_state">State</label>
                                                    <input placeholder="State Name" type="text" class="form-control" name="donor_state_for_display" id="donor_state_for_display" disabled>
                                                    <input type="hidden" class="form-control" name="donor_state" id="donor_state">
                                                    <!-- <select class="form-control select2" name="donor_state" id="donor_state">
                                                        <option value="">Select State</option>
                                                        <?php
                                                        // Fetch states from database
                                                        $sql = "SELECT id, name FROM states ORDER BY name";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="donor_city">City</label>
                                                    <input placeholder="City Name" type="text" class="form-control" name="donor_city_for_display" id="donor_city_for_display" disabled>
                                                    <input placeholder="City Name" type="hidden" class="form-control" name="donor_city" id="donor_city">
                                                    <!-- <select class="form-control select2" name="donor_city" id="donor_city">
                                                        <option value="">Select City</option>
                                                         Cities will be populated based on the selected state using JavaScript 
                                                    </select>-->
                                                </div>
                                            </div>


                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="donor_address_line_1">Address</label>
                                                    <span class="text-danger star">*</span></label>
                                                    <textarea placeholder="Enter Address" class="form-control" cols="5" rows="3" name="donor_address_line_1" id="donor_address_line_1"></textarea>
                                                    <!-- <input placeholder="Enter Address" type="text" class="form-control" name="donor_address_line_1" id="donor_address_line_1"> -->
                                                    <span class="text-danger" id="donor_address_line_1_error"></span>
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_language">Language spoken</label>
                                                            <select class="form-control" name="donor_language" id="donor_language">
                                                                <option value="Marathi">Marathi</option>
                                                                <option value="Hindi">Hindi</option>
                                                                <option value="English">English</option>
                                                                <option value="Other">Other</option>
                                                            </select>
                                                        </div>
                                                    </div> -->

                                            <!-- <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_nature_of_involvement">Nature of
                                                                Involvement</label>
                                                            <input placeholder="Enter Nature of Involvement" type="text" class="form-control" name="donor_nature_of_involvement" id="donor_nature_of_involvement">
                                                        </div>
                                                    </div> -->




                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <span class="mr-auto">Please fill out all fields marked with <i class="text-danger star">*</i> as they are required</span>
                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card" id="StoreDonorBtn">

                                            <span id="StoreDonorText">Save</span>
                                            <span id="StoreDonorLoader" class="d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Saving...
                                            </span>
                                        </button>
                                    </div>


                                    <!-- <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="primary-info" role="tabpanel" aria-labelledby="primary-info-tab">
                                            

                                            <div class="modal-footer">
                                                <span class="mr-auto">Please fill out all fields marked with <i class="text-danger star">*</i> as they are required</span>
                                                <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                                <button type="button" class="btn my-btn-primary-color curve-card" id="nextButton">Next</button>
                                            </div>

                                        </div>
                                      
                                        <div class="tab-pane fade" id="detail-info" role="tabpanel" aria-labelledby="detail-info-tab">
                                           
                                         <div class="modal-body">
                                                <div class="row">
                                                   
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_place_of_birth">Place of Birth</label>
                                                            <input placeholder="Enter Place of Birth" type="text" class="form-control" name="donor_place_of_birth" id="donor_place_of_birth">
                                                        </div>
                                                    </div>


                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_language">Language spoken</label>
                                                            <input placeholder="Enter " type="text" class="form-control"
                                                                name="donor_language" id="donor_language">
                                                        </div>
                                                    </div> 

                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_education">Education</label>
                                                            <input placeholder="Enter Education" type="text" class="form-control" name="donor_education" id="donor_education">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_hobbies">Hobbies</label>
                                                            <input placeholder="Enter Hobbies" type="text" class="form-control" name="donor_hobbies" id="donor_hobbies">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_name_of_employer">Name of the
                                                                Employer</label>
                                                            <input placeholder="Enter Name of the Employer" type="text" class="form-control" name="donor_name_of_employer" id="donor_name_of_employer">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_name">Name of the
                                                                Business</label>
                                                            <input placeholder="Enter Name of the Business" type="text" class="form-control" name="donor_business_name" id="donor_business_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_contact">Business Contact
                                                                Number</label>
                                                            <input placeholder="Enter Business Contact Number" type="text" class="form-control" name="donor_business_contact" id="donor_business_contact">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mt-1">
                                                            <label for="donor_business_address">Business Address</label>
                                                            <input placeholder="Enter Business Address" type="text" class="form-control" name="donor_business_address" id="donor_business_address">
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
    document.getElementById('nextButton').addEventListener('click', function() {
        $('#detail-info-tab').tab('show');
    }); 
    
</script>
