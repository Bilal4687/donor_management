<?php $current_page = "City Wise Report"; // Set the current page title
require('includes/header.php');

?>
<!-- Preloader -->
<!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
</div> -->
<!-- Navbar -->
<?php require('includes/navbar.php');  ?>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<?php require('includes/sidebar.php');  ?>
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-10">
                                    <div class="city_wise_donation">
                                        <form id="filterForm" method="GET" action="">
                                            <div class="row mb-3 align-items-center">

                                                <div class="col-md-4">
                                                    <label for="">Select City</label>
                                                    <select class="form-control" name="city_id" id="city_id">
                                                        <option value="" disabled selected>Select City</option>
                                                        <?php

                                                        $sql = "SELECT * FROM `cities`";
                                                        $selectedCityId = isset($_GET['city_id']) ? $_GET['city_id'] : ''; // Capture selected donor_id from query string
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($row['id'] == $selectedCityId) ? 'selected' : ''; // Check if the current option should be selected
                                                                echo "<option value='" . $row['id'] . "' $selected>" . $row['city'] . "</option>";
                                                                
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-5" style="margin-top: 30px;">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <button type="submit" class="btn btn-block" style="width: 130px; background-color: #faaa3a !important;">Apply Filter</button>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button id="printButton" class="btn btn-secondary btn-block" style="width: 130px; ">Print Report</button>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                         <!-- /.card-header -->

                         <?php
                        $city_id = isset($_GET['city_id']) ? intval($_GET['city_id']) : 0;

                        if ($city_id > 0) {

                        ?>

                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/uploads/logos/Aastha_Logo.ico" alt="Logo" style="margin-right: 5px; height: 50px;"> <!-- Adjust height as needed -->
                                    <div class="text-center">
                                        <h3 style="margin: 0;">
                                            <b>City Wise Donor Report</b>
                                        </h3>
                                        <h6 style="margin: 0;">
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body table-responsive ">
                                <table class="table table-bordered table-hover nowrap" id="example1">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Primary Contact No</th>
                                            <th>Alternate Contact No</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Birthday Date</th>
                                            <!-- <th>Anniversary Day</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $city_id = !empty($_GET['city_id']) ? $_GET['city_id'] : 0;

                                        $DonorWise = "SELECT d.*, c.city FROM donors d 
                                                        JOIN cities c ON d.city_id = c.id
                                                        where city_id = $city_id"; // Adjust the status as needed

                                        $resultDonorWise = $conn->query($DonorWise);
                                        if ($resultDonorWise->num_rows > 0) {
                                            $count = 1;
                                            while ($row = $resultDonorWise->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $count++ . "</td>";
                                                
                                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['primary_contact_no']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['alternate_contact_no']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['city']) . "</td>";
                                                echo "<td>" . date('d - F - Y', strtotime($row['date_of_birth'])) . "</td>";
                                                // echo "<td>" . date('d - F - Y', strtotime($row['marriage_date'])) . "</td>";

                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr>";
                                            echo "<td colspan='8' class='text-center' style='background-color: #faaa3a'>No records found</td>";
                                            echo "</tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
                        <?php }  ?>

                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>

<script>
     $(document).ready(function() {
        
        $('#city_id').select2({
            placeholder: "Select Donor's City",

        });

    });
    
</script>
<script>
    document.getElementById('clearButton').addEventListener('click', function() {
        // Reset the form
        document.getElementById('filterForm').reset();

        // Remove URL parameters
        window.location.href = window.location.pathname;
    });
</script>
<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>