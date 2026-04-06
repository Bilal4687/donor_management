<!-- Main Sidebar Container -->
<?php
$report_pages = [
    'Period / Amount Wise Report',
    'Donor Wise Report',
    'Purpose Wise Report'
];
$menu_open = in_array($current_page, $report_pages) ? 'menu-is-opening menu-open' : '';

$donor_report_pages = [
    'City Wise Report',
    'Birth Day Date Report',
    'Donor Detail Report'
];
$menu_open_for_donor = in_array($current_page, $donor_report_pages) ? 'menu-is-opening menu-open' : '';
?>

<aside class="curve-card main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
        <img src="<?= BASE_URL ?>assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>" alt="App Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?= !empty(APP_NAME) ? APP_NAME : "NA" ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="image">
                <img src="../assets/uploads/logos/Aastha_Logo.ico" class="img-circle elevation-2" alt="User Image">
            </div>

            <div class="info">
                <a href="#" class="d-block">
                    <?php

                    if ($_SESSION['master_admin'] == 1) {
                    ?>
                        Master Admin User
                    <?php
                    } else {

                    ?>
                        User
                    <?php
                    }

                    ?>
                </a>
            </div>

        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?= ($current_page == 'User Dashboard') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>

                </li>



                <li class="nav-header">Transaction</li>
                <li class="nav-item">
                    <a href="donor.php"
                        class="nav-link <?= ($current_page == 'Donor') || ($current_page == 'Donor Details') ? 'active' : ''; ?>">
                        <i class="nav-icon fa-solid fa-user"></i>
                        <p>
                            Donor
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="member.php"
                        class="nav-link <?= ($current_page == 'Member') || ($current_page == 'Member Details') ? 'active' : ''; ?>">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>
                            Member
                        </p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="donation.php" class="nav-link <?= ($current_page == 'Donation Management List') || ($current_page == 'Donation List') ? 'active' : ''; ?>">
                        <!-- <i class="nav-icon fa-solid fa-list"></i> -->
                        <i class="nav-icon fa-solid fa-donate"></i>
                        <p>
                            Donation Entry
                        </p>
                    </a>
                </li>
               
                <li class="nav-header">Master</li>
                <li class="nav-item">
                    <a href="donation_purpose.php" class="nav-link <?= ($current_page == 'Donation Purpose Management List')  ? 'active' : ''; ?>">
                        <!-- <i class="nav-icon fa-solid fa-list"></i> -->
                        <i class="fa fa-diagram-project nav-icon"></i>
                        <p>
                            Donation Purpose
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link <?= ($current_page == 'User Management List') || ($current_page == 'User Management List') ? 'active' : ''; ?>">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>
                            User Management
                        </p>
                    </a>
                </li>
                <li class="nav-header">Report</li>
                <li class="nav-item <?= $menu_open; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file"></i>
                        <p>
                            Donation Report
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="<?= $menu_open ? 'display: block;' : 'display: none;'; ?>">
                        <li class="nav-item">
                            <a href="period_and_amount_wise_report.php" class="nav-link <?= ($current_page == 'Period / Amount Wise Report')  ? 'active' : ''; ?>" previewlistener="true">
                                <i class="fa-solid fa-calendar nav-icon"></i>
                                <p>Period / Amount Wise</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="donor_wise_report.php" class="nav-link <?= ($current_page == 'Donor Wise Report')  ? 'active' : ''; ?>" previewlistener="true">
                                <i class="far fa-solid fa-user nav-icon"></i>
                                <p>Donor Wise</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="purpose_wise_report.php" class="nav-link <?= ($current_page == 'Purpose Wise Report')  ? 'active' : ''; ?>" previewlistener="true">
                                <i class="fa fa-diagram-project nav-icon"></i>
                                <p>Purpose Wise</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item <?= $menu_open_for_donor; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-print"></i>
                        <p>
                            Donor Report
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview" style="<?= $menu_open_for_donor ? 'display: block;' : 'display: none;'; ?>">
                        <li class="nav-item">
                            <a href="city_wise_report.php" class="nav-link <?= ($current_page == 'City Wise Report')  ? 'active' : ''; ?>" previewlistener="true">
                                <i class="fa fa-solid fa-city nav-icon"></i>
                                <p>City Wise</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="birthday_report.php" class="nav-link <?= ($current_page == 'Birth Day Date Report')  ? 'active' : ''; ?>" previewlistener="true">
                                <i class="fa-solid fa-calendar nav-icon"></i>
                                <p>Birthday Wise</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="donor_detail_report.php" class="nav-link <?= ($current_page == 'Donor Detail Report')  ? 'active' : ''; ?>" previewlistener="true">

                                <i class="far fa-solid fa-user nav-icon"></i>
                                <p>Donors Detail</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-header">Setting</li>
                <li class="nav-item">
                    <a href="change_password.php" class="nav-link <?= ($current_page == 'Change Password')  ? 'active' : ''; ?>">
                        <!-- <i class="nav-icon fa-solid fa-list"></i> -->
                        <i class="fa fa-lock nav-icon"></i>
                        <p>
                            Change Password
                        </p>
                    </a>
                </li>
                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<!-- <script src="../config/GetSrcCount.js"></script>
<script>

function loadSupportRequestCount() {
    setInterval(function () {
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                // Parse the JSON respons
                var response = JSON.parse(this.responseText);
                
                    var isSupportRequestTabActive = document.querySelector('.nav-item a[href="support.php"]').classList.contains('active');
                    var badgeClass = isSupportRequestTabActive ? 'badge-dark' : 'badge-warning';
                if(response.SupportRequestCount == 0){
                    var content = '<span></span>';
                }else{
                    var content = '<span class="badge ' + badgeClass + ' right">' + response.SupportRequestCount + '</span>';
                }
                document.getElementById("GetSupportCount").innerHTML = content;
            }
        };
        xhttp.open("GET", "GetSupportCount.php", true);
        xhttp.send();
    }, 1000);
}

loadSupportRequestCount();

</script> -->