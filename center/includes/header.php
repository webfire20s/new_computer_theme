<?
require_once 'config.php';
if(isset($_SESSION['center']['id']))
{
  //$get = $con->query("SELECT * FROM check_session where user_id = '".$_SESSION['center']['id']."' AND session_id = '".$_SESSION['center']['session_id']."'");
  //if(!($get->num_rows))
  //{
      
  }
else
  echo '<script>location.href="../center_login.php"</script>';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Center | Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/vendors/css/fontawesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="assets/vendors/css/feather.min.css">
  <!-- ../admin/theme style -->
  <link rel="stylesheet" href="assets/css/theme.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="assets/vendors/css/bsicon.min.css">
  <link rel="stylesheet" href="assets/vendors/css/animate.min.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="../admin/theme/bower_components/jvectormap/jquery-jvectormap.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="assets/vendors/css/datepicker.min.css">
  <link rel="stylesheet" href="assets/vendors/css/daterangepicker.min.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../admin/theme/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="assets/vendors/css/dataTables.bs5.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  
  

<!-- DataTables CSS & JS -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.3/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.3/dist/sweetalert2.all.min.js"></script>


</head>
<header class="nxl-header">
        <div class="header-wrapper">
            <div class="header-left d-flex align-items-center gap-4">
                <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                    <i class="feather-menu"></i>
                </a>
                <div class="nxl-navigation-toggle">
                    <a href="javascript:void(0);" id="menu-mini-button">
                        <i class="feather-align-left"></i>
                    </a>
                </div>
                <div class="header-balance">
                    <span class="badge bg-soft-primary text-primary p-2 px-3 fs-14 fw-bold">
                        Balance: ₹<?=wallet($_SESSION['center']['id']);?>
                    </span>
                </div>
            </div>
            <div class="header-right ms-auto">
                <div class="d-flex align-items-center">
              <!-- Messages: style can be found in dropdown.less-->
            
              <!-- User Account: style can be found in dropdown.less -->
                  <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" data-bs-toggle="dropdown" role="button" data-bs-auto-close="outside">
                        <img src="<?php echo $user_image_path ?? 'assets/images/avatar/1.png'; ?>" alt="user-image" class="img-fluid user-avtar me-0" />
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo $user_image_path ?? 'assets/images/avatar/1.png'; ?>" alt="user-image" class="img-fluid user-avtar" />
                                <div class="ms-3">
                                    <h6 class="text-dark mb-0"><?php echo $full_name ?? 'Guest User'; ?> <span class="badge bg-soft-success text-success ms-1">Pro</span></h6>
                                    <span class="text-muted fs-11 text-uppercase">Member since <?php echo $registration_date ?? 'N/A'; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="row g-0 text-center">
                            <div class="col-4 border-end border-bottom">
                                <a href="javascript:void(0);" class="d-block p-3">
                                    <span class="d-block text-dark fw-bold">100k+</span>
                                    <span class="fs-11 text-muted">Followers</span>
                                </a>
                            </div>
                            <div class="col-4 border-end border-bottom">
                                <a href="javascript:void(0);" class="d-block p-3">
                                    <span class="d-block text-dark fw-bold">120k$</span>
                                    <span class="fs-11 text-muted">Sales</span>
                                </a>
                            </div>
                            <div class="col-4 border-bottom">
                                <a href="javascript:void(0);" class="d-block p-3">
                                    <span class="d-block text-dark fw-bold">1250</span>
                                    <span class="fs-11 text-muted">Friends</span>
                                </a>
                            </div>
                        </div>
                        <a href="profile.php" class="dropdown-item">
                            <i class="feather-user"></i>
                            <span>Profile Details</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="dropdown-item">
                            <i class="feather-log-out"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                  </div>
              <!-- Control Sidebar Toggle Button -->
              <div class="dropdown-divider"></div>
                  <a href="logout.php" class="dropdown-item">
                      <i class="feather-log-out"></i>
                      <span>Logout</span>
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
                <img src="assets/images/logo-full.png" alt="" class="logo logo-lg" />
                <img src="assets/images/logo-abbr.png" alt="" class="logo logo-sm" />
            </a>
        </div>
        <div class="navbar-content">
            <ul class="nxl-navbar">
                <li class="nxl-item nxl-caption">
                    <label>MAIN NAVIGATION</label>
                </li>
                <li class="nxl-item active">
                    <a href="index.php" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-airplay"></i></span>
                        <span class="nxl-mtext">Dashboard</span>
                    </a>
                </li>
        
        <!--<li class="">-->
        <!--  <a href="id_card.php">-->
        <!--    <i class="fa fa-dashboard"></i> <span>Generate Id card</span>-->
        <!--    </a>-->
        <!--</li>-->
     
        
       
               
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
                        <span class="nxl-mtext">Students</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="student_form.php">Student Form</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="all_students.php">All Students</a></li>
                    </ul>
                </li>
        <!-- OLD CODE
        <li class="treeview">-->
        <!-- <a href="#">-->
        <!--    <i class="fa fa-gear"></i>-->
        <!--    <span>Id Card</span>-->
        <!--    <span class="pull-right-container">-->
        <!--      <i class="fa fa-angle-left pull-right"></i>-->
        <!--    </span>-->
        <!-- </a>-->
        <!--  <ul class="treeview-menu">-->
           <!--<li><a href="create_id_card.php"><i class="fa fa-circle-o"></i> <span>Generate Id Card</span></a></li>-->
        <!--   <li><a href="get_id_card.php"><i class="fa fa-circle-o"></i> <span>Get Id Card</span></a></li>-->
            <!--<li><a href="all_students_failed.php"><i class="fa fa-circle-o"></i> <span>Student List Payment Failed</span></a></li>-->
        <!--  </ul>-->
        <!--</li>-->
        <!--<li class="treeview">-->
        <!--    <a href="#">-->
        <!--        <i class="fa fa-gear"></i>-->
        <!--        <span>Fee Card</span>-->
        <!--        <span class="pull-right-container">-->
        <!--            <i class="fa fa-angle-left pull-right"></i>-->
        <!--        </span>-->
        <!--    </a>-->
        <!--    <ul class="treeview-menu">-->
        <!--        <li><a href="get_fee_card.php"><i class="fa fa-circle-o"></i><span>Get Fee Card</span></a></li>-->
        <!--    </ul>-->
        <!--</li> OLD CODE-->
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
                        <span class="nxl-micon"><i class="feather-file-text"></i></span>
                        <span class="nxl-mtext">Result</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="create_result.php">Create Result</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="get_result.php">Get Result</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-award"></i></span>
                        <span class="nxl-mtext">Students Certificates</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="get_certificate.php">Get Certificate</a></li>
                    </ul>
                </li>        <!--OLD CODE
        <li class="treeview">-->
        <!-- <a href="#">-->
        <!--    <i class="fa fa-gear"></i>-->
        <!--    <span>Typing Certificates</span>-->
        <!--    <span class="pull-right-container">-->
        <!--      <i class="fa fa-angle-left pull-right"></i>-->
        <!--    </span>-->
        <!-- </a>-->
        <!--  <ul class="treeview-menu">-->
        <!--    <li><a href="create_typing_certificate.php"><i class="fa fa-circle-o"></i> Create Certificate</a></li>-->
        <!--    <li><a href="get_typing_certificate.php"><i class="fa fa-circle-o"></i> Get Certificate</a></li>-->
            
        <!--  </ul>-->
          
        
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-file-check"></i></span>
                        <span class="nxl-mtext">Center Certificates</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="get_center_certificate.php">Get Certificate</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-book-open"></i></span>
                        <span class="nxl-mtext">Study</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="download_material.php">Download Study Material</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="download_course.php">Course Details</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="download_software.php">Download Software</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="download_video.php">Video Training</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-edit-3"></i></span>
                        <span class="nxl-mtext">Assignment</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="assignment.php">List Assignments</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-folder"></i></span>
                        <span class="nxl-mtext">All Document</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="all_certificates.php">Download All Document</a></li>
                    </ul>
                </li>        <!--OLD CODE
        <li class="treeview">-->
        <!--    <a href="#">-->
        <!--        <i class="fa fa-gear"></i>-->
        <!--        <span>Get all Documents</span>-->
        <!--        <span class="pull-right-container">-->
        <!--            <i class="fa fa-angle-left pull-right"></i>-->
        <!--        </span>-->
        <!--    </a>-->
        <!--    <ul class="treeview-menu">-->
        <!--        <li><a href="get_all_document.php"><i class="fa fa-circle-o"></i>Download all document</a></li>-->
        <!--    </ul>-->
        <!--</li>-->
                <li class="nxl-item">
                  <a href="show_notification.php" class="nxl-link">
                      <span class="nxl-micon"><i class="feather-mail"></i></span>
                      <span class="nxl-mtext">All Notifications</span>
                  </a>
              </li>
              <li class="nxl-item">
                  <a href="change_password.php" class="nxl-link">
                      <span class="nxl-micon"><i class="feather-settings"></i></span>
                      <span class="nxl-mtext">Setting</span>
                  </a>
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
          
  <?
