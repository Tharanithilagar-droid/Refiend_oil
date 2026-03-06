<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dolab : Dolab Personal Banking Admin Bootstrap 5 Template">
    <meta property="og:title" content="Dolab : Dolab Personal Banking Admin Bootstrap 5 Template">
    <meta property="og:description" content="Dolab : Dolab Personal Banking Admin Bootstrap 5 Template">
    <meta property="og:image" content="social-image.png">
    <meta name="format-detection" content="telephone=no">

    <!-- PAGE TITLE HERE -->
    <title>REFINED OIL ADMIN</title>

    <!-- FAVICONS ICON -->
    <link rel="shortcut icon" type="assets/assets/image/png" href="assets/assets/images/logo.png">
    <link href="assets/assets/vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet">
    <link href="assets/assets/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="assets/assets/vendor/jquery-autocomplete/jquery-ui.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="assets/assets/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <!-- <link href="assets/assets/vendor/jquery-autocomplete/jquery-ui.css" rel="stylesheet"> -->
    <!-- <link href="assets/assets/css/style.css" rel="stylesheet"> -->

    <!-- Style css -->

    <link href="assets/assets/css/style.css" rel="stylesheet">

</head>

<body>
       
    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader" style="background-color: rgb(1 29 84);">
        <div class="inner">
            <span>Loading </span>
            <div class="loading">
            </div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header" style="    background-color: #EE4726;">
            <a href="Dashboard" class="brand-logo" style="color: #EE4726;">
                <div class="logo">
                    <img class="logo-abbr" src="assets/assets/images/logo.png" alt=""
                        style="width: 100%;margin-top:12%;">

                    {{-- KAMATCHY REFINED OIL </h1> --}}

                </div>

            </a>
            <div class="nav-control" >
                <div class="hamburger" style="background-color: rgb(138, 136, 136);">
                    <span class="line"></span>
                    <span class="line"></span>
                    <span class="line"></span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4"
                            d="M16.7548 0.333313H20.7051C22.341 0.333313 23.6667 1.67014 23.6667 3.31994V7.30359C23.6667 8.95339 22.341 10.2902 20.7051 10.2902H16.7548C15.1188 10.2902 13.7932 8.95339 13.7932 7.30359V3.31994C13.7932 1.67014 15.1188 0.333313 16.7548 0.333313Z"
                            fill="white" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M3.29492 0.333313H7.24522C8.8812 0.333313 10.2068 1.67014 10.2068 3.31994V7.30359C10.2068 8.95339 8.8812 10.2902 7.24522 10.2902H3.29492C1.65894 10.2902 0.333313 8.95339 0.333313 7.30359V3.31994C0.333313 1.67014 1.65894 0.333313 3.29492 0.333313ZM3.29492 13.7097H7.24522C8.8812 13.7097 10.2068 15.0466 10.2068 16.6964V20.68C10.2068 22.3287 8.8812 23.6666 7.24522 23.6666H3.29492C1.65894 23.6666 0.333313 22.3287 0.333313 20.68V16.6964C0.333313 15.0466 1.65894 13.7097 3.29492 13.7097ZM20.705 13.7097H16.7547C15.1188 13.7097 13.7931 15.0466 13.7931 16.6964V20.68C13.7931 22.3287 15.1188 23.6666 16.7547 23.6666H20.705C22.341 23.6666 23.6666 22.3287 23.6666 20.68V16.6964C23.6666 15.0466 22.341 13.7097 20.705 13.7097Z"
                            fill="white" />
                    </svg>

                </div>
            </div>

        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Chat box start
        ***********************************-->
        <div class="chatbox">
            <div class="chatbox-close"></div>
            <div class="custom-tab-1">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#chat">Chat</a>
                    </li>
                </ul>

            </div>
        </div>
        <!--**********************************
            Chat box End
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content" >
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="dashboard_bar" style="color: black">
                                 DASHBOARD
                            </div>
                        </div>

                        <div class="dropdown header-profile2 ">

                            <a class="nav-link user-profile" href="javascript:void(0);" role="button"
                                data-bs-toggle="dropdown" style="background-color: #EE4726;">
                                <div class="header-info2 d-flex align-items-center"
                                    style="background-color: #EE4726;">
                                    <img src="assets/assets/images/admin.jpg" alt="">
                                    <div class="d-flex align-items-center sidebar-info">
                                        <div class="user-info">
                                            <span class="font-w500 d-block  fs-5 text-white" style="color: black">ADMIN</span>
                                            <small class="text-end font-w400" style="color: black"><?php echo session()->get('username'); ?></small>
                                        </div>
                                        <svg width="14" height="8" viewBox="0 0 14 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.8334 1.08331L7.00002 6.91665L1.16669 1.08331" stroke="#063AC1"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>

                                    </div>

                                </div>
                            </a>
                            <div class="dropdown-menu profile dropdown-menu-end" style="background-color: #EE4726;">

                               <a href="edit_profile" class="dropdown-item ai-icon">
                                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
