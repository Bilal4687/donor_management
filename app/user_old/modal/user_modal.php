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
                                                    <label for="">Contact No 1</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <input type="number" placeholder="Enter Contact No 1" class="form-control contact_no_1" name="contact_no_1" id="contact_no_1">
                                                    <span class="text-danger" id="contact_no_1_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Contact No 2</label>
                                                    <input type="number" placeholder="Enter Contact No 2" class="form-control contact_no_2" name="contact_no_2" id="contact_no_2">
                                                    <span class="text-danger" id="contact_no_2_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Contact No 3</label>
                                                    <input type="number" placeholder="Enter Contact No 3" class="form-control contact_no_3" name="contact_no_3" id="contact_no_3">
                                                    <span class="text-danger" id="contact_no_3_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Email</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <input type="text" placeholder="Enter Email" class="form-control email" name="email" id="email">
                                                    <span class="text-danger" id="email_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Nature Of Work</label>
                                                    <input type="text" placeholder="Enter Nature Of Work" class="form-control nature_of_work" name="nature_of_work" id="nature_of_work">
                                                    <span class="text-danger" id="nature_of_work_error"></span>
                                                </div>
                                                <div class="form-group mt-1">
                                                    <label for="">Account Status</label><span style="font-weight: bold; color: rgb(237 28 36)"> *</span>
                                                    <select class="form-control" name="status" id="status">
                                                        <option value="" disabled selected>Select Account Status</option>
                                                        <option value="Active">Active</option>
                                                        <option value="Inactive">Inactive</option>
                                                    </select>
                                                    <span class="text-danger" id="status_error"></span>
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
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <span class="d-flex justify-content-around mb-4" style="color : #dc3545">Default Password is 123456</span>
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