<?php $current_page = "Donation Report"; // Set the current page title
require('includes/header.php');

$sql = "SELECT * FROM users"; // Adjust the status as needed

$result = $conn->query($sql);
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
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
    }
</style>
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
             <?php 
             
             include 'report_filters.php';
             
             ?>
            </div>
        </div>
    </section>

    <!--end Main content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>
<?php require('modal/donation_report_modal.php') ?>


<script>
    $(document).ready(function() {
        $('#donor_id').select2({
            placeholder: "Select Donor Name",

        });
        $('#donation_purpose_id').select2({
            placeholder: "Select Donation Purpose",

        });

    });

    function removeValidationDesign() {
        // Remove is-invalid class from all form inputs
        document.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });

        // Clear all error messages
        document.querySelectorAll('.text-danger').forEach(element => {
            element.textContent = '';
        });
    }

    function clearFormFields() {
        // Change modal title to Edit Donation Purpose
        $('.modalTitleDynamic').text('Donation Report');
        $('#user_id').val('')
        $('#action_type').val('add')
        $('#UserStore')[0].reset();
        removeValidationDesign()
    }
    $(document).ready(function() {
        // Hide all form sections initially
        $('.period_wise_donation').hide();
        $('.amount_wise_donation').hide();
        $('.donor_gift_history').hide();
        $('.purpose_wise_donation').hide();

        // Show the appropriate form section based on the selected report type
        $('#report_type').change(function() {
            var reportType = $(this).val();
            console.log('reportType', reportType);
            // Hide all form sections initially
            $('.period_wise_donation').hide();
            $('.amount_wise_donation').hide();
            $('.donor_gift_history').hide();
            $('.purpose_wise_donation').hide();

            // Show the selected form section
            if (reportType === 'period_wise_donation') {
                console.log('haao');
                $('.period_wise_donation').show();
            } else if (reportType === 'amount_wise_donation') {
                $('.amount_wise_donation').show();
            } else if (reportType === 'donor_gift_history') {
                $('.donor_gift_history').show();
            } else if (reportType === 'purpose_wise_donation') {
                $('.purpose_wise_donation').show();
            }
        });

        // Clear button functionality
        $('#clearButton').click(function() {
            $('#filterForm')[0].reset();
        });

        // Print button functionality
        $('#printButton').click(function(e) {
            e.preventDefault();
            window.print();
        });
    });
    $(document).ready(function() {
    // Hide all form sections initially
    $('.period_wise_donation').hide();
    $('.amount_wise_donation').hide();
    $('.donor_gift_history').hide();
    $('.purpose_wise_donation').hide();

    // Show the appropriate form section based on the selected report type
    $('#report_type').change(function() {
        var reportType = $(this).val();

        // Hide all form sections initially
        $('.period_wise_donation').hide();
        $('.amount_wise_donation').hide();
        $('.donor_gift_history').hide();
        $('.purpose_wise_donation').hide();

        // Show the selected form section
        if (reportType === 'period_wise_donation') {
            $('.period_wise_donation').show();
        } else if (reportType === 'amount_wise_donation') {
            $('.amount_wise_donation').show();
        } else if (reportType === 'donor_gift_history') {
            $('.donor_gift_history').show();
        } else if (reportType === 'purpose_wise_donation') {
            $('.purpose_wise_donation').show();
        }
    });

    // Handle form submission
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        
        var reportType = $('#report_type').val();
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        var url = 'donation_report.php?type=' + encodeURIComponent(reportType);
        
        // Append other parameters based on the selected report type
        if (reportType === 'Period Wise Donation') {
            url += '&from_date=' + encodeURIComponent(fromDate) + '&to_date=' + encodeURIComponent(toDate);
        } else if (reportType === 'Amount Wise Donation') {
            var amount = $('#amount').val();
            url += '&amount=' + encodeURIComponent(amount);
        } else if (reportType === 'Donor\'s Gift History') {
            var donorId = $('#donor_id').val();
            url += '&donor_id=' + encodeURIComponent(donorId);
        } else if (reportType === 'Purpose Wise Donation') {
            var purposeId = $('#donation_purpose_id').val();
            url += '&donation_purpose_id=' + encodeURIComponent(purposeId);
        }

        // Redirect to the constructed URL
        window.location.href = url;
    });

    // Clear button functionality
    $('#clearButton').click(function() {
        $('#filterForm')[0].reset();
    });

    // Print button functionality
    $('#printButton').click(function(e) {
        e.preventDefault();
        window.print();
    });
});

</script>