function photo_upload($file,$path)
{
  $allowedExts = array("gif","jpeg","jpg","png","pdf");
  $temp = explode(".",$_FILES[$file]["name"]);
  $extension = end($temp);
  $return = array();
  if((($_FILES[$file]["type"] == "image/gif")
  ||($_FILES[$file]["type"] == "image/jpeg")
  ||($_FILES[$file]["type"] == "image/jpg")
  ||($_FILES[$file]["type"] == "image/pjpeg")
  ||($_FILES[$file]["type"] == "image/x-png")
  ||($_FILES[$file]["type"] == "image/png")
  ||($_FILES[$file]["type"] == 'application/pdf'))
  && in_array($extension, $allowedExts))
  {
    if($_FILES[$file]["error"]>0)
    {
      echo '<div class="alert alert-danger">Return Code: '.$_FILES[$file]["error"].'</div>';
    }
    else
    {
      $_FILESName = $temp[0].".".$temp[1];
      $temp[0] = rand(0,3000);

      if(file_exists("../uploads/".$path.'/'.$_FILES[$file]["name"]))
      {
        $return['error'] = '<div class="alert alert-danger">'.$_FILES[$file]["name"].'Already Exists</div>';
      }
      else
      {
        $newfilename = time().end(explode('..',$_FILES[$file]["name"]));
        $aa = 'product__'.$newfilename;
        $a = '../uploads/'.$path.'/'.$aa;
        $photo_address = '../uploads/';
        $z = move_uploaded_file($_FILES[$file]["tmp_name"], $a);
        $return['file_name'] = $aa;
        $return['status'] = 1;
      }
    }
  }
  else
  {
    $return['status'] = 0;
  }
  return $return;
}
?>