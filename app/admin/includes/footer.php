<?php

require('modal/donor_entry_modal.php');
require('modal/donor_edit_modal.php');
require('modal/donation_entry_modal.php');
require('modal/donor_detail_modal.php');
require('modal/donation_purpose_modal.php');

?>
<!-- Main Footer -->
<footer class="main-footer">
    <strong>&copy;<?php echo date("Y"); ?> <a href="<?= !empty(FOOTER_LABLE_LINKS) ? FOOTER_LABLE_LINKS : "#" ?>"><?= !empty(FOOTER_LABLE) ? FOOTER_LABLE : "Company Name" ?></a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.0
    </div>
</footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->


<!-- jQuery -->

<script src="<?= BASE_URL ?>assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?= BASE_URL ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?= BASE_URL ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>


<!-- daterangepicker -->
<script src="<?= BASE_URL ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= BASE_URL ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?= BASE_URL ?>assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?= BASE_URL ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= BASE_URL ?>assets/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="<?= BASE_URL ?>assets/dist/js/demo.js"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->


<!-- jquery-validation -->
<script src="<?= BASE_URL ?>assets/plugins/jquery-validation/jquery.validate.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/jquery-validation/additional-methods.min.js"></script>

<!-- <script src="<?= BASE_URL ?>/admin/includes/js/validation.js"></script> -->

<!-- dropzonejs -->
<!-- <script src="<?= BASE_URL ?>assets/plugins/dropzone/min/dropzone.min.js"></script> -->
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-encode.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-validate-size.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-image-exif-orientation.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-image-preview.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond-plugin-file-validate-type.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/File_Pond_uploader/filepond.min.js"></script>

<!-- DataTables & Plugins -->
<script src="<?= BASE_URL ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/jszip/jszip.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- Select2 -->
<script src="<?= BASE_URL ?>assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?= BASE_URL ?>assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<script src="<?= BASE_URL ?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Toastr -->
<script src="<?= BASE_URL ?>assets/plugins/toastr/toastr.min.js"></script>
<script src="<?= BASE_URL ?>assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<!-- Page specific script -->
<script>
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2();

        $("#example1").DataTable({
            "ajax": null, // Initialize DataTable without data
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false, 
            "pageLength": 100, // Set the number of records per page
            "buttons": [{
                    extend: 'colvis',
                    text: 'Column Visibility',
                    titleAttr: 'Toggle Column Visibility'
                }, {
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    titleAttr: 'Export to Excel'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: ':visible' // Only print visible columns
                    }
                }
            ]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        $("#donorsTable").DataTable({
            "ajax": null, // Initialize DataTable without data
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100, // Set the number of records per page
            "buttons": [{
                    extend: 'colvis',
                    text: 'Column Visibility',
                    titleAttr: 'Toggle Column Visibility'
                }, {
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    titleAttr: 'Export to Excel'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    titleAttr: 'Print',
                    exportOptions: {
                        columns: ':visible' // Only print visible columns
                    }
                }
            ]
        }).buttons().container().appendTo('#donorsTable_wrapper .col-md-6:eq(0)');


        $("#example2").DataTable({
            "ajax": null, // Initialize DataTable without data
            "responsive": false,
            "lengthChange": false,
            "autoWidth": false,
            "order": [
                [0, "desc"]
            ],
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        $('#donorDetailTable').DataTable({
            "ordering": false, // Disable ordering/sorting
            "pageLength": 50, // Page length set to 50 records per page
            "dom": 'Bfrtip', // Include buttons in the DataTable
            "buttons": [{
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    titleAttr: 'Export to Excel'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    titleAttr: 'Print'
                }
            ]
        }).buttons().container().appendTo('#donorDetailTable_wrapper .col-md-6:eq(0)');
    });

    $(function() {
        bsCustomFileInput.init();
    });
</script>



<?php
if (isset($current_page) && $current_page == 'Admin Dashboard') : ?>

    <script src="<?= BASE_URL ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/raphael/raphael.min.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
    <script src="<?= BASE_URL ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>

    <script src="<?= BASE_URL ?>assets/plugins/chart.js/Chart.min.js"></script>

    <script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard.js"></script>
    <script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard2.js"></script>
    <script src="<?= BASE_URL ?>assets/dist/js/pages/dashboard2.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var currentPage = '<?= $current_page; ?>';
            var reportPages = [
                'Period / Amount Wise Report',
                'Donor Wise Report',
                'Purpose Wise Report'
            ];
            if (reportPages.includes(currentPage)) {
                var parentLi = document.querySelector('li.nav-item.menu-open');
                if (parentLi) {
                    parentLi.classList.add('menu-is-opening', 'menu-open');
                    var navTreeview = parentLi.querySelector('.nav-treeview');
                    if (navTreeview) {
                        navTreeview.style.display = 'block';
                    }
                }
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var currentPage = '<?= $current_page; ?>';
            var DonorReportPages = [
                'City Wise Report',
                'Birth Day Date Report',
                'Donor Detail Report'
            ];
            if (DonorReportPages.includes(currentPage)) {
                var parentLi = document.querySelector('li.nav-item.menu-open');
                if (parentLi) {
                    parentLi.classList.add('menu-is-opening', 'menu-open');
                    var navTreeview = parentLi.querySelector('.nav-treeview');
                    if (navTreeview) {
                        navTreeview.style.display = 'block';
                    }
                }
            }
        });
    </script>

<?php endif; ?>

<script src="ajax/donor/donor.js"></script>
<script src="ajax/donation/donation.js"></script>
<script src="ajax/donation_purpose/donation_purpose.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (sessionStorage.getItem("darkMode") === "true") {
            setDarkMode(true);
        } else {
            setDarkMode(false);
        }
    });

    function toggleDarkMode() {
        const isDarkMode = document.body.classList.toggle("dark-mode");
        setDarkMode(isDarkMode);
        sessionStorage.setItem("darkMode", isDarkMode);
    }

    function setDarkMode(isDarkMode) {
        const mainHeader = document.querySelector(".main-header");
        const mainFooter = document.querySelector(".main-footer");

        if (isDarkMode) {
            document.body.classList.add("dark-mode");
            mainHeader.classList.remove("navbar-light", "navbar-white");
            mainHeader.classList.add("navbar-dark", "navbar-black");
            mainFooter.classList.add("dark-mode");
        } else {
            document.body.classList.remove("dark-mode");
            mainHeader.classList.remove("navbar-dark", "navbar-black");
            mainHeader.classList.add("navbar-light", "navbar-white");
            mainFooter.classList.remove("dark-mode");
        }
    }
</script>   
</body>

</html>