</svg>
                                    <span class="ms-2" style="color: #ffff">Profile</span>
                                </a>
                                
                                 <a href="logout" class="dropdown-item ai-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" color:"#FFFFFF"
                                        height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    <span class="ms-2" style="color: #ffff">Logout </span>
                                </a>
                                

                            </div>

                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="dlabnav" style="background-color: #EE4726;">
            <div class="dlabnav-scroll">
    
                <ul class="metismenu" id="menu" style="--linear:#EC3325">

                    <li><a href="Dashboard" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Home.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li><a href="login_details" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/User.svg" alt="" style="color: #FFFFFF">
                            
                            <span class="nav-text">Employees</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="has-arrow" href="#sidebarDashboards7" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards7">
                            <img src="assets/assets/icons/Attendance-1.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Attendance</span>
                        </a>
                        <div class="collapse menu-dropdown" id="sidebarDashboards7" style="margin-left:10%;">
                            <ul class="nav nav-sm flex-column" >
                                <li class="nav-item">
                                    <a href="punchin" class="nav-link" data-key="t-crm">RSM</a>
                                </li>
                                <li class="nav-item">
                                    <a href="sr_punch" class="nav-link" data-key="t-crm">SR</a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--    <a href="rsm_leave_details" class="nav-link" data-key="t-crm">RSM Leave </a>-->
                                <!--</li>-->
                            </ul>
                        </div>
                    </li>
                

                    <li><a href="owner_details" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/Distributor.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Distributor</span>
                        </a>
                    </li>

                    <li><a href="outlet_detail" aria-expanded="false" style="font-size: 15px;">
                           <img src="assets/assets/icons/Oultlet.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Outlet Onboard</span>
                        </a>
                    </li>


                    <li><a href="distributor" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/Stock.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Distributor Order &ensp;&ensp;&ensp;&ensp; Taking</span>
                        </a>
                    </li>

                     <li><a href="stock_detail" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/Stock.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Distributor Stock</span>
                        </a>
                    </li>
                    
                    <li><a href="outlet" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/Store.svg" alt="" style="color: #FFFFFF">
                        <span class="nav-text">Outlet Stock</span>
                    </a>
                </li>

                    <li><a href="product" aria-expanded="false" style="font-size: 15px;">
                         
                            <img src="assets/assets/icons/Product.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Product</span>
                        </a>
                    </li>

                    {{-- <li><a href="stock_distributor" aria-expanded="false" style="font-size: 15px;">
                            <i class="fa-solid fa-file-invoice"></i>&nbsp;&nbsp;&nbsp;
                            <span class="nav-text">Stock Updated</span>
                        </a>
                    </li> --}}

                    <li><a href="team_manage" aria-expanded="false" style="font-size: 15px;">
                        <img src="assets/assets/icons/Team%20Manage.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Team Manager</span>
                        </a>
                    </li>
                    
                    <li><a href="district" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Beat.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">District</span>
                        </a>
                    </li>
                        <li><a href="area" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Beat.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Area</span>
                        </a>
                    </li>
                    
                    <li><a href="attandance" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Beat.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Beat</span>
                        </a>
                    </li>
                    
                                        <li><a href="scheme" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Beat.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Scheme</span>
                        </a>
                    </li>
                    
                    <!--                    <li><a href="claimes" aria-expanded="false" style="font-size: 15px;">-->
                    <!--         <img src="assets/assets/icons/Beat.svg" alt="" style="color: #FFFFFF">-->
                    <!--        <span class="nav-text">Claims</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    
                    
                                       
                    <!--<li><a href="assign_srtask" aria-expanded="false" style="font-size: 15px;">-->
                    <!--         <img src="assets/assets/icons/Task.svg" alt="" style="color: #FFFFFF">-->
                    <!--        <span class="nav-text">Task</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    
                      <li class="nav-item">
                            <a class="has-arrow" href="#sidebarDashboards2" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards2">
                               <img src="assets/assets/icons/Task.svg" alt="" style="color: #FFFFFF">
                                <span class="nav-text">Task</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarDashboards2">
                                <ul class="nav nav-sm flex-column">
                                     <li class="nav-item">
                                        <a href="rsm_target_assign" class="nav-link" data-key="t-crm">RSM Task</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="assign_srtask" class="nav-link" data-key="t-crm">SR Task</a>
                                    </li>
                                    
                                   
                                </ul>
                            </div>
                        </li>
                    <li><a href="issue" aria-expanded="false" style="font-size: 15px;">
                             <img src="assets/assets/icons/Task.svg" alt="" style="color: #FFFFFF">
                            <span class="nav-text">Raise Issue</span>
                        </a>
                    </li>
                    <!--<li class="nav-item">-->
                    <!--        <a class="has-arrow" href="#sidebarDashboards1" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards1">-->
                    <!--            <img src="assets/assets/icons/Sales%20Reports.svg" alt="" style="color: #FFFFFF">-->
                    <!--            <span class="nav-text">Sales Report</span>-->
                    <!--        </a>-->
                    <!--        <div class="collapse menu-dropdown" id="sidebarDashboards1">-->
                    <!--            <ul class="nav nav-sm flex-column">-->
                    <!--                <li class="nav-item">-->
                    <!--                    <a href="#" class="nav-link" data-key="t-crm">RSM Overall Order Value</a>-->
                                    <!--distributor_order_report-->
                    <!--                </li>-->
                    <!--                <li class="nav-item">-->
                    <!--                    <a href="#" class="nav-link" data-key="t-crm">SR Overall Order Value</a>-->
                                    <!--rsm_order_report-->
                    <!--                </li>-->
                    <!--            </ul>-->
                    <!--        </div>-->
                    <!--    </li>-->
                </ul>
            </div>
        </div>

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body" style="background-color:#F8F8F8">

            <!--**********************************
            Sidebar end
        ***********************************-->
            @yield('content')

        </div>

    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="assets/assets/vendor/global/global.min.js"></script>
    <script src="assets/assets/vendor/chart.js/Chart.bundle.min.js"></script>
    <script src="assets/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>
    <!-- Apex Chart -->
    <script src="assets/assets/vendor/apexchart/apexchart.js"></script>
    <!-- Chart piety plugin files -->
    <script src="assets/assets/vendor/peity/jquery.peity.min.js"></script>
    <!-- Chartist -->
    <script src="assets/assets/vendor/chartist/js/chartist.min.js"></script>
    <script src="assets/assets/vendor/jquery-autocomplete/jquery-ui.js"></script>
    <!-- <script src="./js/dashboard/dashboard-2.js"></script> -->
    <!-- Dashboard 1 -->
    <script src="assets/assets/js/dashboard/dashboard-1.js"></script>
    <script src="assets/assets/js/custom.min.js"></script>
    <script src="assets/assets/js/dlabnav-init.js"></script>
    <script src="assets/assets/js/demo.js"></script>
    <script src="assets/assets/js/styleSwitcher.js"></script>


    <!-- Datatable -->
    <script src="assets/assets/vendor/datatables/js/jquery.dataTables.min.js"></script>
    <script src="assets/assets/js/plugins-init/datatables.init.js"></script>

    <!-- <script src="assets/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script> -->
    <!-- <script src="assets/assets/vendor/jquery-autocomplete/jquery-ui.js"></script>  -->

    <!-- <script src="assets/assets/js/custom.min.js"></script> -->
    <!-- <script src="assets/assets/js/dlabnav-init.js"></script> -->
    <!-- <script src="assets/assets/js/demo.js"></script> -->
    <!-- <script src="assets/assets/js/styleSwitcher.js"></script> -->

</body>

</html>
