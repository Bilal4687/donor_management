<?php $current_page = "Donation Purpose Management List"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM donation_purpose";
$result = $conn->query($sql);

?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<!-- Navbar -->
 
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
            <div class="col-md-1"></div>
                <div class="col-sm-5">
                    <h1 class="m-0 text-light"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-5">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item text-light"><a href="index.php" class="text-light">Home</a></li>
                        <li class="breadcrumb-item active text-light"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
                <div class="col-md-1"></div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
            <div class="col-md-1">
                
                </div>
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Donation Purpose</span>
                                        <button type="button" title="Add" data-toggle="modal" data-target=".donation_purpose_modal" class="btn btn-sm" style="background-color: #faaa3a" onclick="clearFormFieldsForPurpose()">
                                            Add Purpose
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Purpose Name</th>
                                        <th>Remark</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {

                                            $id = $row['PurID'];
                                            $purpose_name = $row['PurName'];
                                            $remark = $row['Rem'];
                                            $status = $row['Status'];
                                    ?>
                                            <tr>
                                                <td><?php echo $id ?></td>
                                                <td><?php echo $purpose_name ?></td>
                                                <td><?php echo empty($remark) ? '<span style="color: red;">N/A</span>' : $remark ?></td>
                                                <td>
                                                    <select class="form-control form-control-sm status-dropdown_new w-50" data-id_for_update_purpose_status="<?php echo $id ?>">
                                                        <option value="Active" <?php echo $status == 'Active' ? 'selected' : '' ?>>Active</option>
                                                        <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button data-toggle="modal" title="Edit" data-target=".donation_purpose_modal" data-id_for_edit_purpose="<?php echo $id ?>" class="btn btn-primary btn-sm editPurpose">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                        <!-- <button data-id_for_delete_purpose="<?php echo $id ?>" title="Delete" class="btn btn-danger btn-sm deletePurpose">
                                                            <i class="fa fa-trash"></i>
                                                        </button> -->
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <div class="col-md-1">
                
                </div>
            </div>
        </div>
    </section>

    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>


