<div class="modal fade user_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                                            <span class="modalTitleDynamic">Add User </span>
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
                                <form id="UserStore" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="hidden" name="action_type" id="action_type" value="add">
                                                <input type="hidden" name="user_id" id="user_id">
                                                <div class="form-group mt-1">
                                                    <label for="">User Full Name</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <input type="text" placeholder="Enter User name" class="form-control user_full_name" name="user_full_name" id="user_full_name">
                                                    <span class="text-danger" id="user_full_name_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Contact No </label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <input type="number" placeholder="Enter Contact No" class="form-control contact_no_1" name="contact_no_1" id="contact_no_1">
                                                    <span class="text-danger" id="contact_no_1_error"></span>
                                                </div>
                                                
                                                <div class="form-group mt-1">
                                                    <label for="">Email</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <input type="text" placeholder="Enter Email" class="form-control user_email_address" name="user_email_address" id="user_email_address">
                                                    <span class="text-danger" id="email_error"></span>
                                                </div>
                                                
                                                <div class="form-group mt-1">
                                                    <label for="">Account Type</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <select class="form-control" name="user_type" id="user_type">
                                                        <option value="" disabled selected>Select Account Type</option>
                                                        <option value="User">User</option>
                                                        <option value="Admin">Admin</option>
                                                    </select>
                                                    <span class="text-danger" id="user_type_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Password</label>
                                                    <input type="text" placeholder="Enter Password" class="form-control password" name="password" id="password">
                                                    <span class="text-danger" id="password_error"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer justify-content-center">

                                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn my-btn-primary-color curve-card" id="UserBtn">
                                            <span id="UserText">Save</span>
                                            <span id="UserLoader" class="d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Saving...
                                            </span>
                                        </button>



                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>