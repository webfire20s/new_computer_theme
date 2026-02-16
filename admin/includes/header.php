<?php
if (session_status() === PHP_SESSION_NONE) {
    // Secure session cookies to prevent JavaScript access (XSS) and ensure HTTPS
    session_start([
        'cookie_httponly' => true,
        'cookie_secure'   => isset($_SERVER['HTTPS']), 
        'use_strict_mode' => true
    ]);
}

require 'config.php';
date_default_timezone_set('Asia/Kolkata');

/**
 * 1. SECURE SESSION VALIDATION
 */
// ... line 17 ...
if (isset($_SESSION['admin']['id']) && isset($_SESSION['admin']['session_id'])) {
    $admin_id = $_SESSION['admin']['id'];
    $session_id = $_SESSION['admin']['session_id'];

    $stmt = $con->prepare("SELECT id FROM check_session WHERE user_id = ? AND session_id = ?");
    $stmt->bind_param("is", $admin_id, $session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        session_destroy();
        header('Location: login.php');
        exit();
    }
    $stmt->close(); // This was likely missing or placed after the brace
} else { // <--- Line 33 is here
    session_destroy();
    header('Location: login.php');
    exit();
}


/**
 * 2. LOAD SETTINGS SECURELY
 */
$setting = [];
$set = $con->query("SELECT type, value FROM setting");
if ($set) {
    while ($rr = $set->fetch_assoc()) {
        $setting[$rr['type']] = $rr['value'];
    }
}

/**
 * 3. HELPER FUNCTIONS
 */

// Secure Redirect
function redirect($page = 'index.php') {
    // Using header instead of JS for faster/more secure server-side redirection
    if (!headers_sent()) {
        header("Location: $page");
    } else {
        echo '<script>location.href = "'.htmlspecialchars($page).'";</script>';
    }
    exit();
}

// Get Setting with XSS Protection
function getSetting($key, $default = '') {
    global $setting;
    return isset($setting[$key]) ? htmlspecialchars($setting[$key]) : $default;
}

// Define Admin Type Constant
define('ADMIN_TYPE', $_SESSION['admin']['type'] ?? 'Guest');

/**
 * 4. ENHANCED PERMISSION SYSTEM
 */
