<?php require '../config/database.php'; ?>
<?php require '../config/theme_settings.php'; ?>

<?php
require_once '../middleware/authMiddleware.php';

// Call the middleware function to check if the user is logged in
checkLoggedInUser();

// Check if the user has the "Admin" role
checkUserRole(['Super Admin']);
?>
<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= APP_NAME ?> | <?= isset($current_page) ? $current_page : "Dashboard"; ?></title>

    <link rel="shortcut icon" href="<?= BASE_URL ?>assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>" type="image/x-icon">
    <link rel="icon" href="<?= BASE_URL ?>assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>" type="image/x-icon">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/dist/css/adminlte.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/summernote/summernote-bs4.min.css">

    <!-- dropzonejs FilePondjs -->
    <!-- <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/dropzone/min/dropzone.min.css"> -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-image-preview.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">


    <!-- Toastr -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/toastr/toastr.min.css">


    <?php require('css/custom_styles.php')  ?>
    <style>
        @media print {

            #filterForm,
            .action-column {
                display: none;
            }
        }

        body {
            background-color: white;
            color: black;
        }

        .dark-mode {
            background-color: black;
            color: white;
        }

        .navbar-light {
            background-color: white;
            color: black;
        }

        .navbar-dark {
            background-color: black;
            color: white;
        }

        .navbar-white {
            background-color: white;
        }

        .navbar-black {
            background-color: black;
        }

        .main-footer {
            background-color: white;
            color: black;
        }

        .main-footer.dark-mode {
            background-color: black;
            color: white;
        }

        .content-wrapper {
            background: linear-gradient(to bottom left, rgba(174, 174, 146, 1) 0%, rgba(49, 49, 25, 1) 100%);
        }
    </style>
</head>


<body class="hold-transition layout-top-nav">
    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "Aastha_Logo.ico" ?>" alt="App logo" height="80" width="80">
    </div>
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
            <div class="container-fluid">
                <a href="index.php" class="navbar-brand">
                    <img src="<?= BASE_URL ?>assets/uploads/logos/Aastha_Logo.ico" class="img-circle elevation-2" style="width: 2rem; height:auto;" alt="User Image">
                    <span class="brand-text font-weight-light"><strong>Aastha Foundation</strong></span>
                </a>

                <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                    <!-- Left navbar links -->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <strong><i class="fa-solid fa-house-chimney"></i><span> Home</span></strong>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><strong>Transaction</strong></a>
                            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                                <li>
                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target=".donation_entry_modal"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                        Donation Entry
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="dropdown-item" data-toggle="modal" data-target=".donor_entry_modal" onclick="clearFormFields()"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                        Add Donor
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><strong>Reports</strong></a>
                            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                                <li><a href="donation_report.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Donation Report </a></li>
                                <li><a href="donor_report.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Donor Report</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><strong>Master</strong></a>
                            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                                <li><a href="donation_purpose.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Donation Purpose Management </a></li>
                                <li><a href="donor.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Donor Management</a></li>
                                <li><a href="donation.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Donation Management</a></li>
                                <li><a href="users.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">User Management</a></li>
                                <!-- <li><a href="#" class="dropdown-item">Donation Entry Edit</a></li> -->
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><strong>Manage</strong></a>
                            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                                <li><a href="trash.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Trash </a>
                                
                                </li>
                                <li><a href="login_activity.php" class="dropdown-item"
                                        onmouseover="this.style.backgroundColor='#a6a68a'; this.style.color='white';"
                                        onmouseout="this.style.backgroundColor=''; this.style.color='';">Logs</a></li>
                                <!-- <li><a href="#" class="dropdown-item">Donation Entry Edit</a></li> -->
                            </ul>
                        </li>

                        <!-- <li class="nav-item dropdown">
                            <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><strong>Setting</strong></a>
                            <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                                <li><a href="#" class="dropdown-item">Change Password </a></li>
                            </ul>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a href="<?= BASE_URL ?>logout.php" class="nav-link"><strong>Logout</strong></a>
                        </li> -->

                    </ul>

                    <!-- SEARCH FORM -->
                    <form class="form-inline ml-0 ml-md-3">
                        <div class="input-group input-group-sm">
                            <!-- <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search"> -->
                            <!-- <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    </div> -->
                        </div>
                    </form>
                </div>

                <!-- Right navbar links -->
                <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                    <!-- Messages Dropdown Menu -->


                    <!-- Notifications Dropdown Menu -->


                    <!-- <a class="nav-link" href="#" role="button">
                        <button class="btn btn-sm btn-secondary" onclick="toggleDarkMode()">Toggle dark mode</button>
                    </a> -->
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="modal" data-target=".donation_entry_modal" data-widget="control-sidebar" data-slide="true" href="../../logout.php" role="button">
                            <strong> <span>Add Donation</span></strong>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>logout.php" class="nav-link"> 
                            <strong><i class="fas fa-sign-out"></i><span> Logout</span></strong>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- /.navbar -->

        <!-- Content Wrapper. Contains page content -->