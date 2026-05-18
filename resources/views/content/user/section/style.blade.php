    <link rel="apple-touch-icon" href="apple-touch-icon.html">
        <!-- bootstrap v4 css -->
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
        <!-- font-awesome css -->
        <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
        <!-- animate css -->
        <link rel="stylesheet" type="text/css" href="css/animate.css">
        <!-- owl.carousel css -->
        <link rel="stylesheet" type="text/css" href="css/owl.carousel.css">
		<!-- slick css -->
        <link rel="stylesheet" type="text/css" href="css/slick.css">
        <!-- magnific popup css -->
        <link rel="stylesheet" type="text/css" href="css/magnific-popup.css">
		<!-- Offcanvas CSS -->
        <link rel="stylesheet" type="text/css" href="css/off-canvas.css">
		<!-- flaticon css  -->
        <link rel="stylesheet" type="text/css" href="fonts/flaticon.css">
		<!-- flaticon2 css  -->
        <link rel="stylesheet" type="text/css" href="fonts/fonts2/flaticon.css">
        <!-- rsmenu CSS -->
        <link rel="stylesheet" type="text/css" href="css/rsmenu-main.css">
        <!-- rsmenu transitions CSS -->
        <link rel="stylesheet" type="text/css" href="css/rsmenu-transitions.css">
        <!-- style css -->
        <link rel="stylesheet" type="text/css" href="style.css">
         <!-- Spacing css -->
        <link rel="stylesheet" type="text/css" href="css/spacing.css">
        <!-- responsive css -->
        <link rel="stylesheet" type="text/css" href="css/responsive.css">
        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
            <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
<!-- Bootstrap CSS -->



    <!-- Smooth Scroll CSS -->
<style>
    html {
        scroll-behavior: smooth;
    }


      .form-control {
        box-shadow: none;
        border-radius: 4px 0 0 4px;
        border: 1px solid #ccc;
    }

    .btn-primary {
        border-radius: 0 4px 4px 0;
    }

    form.d-flex input:focus {
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        border-color: #007bff;
    }
</style>







{{-- Custom CSS --}}
<style>
body {
    overflow-x: hidden;
}

/* Sidebar */
#sidebar-wrapper {
    width: 240px;
    margin-top: 56px; /* navbar height offset */
    transition: all 0.3s ease;
}

#wrapper.toggled #sidebar-wrapper {
    margin-left: -240px;
}

/* Sidebar Links */
.list-group-item {
    font-size: 15px;
    padding: 10px 15px;
    border: none;
}
.list-group-item:hover {
    background: #0d6efd !important;
    color: #fff !important;
}

/* Student Card */
.card-body p {
    font-size: 12px;
}
.card-body h4 {
    font-size: 14px;
}

/* Summary Cards */
.card h6 {
    font-size: 11px;
}
.card h3 {
    font-size: 18px;
}

/* Tables */
.table th, .table td {
    font-size: 11px;
    vertical-align: middle;
}

/* Responsive Layout */
@media (max-width: 992px) {
    #sidebar-wrapper {
        margin-left: -240px;
        position: fixed;
        z-index: 1050;
        top: 56px;
        left: 0;
        height: calc(100vh - 56px);
    }
    #wrapper.toggled #sidebar-wrapper {
        margin-left: 0;
    }
    #page-content-wrapper {
        padding-top: 70px;
    }
}

/* Very Small Devices */
/* @media (max-width: 360px) {
    .list-group-item { font-size: 14px; padding: 8px 12px; }
    .card-body p, .card-body h4 { font-size: 13px; }
    .table th, .table td { font-size: 12px; }
    img.rounded-circle { width: 55px !important; height: 55px !important; }
} */

/* Very Small Devices (up to 360px) */
@media (max-width: 360px) {
    .list-group-item { font-size: 14px; padding: 8px 12px; }
    .card-body p, .card-body h4 { font-size: 13px; }
    .table th, .table td { font-size: 12px; }
    img.rounded-circle { width: 55px !important; height: 55px !important; }
}

/* Ultra Small Devices (up to 330px) */
@media (max-width: 330px) {
    body {
        overflow-x: hidden; /* prevent side scroll */
    }

    /* Student info section */
    .card-body.d-flex {
        flex-direction: column !important;
        text-align: center;
    }

    .card-body.d-flex img.rounded-circle {
        margin-top: 10px;
        width: 50px !important;
        height: 50px !important;
    }

    /* Summary cards */
    .row.mb-4.text-center .col-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .card h3 {
        font-size: 18px;
    }

    .card h6 {
        font-size: 12px;
    }

    /* Table adjustments */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table th, .table td {
        font-size: 11px;
        padding: 6px;
        white-space: nowrap;
    }

    /* Buttons compact */
    .btn {
        padding: 4px 8px;
        font-size: 12px;
    }

    /* Header titles smaller */
    .card-header h5 {
        font-size: 14px;
    }

    /* Sidebar (if used) hidden by default */
    #sidebar-wrapper {
        width: 200px;
    }
}

</style>