function permission($name, $type = ADMIN_TYPE) {
    global $con;
    
    if ($type === 'Admin') {
        return true;
    }

    // Use prepared statement for permission check
    $stmt = $con->prepare("SELECT permissions FROM login_permission WHERE type = ?");
    $stmt->bind_param("s", $type);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $permissions = json_decode($row['permissions'], true); // true for associative array
        
        return is_array($permissions) && in_array($name, $permissions);
    }
    
    return false;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin | Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin | Dashboard</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <link rel="stylesheet" href="assets/css/theme.min.css">

  <link rel="stylesheet" href="assets/vendors/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/vendors/css/feather.min.css">
  <link rel="stylesheet" href="assets/vendors/css/bsicon.min.css">
  <link rel="stylesheet" href="assets/vendors/css/animate.min.css">
  
  <link rel="stylesheet" href="assets/vendors/css/datepicker.min.css">
  <link rel="stylesheet" href="assets/vendors/css/daterangepicker.min.css">
  <link rel="stylesheet" href="assets/vendors/css/dataTables.bs5.min.css">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
  <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>-->
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.3/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.3/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready( function () {
            $('#myTable').DataTable();
        } );
    </script>
    <style>
        .myInput,.myInput:active{
            border: none;
            font-weight: bold;
            width:100%;
        }
        
        /* Ensure the sidebar content container allows scrolling */
        .nxl-navigation .navbar-content {
            height: calc(100vh - 70px); /* Subtracts the height of your Logo/Header area */
            position: relative;
            overflow-y: auto;           /* Adds the scrollbar when content is too long */
            overflow-x: hidden;         /* Prevents horizontal shifting */
        }

        /* Optional: Make the scrollbar look cleaner (modern browsers) */
        .nxl-navigation .navbar-content::-webkit-scrollbar {
            width: 10px;
        }

        .nxl-navigation .navbar-content::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="nxl-has-header">
    <div class="wrapper">

        <header class="nxl-header">
            <div class="header-left d-flex align-items-center gap-14">
                <div class="header-wrapper">
                    <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                        <i class="feather-menu"></i>
                    </a>

                    <div class="nxl-h-item">
                        <a href="index.php" class="nxl-logo">
                            <div class="logo-lg">
                                <span style="font-size: 20px; color: var(--primary-color);"><b>Admin</b>LTE</span>
                            </div>
                            <div class="logo-sm">
                                <span style="font-size: 18px; color: var(--primary-color);"><b>A</b>LT</span>
                            </div>
                        </a>
                    </div>
                </div>
                

        <!-- Header Navbar: style can be found in header.less -->
        <div class="header-right-side ms-auto">
                <div class="d-flex align-items-center">

                    <div class="dropdown nxl-h-item">
                        <a class="nxl-head-link" data-bs-toggle="dropdown" data-bs-toggle="offcanvas" data-bs-target="#offcanvasActivity" href="#" role="button" data-bs-auto-close="outside">
                            <i class="feather-mail"></i>
                            <span class="badge bg-success nxl-h-badge">4</span>
                        </a>
                        
                        <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-message-dropdown">
                            <div class="dropdown-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6 class="text-dark fw-bold mb-0">Messages</h6>
                                    <span class="badge bg-soft-success text-success">You have 4 messages</span>
                                </div>
                            </div>
                            
                            <div class="dropdown-divider"></div>
                            
                            <div class="nxl-message-container" style="max-height: 350px; overflow-y: auto;">
                                
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-image">
                                            <img src="dist/img/user2-160x160.jpg" class="img-fluid rounded-circle" alt="User Image">
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h6 class="fs-13 fw-semibold mb-0">Support Team</h6>
                                                <small class="text-muted"><i class="feather-clock me-1"></i>5 mins</small>
                                            </div>
                                            <p class="fs-12 text-muted mb-0">Why not buy a new awesome theme?</p>
                                        </div>
                                    </div>
                                </a>

                                <a href="javascript:void(0);" class="dropdown-item border-top">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-image">
                                            <img src="dist/img/user3-128x128.jpg" class="img-fluid rounded-circle" alt="User Image">
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h6 class="fs-13 fw-semibold mb-0">AdminLTE Design Team</h6>
                                                <small class="text-muted"><i class="feather-clock me-1"></i>2 hours</small>
                                            </div>
                                            <p class="fs-12 text-muted mb-0">Why not buy a new awesome theme?</p>
                                        </div>
                                    </div>
                                </a>

                                <a href="javascript:void(0);" class="dropdown-item border-top">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-image">
                                            <img src="dist/img/user4-128x128.jpg" class="img-fluid rounded-circle" alt="User Image">
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <h6 class="fs-13 fw-semibold mb-0">Developers</h6>
                                                <small class="text-muted"><i class="feather-clock me-1"></i>Today</small>
                                            </div>
                                            <p class="fs-12 text-muted mb-0">Why not buy a new awesome theme?</p>
                                        </div>
                                    </div>
                                </a>

                            </div>
                            
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item text-primary text-center fs-11 fw-bold text-uppercase">See All Messages</a>
                        </div>
                    </div>

            <!-- Notifications: style can be found in dropdown.less -->
            <div class="dropdown nxl-h-item">
                <a class="nxl-head-link" data-bs-toggle="dropdown" href="#" role="button" data-bs-auto-close="outside">
                    <i class="feather-bell"></i>
                    <span class="badge bg-warning nxl-h-badge">10</span>
                </a>
                
                <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-dropdown">
                    <div class="dropdown-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="text-dark fw-bold mb-0">Notifications</h6>
                            <span class="badge bg-soft-warning text-warning">10 New</span>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    
                    <div class="nxl-notifications-container" style="max-height: 350px; overflow-y: auto;">
                        
                        <a href="javascript:void(0);" class="dropdown-item">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text bg-soft-info text-info">
                                    <i class="feather-users"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fs-13 fw-semibold text-dark">5 new members joined today</div>
                                    <small class="text-muted">Membership update</small>
                                </div>
                            </div>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item border-top">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text bg-soft-warning text-warning">
                                    <i class="feather-alert-triangle"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fs-13 fw-semibold text-dark text-truncate" style="max-width: 200px;">
                                        Very long description here that may not fit...
                                    </div>
                                    <small class="text-muted">System Alert</small>
                                </div>
                            </div>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item border-top">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text bg-soft-success text-success">
                                    <i class="feather-shopping-cart"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fs-13 fw-semibold text-dark">25 sales made</div>
                                    <small class="text-muted">Financial report</small>
                                </div>
                            </div>
                        </a>

                        <a href="javascript:void(0);" class="dropdown-item border-top">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text bg-soft-danger text-danger">
                                    <i class="feather-user"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fs-13 fw-semibold text-dark">You changed your username</div>
                                    <small class="text-muted">Security update</small>
                                </div>
                            </div>
                        </a>

                    </div>
                    
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-primary text-center fs-11 fw-bold text-uppercase">View All Notifications</a>
                </div>
            </div>>
            <!-- Tasks: style can be found in dropdown.less -->
            <div class="dropdown nxl-h-item">
                <a class="nxl-head-link" data-bs-toggle="dropdown" href="#" role="button" data-bs-auto-close="outside">
                    <i class="feather-flag"></i>
                    <span class="badge bg-danger nxl-h-badge">9</span>
                </a>
                
                <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-tasks-dropdown">
                    <div class="dropdown-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="text-dark fw-bold mb-0">Tasks</h6>
                            <span class="badge bg-soft-danger text-danger">9 Pending</span>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    
                    <div class="nxl-tasks-container p-3" style="max-height: 350px; overflow-y: auto;">
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fs-12 fw-semibold text-dark">Design some buttons</span>
                                <small class="text-muted">20%</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fs-12 fw-semibold text-dark">Create a nice theme</span>
                                <small class="text-muted">40%</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fs-12 fw-semibold text-dark">Some task I need to do</span>
                                <small class="text-muted">60%</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fs-12 fw-semibold text-dark">Make beautiful transitions</span>
                                <small class="text-muted">80%</small>
                            </div>
                            <div class="progress" style="height: 5px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                    </div>
                    
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-primary text-center fs-11 fw-bold text-uppercase">View All Tasks</a>
                </div>
            </div>
            <!-- User Account: style can be found in dropdown.less -->
            <div class="dropdown nxl-h-item">
                <a href="javascript:void(0);" data-bs-toggle="dropdown" role="button" class="nxl-head-link" data-bs-auto-close="outside">
                    <img src="theme/dist/img/user2-160x160.jpg" alt="user-image" class="img-fluid rounded-circle nxl-head-avatar">
                    <span class="d-none d-sm-inline-block ms-2 fw-semibold">Admin</span>
                </a>
                
                <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown">
                    <div class="dropdown-header">
                        <div class="d-flex align-items-center">
                            <img src="theme/dist/img/user2-160x160.jpg" alt="user-image" class="img-fluid rounded-circle avatar-md me-3">
                            <div>
                                <h6 class="text-dark mb-0">Admin</h6>
                                <small class="text-muted">Member since Feb. 2020</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    <div class="d-flex align-items-center justify-content-around p-2 text-center">
                        <div>
                            <h6 class="mb-0 fs-12 fw-bold">1.2k</h6>
                            <a href="#" class="fs-11 text-muted">Followers</a>
                        </div>
                        <div>
                            <h6 class="mb-0 fs-12 fw-bold">450</h6>
                            <a href="#" class="fs-11 text-muted">Sales</a>
                        </div>
                        <div>
                            <h6 class="mb-0 fs-12 fw-bold">800</h6>
                            <a href="#" class="fs-11 text-muted">Friends</a>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="feather-user me-2"></i>
                        <span>Profile</span>
                    </a>
                    <a href="logout.php" class="dropdown-item text-danger">
                        <i class="feather-log-out me-2"></i>
                        <span>Sign out</span>
                    </a>
                </div>
            </div>
            <div class="nxl-h-item">
                <a href="javascript:void(0);" class="nxl-head-link" data-bs-toggle="offcanvas" data-bs-target="#offcanvasActivity" data-toggle-layout-settings="open">
                    <i class="feather-settings"></i>
                </a>
            </div>
        </div>
             
            </div>
            </div>
        </header>
  


  <!-- Left side column. contains the logo and sidebar -->
