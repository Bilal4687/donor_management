<div class="modal fade member_edit_modal" id="member_edit_modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <!-- Modal Title -->
                                <h4 class="modal-title">
                                    <span><i class="nav-icon fa-solid fa-donate m-1"></i></span>
                                    <span class="modalTitleDynamic">Edit Member Details</span>
                                    <span class="badge badge-secondary m-0 lotbadge"></span>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form id="editMemberForm" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <!-- Hidden field to store member ID -->
                                        <input type="hidden" id="edit_member_id" name="edit_member_id">
                                        <!-- <input placeholder="Enter " type="hidden" id="member_id" name="member_id">   -->
                                        <div class="row">
                                        <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="member_name">Member Type</label>
                                                    <select class="form-control" name="edit_member_type" id="edit_member_type">
                                                        <option value="" disabled selected>Select Member Type</option>
                                                        <option value="Board Member">Board Member</option>
                                                        <option value="Life Member">Life Member</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_name">Full Name</label>
                                                    <input placeholder="Enter Full Name" type="text" class="form-control edit_member_name"
                                                        name="edit_member_name" placeholder="Enter full name" id="edit_member_name">
                                                    <span class="text-danger" id="member_name_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_primary_contact_no">Primary Contact
                                                        no.</label>
                                                    <input placeholder="Enter Primary Contact
                                                        no" type="text"
                                                        class="form-control edit_member_primary_contact_no"
                                                        name="edit_member_primary_contact_no"
                                                        id="edit_member_primary_contact_no" pattern="^[6-9][0-9]{9}$"
                                                        title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                    <span class="text-danger"
                                                        id="member_primary_contact_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_alternate_contact_no">Alternate Contact
                                                        no.</label>
                                                    <input placeholder="Enter Alternate Contact
                                                        no." type="text"
                                                        class="form-control edit_member_alternate_contact_no"
                                                        name="edit_member_alternate_contact_no"
                                                        id="edit_member_alternate_contact_no" pattern="^[6-9][0-9]{9}$"
                                                        title="enter a valid 10-digit contact number starting with 6, 7, 8, or 9">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_address_line_1">Address</label>
                                                    <input placeholder="Enter Address" type="text" class="form-control edit_member_address_line_1"
                                                        name="edit_member_address_line_1"
                                                        id="edit_member_address_line_1">
                                                    <span class="text-danger" id="member_address_line_1_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_pincode">Pin Code</label>
                                                    <input placeholder="Enter Pin Code" type="text" class="form-control edit_member_pincode"
                                                        name="edit_member_pincode" id="edit_member_pincode">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_state">State</label>
                                                    <select class="form-control" name="edit_member_state"
                                                        id="edit_member_state">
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
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_city">City</label>
                                                    <select class="form-control edit_member_city"
                                                        name="edit_member_city" id="edit_member_city">
                                                        <option value="">Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                           
                                           
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_dob">Date Of Birth</label>
                                                    <input placeholder="Enter Date Of Birth" type="date" class="form-control edit_member_dob"
                                                        name="edit_member_dob" id="edit_member_dob">
                                                    <span class="text-danger" id="member_dob_error"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_remark">Remark</label>
                                                    <input placeholder="Enter Remark" type="text" class="form-control edit_member_remark"
                                                        name="edit_member_remark" id="edit_member_remark">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_aadhar_no">Aadhar No</label>
                                                    <input placeholder="Enter Aadhar No" type="text" class="form-control edit_member_aadhar_no"
                                                        name="edit_member_aadhar_no" id="edit_member_aadhar_no">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="edit_member_pan_no">Pan No</label>
                                                    <input placeholder="Enter Pan No" type="text" class="form-control edit_member_pan_no"
                                                        name="edit_member_pan_no" id="edit_member_pan_no">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="modal-footer">
                                        <button type="submit" class="btn btn-sm"
                                            style="background-color: #faaa3a">Submit</button>
                                    </div> -->
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary curve-card"
                                            data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card"
                                            id="UpdateMemberBtn">
                                            <span id="StoreMemberText">Update</span>
                                            <span id="StoreMemberLoader" class="d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Updating...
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