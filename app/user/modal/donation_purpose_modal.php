<div class="modal fade donation_purpose_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h4 class="">
                                            <span><i class="nav-icon fa-solid fa fa-tasks m-1"></i></span>
                                            <span class="modalTitleDynamic">Add Donation Purposes </span>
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
                                <form id="DonationPurpose" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                            <input type="hidden" name="action_type_for_purpose" id="action_type_for_purpose" value="add">
                                            <input type="hidden" name="purpose_id" id="purpose_id">
                                                
                                                <div class="form-group mt-1">
                                                    <label for="">Purpose Name<span style="font-weight: bold; color: rgb(237 28 36)">  *</span></label>
                                                    <input type="text" placeholder="Enter Purpose Name" class="form-control purpose_name" name="purpose_name" id="purpose_name">
                                                    <span class="text-danger" id="purpose_name_error"></span>
                                                </div>

                                                <div class="form-group mt-1">
                                                    <label for="">Remark</label>
                                                    <input type="text" placeholder="Enter Remark" class="form-control remark_for_purpose" name="remark" id="remark">
                                                    <span class="text-danger" id="remark_error"></span>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card" id="StoreDonationPurposeBtn">
                                            <span id="StoreDonationPurposeText">Save</span>
                                            <span id="StoreDonationPurposeLoader" class="d-none">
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