<nav class="nxl-navigation">
  <div class="navbar-wrapper">
      <div class="m-header">
          <a href="index.php" class="b-brand">
              <span style="font-size: 20px; color: var(--primary-color);"><b>Admin</b>LTE</span>
          </a>
      </div>

      <div class="navbar-content">
          <div class="nxl-navigation-header py-4 px-3">
              <div class="d-flex align-items-center">
                  <div class="avatar-image">
                      <img src="theme/dist/img/user2-160x160.jpg" class="img-fluid rounded-circle" alt="User Image" style="width: 45px;">
                  </div>
                  <div class="ms-3">
                      <p class="mb-0 fw-bold text-dark">Admin</p>
                      <div class="d-flex align-items-center">
                          <span class="avatar-status-active me-1"></span>
                          <small class="text-muted">Online</small>
                      </div>
                  </div>
              </div>
          </div>

          <div class="nxl-navigation-header px-3 mb-2">
              <form action="#" method="get">
                  <div class="input-group input-group-sm sidebar-search">
                      <span class="input-group-text bg-light border-0"><i class="feather-search fs-12"></i></span>
                      <input type="text" name="q" class="form-control bg-light border-0 ps-0" placeholder="Search...">
                  </div>
              </form>
          </div>

          <ul class="nxl-navbar">
              <li class="nxl-item nxl-caption">
                  <label>Navigation</label>
              </li>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="nxl-navbar">
        <li class="nxl-item nxl-caption">
            <label>MAIN NAVIGATION</label>
        </li>

        <li class="nxl-item">
            <a href="index.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-airplay"></i></span>
                <span class="nxl-mtext">Dashboard</span>
            </a>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-file-text"></i></span>
                <span class="nxl-mtext">Pages</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="pages.php">Add Page</a></li>
                <li class="nxl-item"><a class="nxl-link" href="list_page.php">List Page</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-image"></i></span>
                <span class="nxl-mtext">Slider</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="slider.php">Add Slider</a></li>
                <li class="nxl-item"><a class="nxl-link" href="list_slider.php">List Slider</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-menu"></i></span>
                <span class="nxl-mtext">Menu</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="menu.php">Add Menu</a></li>
            </ul>
        </li>

        <li class="nxl-item">
            <a href="site_course.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-book-open"></i></span>
                <span class="nxl-mtext">Course Category</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="courses.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-book"></i></span>
                <span class="nxl-mtext">Courses</span>
            </a>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-edit-3"></i></span>
                <span class="nxl-mtext">Exam Area</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="exam-area.php">Exam Section</a></li>
                <li class="nxl-item"><a class="nxl-link" href="student-exams.php">Student's Exams</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-map-pin"></i></span>
                <span class="nxl-mtext">Center</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
              <li class="nxl-item"><a class="nxl-link" href="edit_center.php">List Franchise</a></li>
              <li class="nxl-item"><a class="nxl-link" href="create_center.php">Create Center</a></li>
            </ul>
        </li>

        <li class="nxl-item">
            <a href="gallery_category.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-grid"></i></span>
                <span class="nxl-mtext">Gallery Category</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="gallery_image.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-image"></i></span>
                <span class="nxl-mtext">Image Gallery</span>
            </a>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-users"></i></span>
                <span class="nxl-mtext">Students</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="student_form.php">Add Student</a></li>
                <li class="nxl-item"><a class="nxl-link" href="all_students.php">Students List By Center</a></li>
                <li class="nxl-item"><a class="nxl-link" href="all_students_list.php">All Students</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-briefcase"></i></span>
                <span class="nxl-mtext">Placement & Staff</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="placed_stu.php">Add Placed Student</a></li>
                <li class="nxl-item"><a class="nxl-link" href="our_team.php">Add Team Member</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-printer"></i></span>
                <span class="nxl-mtext">Admit Card</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="create_admit_card.php">Generate Admit Card</a></li>
                <li class="nxl-item"><a class="nxl-link" href="get_admit_card.php">Show Admit Card</a></li>
            </ul>
        </li>
      
        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-award"></i></span>
                <span class="nxl-mtext">Students Certificates</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="create_certificate.php">Create Certificate</a></li>
                <li class="nxl-item"><a class="nxl-link" href="get_certificate.php">Get Certificate</a></li>
            </ul>
        </li>

        <li class="nxl-item">
            <a href="create_winner_certificate.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-star"></i></span>
                <span class="nxl-mtext">Winner Certificate</span>
            </a>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-book-open"></i></span>
                <span class="nxl-mtext">Study Material</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="upload_material.php">Upload Material</a></li>
                <li class="nxl-item"><a class="nxl-link" href="list_material.php">List Material</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-download-cloud"></i></span>
                <span class="nxl-mtext">Downloads</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="assignment.php">Upload Downloads</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-bell"></i></span>
                <span class="nxl-mtext">News</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="news.php">Upload News</a></li>
            </ul>
        </li>
     
        <li class="nxl-item">
            <a href="videos.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-video"></i></span>
                <span class="nxl-mtext">Videos</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="logos.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-award"></i></span>
                <span class="nxl-mtext">Our Certificates</span>
            </a>
        </li>

        <li class="nxl-item">
            <a href="contact_query.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-help-circle"></i></span>
                <span class="nxl-mtext">Contact Queries</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="manage_download.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-download"></i></span>
                <span class="nxl-mtext">Manage Download</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="site_manager.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-globe"></i></span>
                <span class="nxl-mtext">Site Manager</span>
            </a>
        </li>
        <li class="nxl-item">
            <a href="students_files.php" class="nxl-link">
                <span class="nxl-micon"><i class="feather-folder"></i></span>
                <span class="nxl-mtext">Student Download Files</span>
            </a>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-settings"></i></span>
                <span class="nxl-mtext">Settings</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item"><a class="nxl-link" href="setting_header.php">Header</a></li>
                <li class="nxl-item"><a class="nxl-link" href="middle_content.php">Middle</a></li>
                <li class="nxl-item"><a class="nxl-link" href="setting_footer.php">Footer</a></li>
                <li class="nxl-item"><a class="nxl-link" href="setting_footer_images.php">Footer Images</a></li>
                <li class="nxl-item"><a class="nxl-link" href="change_password.php">Change Password</a></li>
                <li class="nxl-item"><a class="nxl-link" href="logo_setting.php">Logo Setting</a></li>
                <li class="nxl-item"><a class="nxl-link" href="payment_system.php">Payment Settings</a></li>
                <li class="nxl-item"><a class="nxl-link" href="use_page_items.php">Use Page Items</a></li>
            </ul>
        </li>

        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <span class="nxl-micon"><i class="feather-plus-square"></i></span>
                <span class="nxl-mtext">Extra Settings</span>
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <?php    
                    $extra = ['contact_form','notices','helpline_numbers','history','schemes','student_corner','faculty_corner','covid_info','scholarship','international','governance','digital_initiatives'];
                    foreach($extra as $row){
                        echo '<li class="nxl-item"><a class="nxl-link" href="setting.php?page='.$row.'">'.ucwords(str_replace('_',' ',$row)).'</a></li>';
                    }
                ?>
            </ul>
        </li>
    </ul>
  </div>
