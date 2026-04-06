<div class="modal fade donation_entry_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                                            <span class="modalTitleDynamic">Add Donation</span>
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h4>
                                    </div>

                                    <div class="col-md-3 text-right">
                                        <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Icon" width="50" height="50" class="mr-2">
                                        <!-- <span class="text-muted">icon.jpg</span> -->
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form id="donationStore" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="hidden" name="action_type" id="action_type" value="add">
                                                <input type="hidden" name="donation_id" id="donation_id">
                                                <div class="form-group mt-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <label for="donor_id">Select Donor<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                        </div>
                                                        <div>
                                                            <a href="donor.php" class="text-primary">
                                                                <i class="fa fa-solid fa-plus"></i>
                                                                Add New Donor
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <select class="form-control" name="donor_id" id="donor_id">
                                                        <option value="" disabled selected>Select Donor</option>
                                                        <?php
                                                        $sql = "SELECT * FROM `donors` WHERE `status` = 'Active'";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo "<option value='" . $row['id'] . "'>" . '('.$row['id'].')' . $row['name'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="text-danger" id="donor_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <label for="donor_id">Select Donation Purpose<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                        </div>
                                                        <div>
                                                            <a href="donation_purpose.php" class="text-primary">
                                                                <i class="fa fa-solid fa-plus"></i>
                                                                Add New Purpose
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <select class="form-control" name="donation_purpose_id" id="donation_purpose_id">
                                                        <option value="" disabled selected>Select Donation Purpose</option>
                                                        <?php
                                                        $sql = "SELECT * FROM `donations__purposes` WHERE `status` = 'Active'";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo "<option value='" . $row['id'] . "'>" . $row['purpose_name'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="text-danger" id="donation_purpose_id_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Reference No<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="text" placeholder="Enter Reference No" class="form-control reference_no" name="reference_no" id="reference_no">
                                                    <span class="text-danger" id="reference_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Receipt No<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="text" placeholder="Enter Receipt No" class="form-control receipt_no" name="receipt_no" id="receipt_no">
                                                    <span class="text-danger" id="receipt_no_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Select Donation Date<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="date" class="form-control donation_date" name="donation_date" id="donation_date">
                                                    <span class="text-danger" id="donation_date_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Payment Method<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <select class="form-control" name="payment_method" id="payment_method">
                                                        <option value="" disabled selected>Select Payment Method</option>
                                                        <option value="Cash">Cash</option>
                                                        <option value="UPI">UPI</option>
                                                        <option value="Cheque">Cheque</option>
                                                    </select>
                                                    <span class="text-danger" id="payment_method_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Amount<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="text" placeholder="Enter Amount" class="form-control amount" name="amount" id="amount">
                                                    <span class="text-danger" id="amount_error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Remark<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="text" placeholder="Enter Remark" class="form-control remark" name="remark" id="remark">
                                                    <span class="text-danger" id="remark_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card" id="DonationEntryBtn">
                                            <span id="DonationEntryText">Save</span>
                                            <span id="DonationEntryLoader" class="d-none">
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