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
                                            <!-- <span class="modalTitleDynamic">Donor Entry </span> -->
                                            <span class="">Donor Entry </span>
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h4>
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Icon" width="50" height="50" class="mr-2">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form id="addDonor" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" id="donor_id" name="donor_id">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <!-- <label for="donor_first_name">Name Title<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label> -->
                                                    <label for="donor_first_name">Name Title</label>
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
                                                    <label for="donor_first_name">First Name<span style="font-weight: bold; color: rgb(237 28 36)"> *</span></label>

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
                                                    <label for="donor_last_name">Last Name<span style="font-weight: bold; color: rgb(237 28 36)"> *</span></label>

                                                    <input placeholder="Enter Last Name" type="text" class="form-control" name="donor_last_name" id="donor_last_name">
                                                    <span class="text-danger" id="donor_last_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_date_of_birth">Date of Birth</label>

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
                                                        // Fetch donor names and ids from the database
                                                        $query = "SELECT DID, DFullName FROM donor_master";
                                                        $result = mysqli_query($conn, $query);

                                                        // Check if query executed successfully
                                                        if ($result) {
                                                            // Loop through results and populate options
                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                echo '<option data-id="' . $row['DID'] . '" value="' . $row['DFullName'] . '">';
                                                            }
                                                        } else {
                                                            // Display error if query fails
                                                            echo "Error fetching names: " . mysqli_error($conn);
                                                        }
                                                        ?>
                                                    </datalist>

                                                    <!-- Hidden input to store the selected id -->
                                                    <input type="hidden" name="reference_by_id" id="reference_by_id">
                                                    <span class="text-danger" id="reference_by_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-1">
                                                    <label for="donor_primary_contact_no">Contact no.<span style="font-weight: bold; color: rgb(237 28 36)"> *</span></label>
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
                                                    <select class="form-control select2" name="donor_state" id="donor_state">
                                                        <option value="">Select State</option>
                                                        <?php
                                                        // Fetch states from the database
                                                        $sql = "SELECT State FROM `india_pincode` GROUP BY State";
                                                        $result = $conn->query($sql);

                                                        // Determine the currently selected state
                                                        $selectedState = isset($_POST['donor_state']) ? $_POST['donor_state'] : 'Maharashtra';

                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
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
                                                    <label for="donor_city">City</label>
                                                    <select class="form-control select2" name="donor_city" id="donor_city">
                                                        <option value="">Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="donor_address_line_1">Address</label>

                                                    <textarea placeholder="Enter Address" class="form-control" cols="5" rows="3" name="donor_address_line_1" id="donor_address_line_1"></textarea>
                                                    <!-- <input placeholder="Enter Address" type="text" class="form-control" name="donor_address_line_1" id="donor_address_line_1"> -->
                                                    <span class="text-danger" id="donor_address_line_1_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <span class="mr-auto">Please fill out all fields marked with <span style="font-weight: bold; color: rgb(237 28 36)"> *</span> as they are required</span>
                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card" id="StoreDonorBtn">

                                            <span id="StoreDonorText">Save</span>
                                            <span id="StoreDonorLoader" class="d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Saving...
                                            </span>
                                        </button>
                                    </div>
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