</div>
</nav>

<main class="nxl-container">
    <div class="nxl-content">
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Dashboard</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                </ul>
            </div>
        </div>
        
        <div class="main-content">
            <?php
             /**
             * Universal Secure File Upload Function
             * Replaces: photo_upload, files_upload, image_upload
             * * @param string $fileKey The name of the input field (e.g., 'photo')
             * @param string $path    The subfolder inside ../uploads/
             * @return array          ['status' => 0/1, 'file_name' => '...', 'error' => '...']
             */
            function secure_upload($fileKey, $path) {
                $return = ['status' => 0, 'file_name' => '', 'error' => ''];

                // 1. Basic Error Check
                if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== 0) {
                    $errCode = $_FILES[$fileKey]['error'] ?? 'No file';
                    $return['error'] = '<div class="alert alert-danger">Upload Error (Code: '.$errCode.')</div>';
                    return $return;
                }

                $fileName = $_FILES[$fileKey]['name'];
                $fileTmp  = $_FILES[$fileKey]['tmp_name'];
                $fileSize = $_FILES[$fileKey]['size'];
                
                // 2. Define Strict Allowed Mappings
                $allowedConfig = [
                    'jpg'  => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png'  => 'image/png',
                    'gif'  => 'image/gif',
                    'pdf'  => 'application/pdf',
                    'doc'  => 'application/msword',
                    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'mp3'  => 'audio/mpeg',
                    'mp4'  => 'video/mp4'
                ];

                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // 3. Security Check: Extension Validation
                if (!array_key_exists($extension, $allowedConfig)) {
                    $return['error'] = '<div class="alert alert-danger">Invalid file extension.</div>';
                    return $return;
                }

                // 4. Security Check: MIME-Type Verification (Deep Inspection)
                // Never trust $_FILES["type"], it can be spoofed by hackers.
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $realMime = finfo_file($finfo, $fileTmp);
                finfo_close($finfo);

                if ($realMime !== $allowedConfig[$extension]) {
                    $return['error'] = '<div class="alert alert-danger">File content does not match its extension.</div>';
                    return $return;
                }

                // 5. Security Check: Prevent PHP Execution
                // If a hacker uploads "shell.php.jpg", we ensure it ends with our clean extension
                $cleanFileName = bin2hex(random_bytes(10)) . '_' . time() . '.' . $extension;

                // 6. Path Sanitization & Creation
                $uploadDir = '../uploads/' . filter_var($path, FILTER_SANITIZE_URL) . '/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $destination = $uploadDir . $cleanFileName;

                // 7. Final Move
                if (move_uploaded_file($fileTmp, $destination)) {
                    $return['status'] = 1;
                    $return['file_name'] = $cleanFileName;
                } else {
                    $return['error'] = '<div class="alert alert-danger">Failed to save file. Check permissions.</div>';
                }

                return $return;
            }
            ?>