<style>
    /* primary btn css */
    .my-btn-primary-color {
        background-color: <?= BG_COLOR;
                            ?> !important;
        color: <?= TEXT_COLOR;
                ?> !important;
        border-color: <?= BG_COLOR;
                        ?> !important;
    }

    /* required fields css */
    .required {
        color: #f9c934;
    }


    /* links css */

    a {
        color: <?= TEXT_COLOR;
                ?>;

    }

    .nav-pills .nav-link:not(.active):hover {
        color: #000;
    }


    .page-item.active .page-link {
        color: <?= TEXT_COLOR;
                ?> !important;
        background-color: <?= BG_COLOR;
                            ?> !important;
        border-color: <?= BG_COLOR;
                        ?> !important;
    }

    a:hover {
        color: #000;
        text-decoration: none;
    }

    /* Sidebar Tab Sidebar css */

    .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active,
    .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
        background-color: <?= BG_COLOR;
                            ?> !important;
        color: <?= TEXT_COLOR;
                ?> !important;
    }

    /* nav tab css */
    .nav-pills .nav-link.active,
    .nav-pills .show>.nav-link {
        background-color: <?= BG_COLOR;
                            ?> !important;
        color: <?= TEXT_COLOR;
                ?> !important;


    }

    .nav-pills .nav-link {
        border-radius: <?= CARD_SHAPE;
                        ?> !important;
    }

    /*  card-body css */
    .curve-card {
        border-radius: <?= CARD_SHAPE;
                        ?> !important;

    }



    /*  Based BG-color css */
    .base-bg-color {
        background-color: <?= BG_COLOR;
                            ?> !important;
    }

    /*  Based text-color css */

    .base-text-color {
        color: <?= TEXT_COLOR;
                ?> !important;
    }

    /* Proile card css */
    .card-primary.card-outline {
        border-top: 3px solid<?= BG_COLOR;
                                ?> !important;
    }

    /* Multiple select options css */

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: <?= BG_COLOR;
                            ?> !important;
        border-color: <?= BG_COLOR;
                        ?> !important;
        color: <?= TEXT_COLOR;
                ?> !important;
        padding: 0 10px;
        margin-top: 0.31rem;
    }

    /* login css */

    .login-box,
    .register-box {
        width: 100% !important;
    }

    @media (max-width: 576px) {

        .login-box,
        .register-box {
            margin-top: 0;
            width: 100% !important;
        }
    }


    /* Add this CSS in your stylesheet or in a style tag in the head */
    .live-support-icon-container {
        position: fixed;
        bottom: 50px;
        right: 50px;
    }

    .live-support-icon {
        display: inline-block;
        background-color: #fff;
        /* Set background color to white */
        color: #3498db;
        /* Set text color to your preferred color */
        font-size: 24px;
        width: 60px;
        height: 60px;
        text-align: center;
        border-radius: 50%;
        line-height: 70px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* Add shadow effect */
        transition: box-shadow 0.3s ease;
        /* Smooth transition for the shadow effect */
    }

    .live-support-icon:hover {
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        /* Increase shadow on hover */
    }

    .icon {
        width: 24px;
        /* Adjust the width and height as needed */
        height: 24px;
    }


    .select2-container {

        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: auto;

    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;

    }


    .direct-chat-messages {
        -webkit-transform: translate(0, 0);
        transform: translate(0, 0);
        height: 400px;
        overflow: auto;
        padding: 10px;
    }
    
</style>