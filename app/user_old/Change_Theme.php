<?php
$current_page = "System Settings"; // Set the current page title 
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Include necessary files

// Fetch the last row from the theme_settings table
$sql = "SELECT * FROM theme_settings ORDER BY theme_id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of the last row
    $row = $result->fetch_assoc();
    $old_app_name = htmlspecialchars($row['app_name']);
    $old_app_logo_path = htmlspecialchars($row['app_logo_path']);
    $old_login_form_logo_path = htmlspecialchars($row['login_form_logo_path']);
    $old_footer_label = htmlspecialchars($row['footer_label']);
    $old_footer_label_links = htmlspecialchars($row['footer_label_links']);
    $old_bg_color = htmlspecialchars($row['bg_color']);
    $old_text_color = htmlspecialchars($row['text_color']);
    $old_card_shape = htmlspecialchars($row['card_shape']);
} else {
    echo "0 results";
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <?= $current_page ?>
                    </h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">
                            <?= $current_page ?>
                        </li>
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
                    <div class="card curve-card">
                        <div class="card-header">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#edittheme" data-toggle="tab">Edit
                                        Theme</a></li>
                                <li class="nav-item"><a class="nav-link" href="#edittheme" data-toggle="tab">Edit
                                        Other Settings</a></li>
                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane">
                                    <form id="changeThemeForm" class="custom-form quickForm" enctype="multipart/form-data" method="POST" action="actions/change-theme/change_theme_action.php">
                                        <div class="form-group">
                                            <label for="app_name">App Name</label>
                                            <input type="text" class="form-control" id="app_name" name="app_name"
                                                value="<?= $old_app_name ?>">
                                        </div>
                                        <div class="form-group row">
                                            <label for="app_logo_path" class="col-sm-3 col-form-label">App Logo
                                                Image</label>
                                            <div class="col-sm-9">
                                                <img src="<?= BASE_URL . 'assets/uploads/logos/' . $old_app_logo_path ?>"
                                                    alt="App Logo" style="max-width: 100px;">
                                                <input type="file" class="form-control-file" id="app_logo_path"
                                                    name="app_logo_path">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="login_form_logo_path" class="col-sm-3 col-form-label">Login Form
                                                Logo Image</label>
                                            <div class="col-sm-9">
                                                <img src="<?= BASE_URL . 'assets/uploads/logos/' . $old_login_form_logo_path ?>"
                                                    alt="Login Form Logo" style="max-width: 100px;">
                                                <input type="file" class="form-control-file" id="login_form_logo_path"
                                                    name="login_form_logo_path">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_label">Footer Label</label>
                                            <input type="text" class="form-control" id="footer_label"
                                                name="footer_label" value="<?= $old_footer_label ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_label_links">Footer Label Links</label>
                                            <input type="text" class="form-control" id="footer_label_links"
                                                name="footer_label_links" value="<?= $old_footer_label_links ?>">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="bg_color">Background Color</label>
                                                    <div class="input-group">
                                                        <input type="color" class="form-control" id="bg_color"
                                                            name="bg_color" value="<?= $old_bg_color ?>">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="bg_color_label">
                                                                <?= $old_bg_color ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="text_color">Text Color</label>
                                                    <div class="input-group">
                                                        <input type="color" class="form-control" id="text_color"
                                                            name="text_color" value="<?= $old_text_color ?>">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text" id="text_color_label">
                                                                <?= $old_text_color ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="card_shape">Card Shape</label>
                                            <select class="form-control" id="card_shape" name="card_shape">
                                                <option value="<?= $old_card_shape ?>">
                                                    <?= $old_card_shape ?>
                                                </option>
                                                <option value="25px 0 25px 0px">Shape 1</option>
                                                <option value="25px 25px 25px 25px">Shape 2</option>
                                                <option value="38px 38px 10px 38px">Shape 3</option>
                                                <option value="0 1rem 4rem 0">Shape 4</option>
                                            </select>
                                        </div>
                                        <div class="card-footer">
                                            <button type="submit" name="SaveThemeSetting" id="SaveThemeSetting" class="btn btn-md btn-primary my-btn-primary-color">Save</button>
                                            <button type="submit" id="reset" name="reset"
                                                class="btn btn-md btn-primary my-btn-primary-color">Reset
                                                Default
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
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php require('includes/footer.php'); ?>


<?php
if (isset($_SESSION['alert_flag']) && $_SESSION['alert_flag']) {
?>
  <script>
    Swal.fire({
      title: "<?php echo $_SESSION['alert_message'] ?>",
      icon: "<?php echo ($_SESSION['alert_message'] && strpos($_SESSION['alert_message'], 'Success') !== false) ? 'success' : 'error'; ?>",
      button: "Ok",
    });
  </script>
<?php
  unset($_SESSION['alert_flag']);
  unset($_SESSION['alert_message']);
}
?>