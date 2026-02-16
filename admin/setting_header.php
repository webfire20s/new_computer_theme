<?php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status']) && $_POST['status'] == 'extra_setting') {
    $webTitle = isset($_POST['web_title']) ? $_POST['web_title'] : 'Website';
    $metaTitle = isset($_POST['meta_title']) ? $_POST['meta_title'] : '';
    $metaDescription = isset($_POST['meta_description']) ? $_POST['meta_description'] : '';
    $metaKeywords = isset($_POST['meta_keywords']) ? $_POST['meta_keywords'] : '';
    $metaAuthor = isset($_POST['meta_author']) ? $_POST['meta_author'] : '';
    $metaOgTitle = isset($_POST['meta_og_title']) ? $_POST['meta_og_title'] : '';
    $metaOgDescription = isset($_POST['meta_og_description']) ? $_POST['meta_og_description'] : '';

    $query = "INSERT INTO `links` (`type`, `label`, `link`) VALUES ('$type', '$label', '$link')";

    if ($con->query($query)) {
        echo '<script>alert("Successfully saved");</script>';
    } else {
        echo '<script>alert("Error: ' . $con->error . '");</script>';
    }
}
?>




<?php


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['status']) && $_POST['status'] == 'metaform') {
        // Handle SEO Settings Form
        $webTitle = isset($_POST['web_title']) ? $_POST['web_title'] : 'Website';
        $metaTitle = isset($_POST['meta_title']) ? $_POST['meta_title'] : '';
        $metaDescription = isset($_POST['meta_description']) ? $_POST['meta_description'] : '';
        $metaKeywords = isset($_POST['meta_keywords']) ? $_POST['meta_keywords'] : '';
        $metaAuthor = isset($_POST['meta_author']) ? $_POST['meta_author'] : '';
        $metaOgTitle = isset($_POST['meta_og_title']) ? $_POST['meta_og_title'] : '';
        $metaOgDescription = isset($_POST['meta_og_description']) ? $_POST['meta_og_description'] : '';

        $seoQuery = "UPDATE `seo_settings` SET 
                     `web_title` = '$webTitle',
                     `meta_title` = '$metaTitle',
                     `meta_description` = '$metaDescription',
                     `meta_keywords` = '$metaKeywords',
                     `meta_author` = '$metaAuthor',
                     `meta_og_title` = '$metaOgTitle',
                     `meta_og_description` = '$metaOgDescription'
                     WHERE id = 1";
        if ($con->query($seoQuery)) {
            echo '<script>alert("SEO Settings Successfully Saved");</script>';
        } else {
            echo '<script>alert("Error: ' . $con->error . '");</script>';
        }
    } elseif (isset($_POST['status']) && $_POST['status'] == 'social_links') {
        // Handle Social Links Form
        $headerMobile = isset($_POST['header_mobile']) ? $_POST['header_mobile'] : '';
        $headerEmail = isset($_POST['header_email']) ? $_POST['header_email'] : '';
        $headerFacebook = isset($_POST['header_facebook']) ? $_POST['header_facebook'] : '';
        $headerTwitter = isset($_POST['header_twitter']) ? $_POST['header_twitter'] : '';
        $headerInstagram = isset($_POST['header_instagram']) ? $_POST['header_instagram'] : '';
        $headerLinkedin = isset($_POST['header_linkedin']) ? $_POST['header_linkedin'] : '';
        $headerYoutube = isset($_POST['header_youtube']) ? $_POST['header_youtube'] : '';
        $header_address = isset($_POST['header_address']) ? $_POST['header_address'] : '';

        $socialLinksQuery ="UPDATE `social_links` SET 
                             `header_mobile` = '$headerMobile',
                             `header_email` = '$headerEmail',
                             `header_facebook` = '$headerFacebook',
                             `header_twitter` = '$headerTwitter',
                             `header_instagram` = '$headerInstagram',
                             `header_linkedin` = '$headerLinkedin',
                             `header_youtube` = '$headerYoutube',
                             `header_address` = '$header_address'
                             WHERE id = 1";
        try{
            if ($con->query($socialLinksQuery)) {
                echo '<script>alert("Social Links Successfully Saved");</script>';
            } else {
                echo '<script>alert("Error: ' . $con->error . '");</script>';
            }
        } catch (Exception $e) {
            var_dump($e->getMessage());exit;
        }
    }
}
?>


       <?php
// Fetch SEO settings from the database
$seoSettings = $con->query("SELECT * FROM seo_settings")->fetch_assoc();

// Define default values in case settings are not found
$webTitle = isset($seoSettings['web_title']) ? $seoSettings['web_title'] : 'Website';
$metaTitle = isset($seoSettings['meta_title']) ? $seoSettings['meta_title'] : '';
$metaDescription = isset($seoSettings['meta_description']) ? $seoSettings['meta_description'] : '';
$metaKeywords = isset($seoSettings['meta_keywords']) ? $seoSettings['meta_keywords'] : '';
$metaAuthor = isset($seoSettings['meta_author']) ? $seoSettings['meta_author'] : '';
$metaOgTitle = isset($seoSettings['meta_og_title']) ? $seoSettings['meta_og_title'] : '';
$metaOgDescription = isset($seoSettings['meta_og_description']) ? $seoSettings['meta_og_description'] : '';
?> 
<?php
// Fetch existing social links from the database
$socialLinks = $con->query("SELECT * FROM social_links")->fetch_assoc();

// Define default values in case links are not found
$headerMobile = isset($socialLinks['header_mobile']) ? $socialLinks['header_mobile'] : '';
$headerEmail = isset($socialLinks['header_email']) ? $socialLinks['header_email'] : '';
$headerFacebook = isset($socialLinks['header_facebook']) ? $socialLinks['header_facebook'] : '';
$headerTwitter = isset($socialLinks['header_twitter']) ? $socialLinks['header_twitter'] : '';
$headerInstagram = isset($socialLinks['header_instagram']) ? $socialLinks['header_instagram'] : '';
$headerLinkedin = isset($socialLinks['header_linkedin']) ? $socialLinks['header_linkedin'] : '';
$headerYoutube = isset($socialLinks['header_youtube']) ? $socialLinks['header_youtube'] : '';
$headerAddress = isset($socialLinks['header_address']) ? $socialLinks['header_address'] : '';
?>
<div class="content-wrapper">
    <div class="content-body p-4">

        <div class="page-header mb-4">
            <h3 class="fw-bold text-dark mb-1">General Settings</h3>
            <p class="text-muted fs-12 mb-0">Manage your website's SEO metadata and contact information.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <form class="metaform" action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="status" value="metaform">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 text-primary">
                                <i class="feather-search me-2"></i>SEO Configuration
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Site Title</label>
                                <input type="text" name="web_title" class="form-control shadow-none" value="<?=$webTitle?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control shadow-none" value="<?=$metaTitle?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Description</label>
                                <textarea name="meta_description" class="form-control shadow-none" rows="3"><?=$metaDescription?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control shadow-none" value="<?=$metaKeywords?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Author</label>
                                <input type="text" name="meta_author" class="form-control shadow-none" value="<?=$metaAuthor?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Og Title</label>
                                <input type="text" name="meta_og_title" class="form-control shadow-none" value="<?=$metaOgTitle?>">
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-bold">Meta Og Description</label>
                                <textarea name="meta_og_description" class="form-control shadow-none" rows="3"><?=$metaOgDescription?></textarea>
                            </div>
                        </div>
                        <div class="card-footer bg-white py-3">
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="feather-save me-1"></i> Save SEO Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-md-6">
                <form class="social_links" action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="status" value="social_links">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 text-success">
                                <i class="feather-phone me-2"></i>Header & Contact Info
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Mobile Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-soft border-end-0"><i class="feather-phone-call text-success fs-13"></i></span>
                                    <input type="text" min="1" name="header_mobile" class="form-control shadow-none" value="<?=$headerMobile?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-soft border-end-0"><i class="feather-mail text-success fs-13"></i></span>
                                    <input type="email" name="header_email" class="form-control shadow-none" value="<?=$headerEmail?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Office Address</label>
                                <textarea name="header_address" class="form-control shadow-none" rows="4"><?=$headerAddress?></textarea>
                            </div>

                            <div style="display:none">
                                <input type="hidden" name="header_facebook" value="<?=$headerFacebook?>">
                                <input type="hidden" name="header_twitter" value="<?=$headerTwitter?>">
                                <input type="hidden" name="header_instagram" value="<?=$headerInstagram?>">
                                <input type="hidden" name="header_linkedin" value="<?=$headerLinkedin?>">
                                <input type="hidden" name="header_youtube" value="<?=$headerYoutube?>">
                            </div>
                        </div>
                        <div class="card-footer bg-white py-3">
                            <button type="submit" class="btn btn-success text-white shadow-sm px-4">
                                <i class="feather-save me-1"></i> Save Contact Info
                            </button>
                        </div>
                    </div>
                </form>
            </div>
                
 



<?php
if (($_POST['submit'] ?? '') == 'update_course') {
    $courseFile = photo_upload('course', 'index_course');
    $authorFile = photo_upload('author', 'index_course');

    if ($courseFile && $authorFile) {
      $con->query("INSERT INTO `index_course` ( `course_image`, `author_image`, `course_name`, `course_detail`) 
      VALUES ('".$courseFile['file_name']."','".$authorFile['file_name']."','".$_POST['course_name']."','".$_POST['detail']."')");


        echo '<script>alert("File Update Successfully.");window.location.href="setting_header.php"</script>';
    } else {
        echo '<script>alert("Error in file Uploading.");window.location.href="setting_header.php"</script>';
    }
}

if (($_GET['action'] ?? '') == 'del') {
    $id = $_GET['id'];
    $con->query("DELETE FROM `index_course` WHERE `id` = '".$id."' ");
    echo '<script>alert("Deleted Successfully.");window.location.href="setting_header.php"</script>';
}
?>


<?php
if (($_POST['submit'] ?? '') == 'update') {
    $id = 1;//$_POST['intro_id'];
    $file = photo_upload('image', 'intro');
    // echo '<pre>';
    // print_r($file);
    // exit;
    $sql = "UPDATE intro SET ";
    
    if(!empty($_FILES['image']['name'])){
        $sql .= " image = '".$file['file_name']."', ";
    }
    
    $sql .= "heading = '".$_POST['heading']."' , `description` = '".mysqli_real_escape_string($con,$_POST['description'])."', `btn_link` = '".$_POST['btn_link']."' WHERE `id` = '".$id."'";
    // exit($sql);
    $con->query($sql);
    // echo '<pre>';
    // print_r($con);
    // exit;
    
    //if ($con->query("UPDATE `intro` SET `heading` = '".$_POST['heading']."', `image` = '".$file['file_name']."', `description` = '".$_POST['description']."', `btn_link` = '".$_POST['btn_link']."' WHERE `id` = '".$id."'")) {
    //   mysqli_query($con,$sql);
        echo '<script>alert("File Update Successfully.");window.location.href="setting_header.php"</script>';
    // } else {
    //     echo '<script>alert("Error in file Uploading: ' . $con->error . '");</script>';
    //     echo '<script>window.location.href="setting_header.php"</script>';
    // }

    // if ($file) {
    //     $res = $con->query("UPDATE `intro` SET `heading` = '".$_POST['heading']."', `image` = '".$file['file_name']."', `description` = '".$_POST['description']."', `btn_link` = '".$_POST['btn_link']."' WHERE `id` = '".$id."'");
    //     var_dump($res);
    //     exit;
    //     echo '<script>alert("File Update Successfully.");window.location.href="setting_header.php"</script>';
    // } else {
    //     echo '<script>alert("Error in file Uploading.");window.location.href="setting_header.php"</script>';
    // }
}


if (($_GET['action'] ?? '') == 'del') {
    $id = $_GET['id'];
    $con->query("DELETE FROM `intro` WHERE `id` = '".$id."' ");
    echo '<script>alert("Deleted Successfully.");window.location.href="setting_header.php"</script>';
}

$intro = "select * from `intro`";
$result =  $con->query($intro);
$r = $result->fetch_assoc();
?>
            <div class="col-md-12 mt-4">
                <div class="row g-4">
                    <div class="col-xl-6">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white py-3 border-bottom">
                                    <h5 class="card-title mb-0 text-primary">
                                        <i class="feather-home me-2"></i>Welcome Intro
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Heading</label>
                                        <input type="text" name="heading" class="form-control shadow-none" value="<?=$r['heading']?>" placeholder="Enter Welcome Heading">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Intro Image</label>
                                        <input type="file" name="image" class="form-control shadow-none mb-3">
                                        <div class="bg-light p-2 rounded border text-center">
                                            <label class="d-block mb-2 text-muted fs-11 text-uppercase fw-bold">Current Preview</label>
                                            <img src="../uploads/intro/<?=$r['image']?>" class="img-fluid rounded shadow-sm" style="max-height: 150px; object-fit: cover;">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Description</label>
                                        <textarea name="description" class="form-control shadow-none" rows="4" placeholder="Enter detailed introduction..."><?=$r['description']?></textarea>
                                    </div>
                                    
                                    <div class="mb-0">
                                        <label class="form-label fw-bold">Button Link</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="feather-link fs-13"></i></span>
                                            <input type="text" name="btn_link" value="<?=$r['btn_link']?>" class="form-control shadow-none" placeholder="https://example.com">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white py-3">
                                    <button type="submit" name="submit" value="update" class="btn btn-primary shadow-sm px-4">
                                        <i class="feather-refresh-cw me-1"></i> Update Intro
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-xl-6">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="type" value="<?=$type?>">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white py-3 border-bottom">
                                    <h5 class="card-title mb-0 text-info">
                                        <i class="feather-book me-2"></i>Our Course Featured
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Course Image</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="feather-image text-muted"></i></span>
                                                <input type="file" name="course" class="form-control shadow-none">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Author Image</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white"><i class="feather-user text-muted"></i></span>
                                                <input type="file" name="author" class="form-control shadow-none">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Course Name</label>
                                            <input type="text" name="course_name" class="form-control shadow-none" placeholder="Enter Course Name">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Course Detail</label>
                                            <textarea name="detail" class="form-control shadow-none" rows="5" placeholder="Enter Course details and highlights"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white py-3 text-end">
                                    <button type="submit" name="submit" value="update_course" class="btn btn-info text-white shadow-sm px-4">
                                        <i class="feather-save me-1"></i> Save Course
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>      
                </div>
            </div>
        </div>
    </div>
</div>



<?php
// Fetch the courses
$courses = $con->query("SELECT * FROM index_course");
?>

<div class="col-md-12 mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 text-dark">
                        <i class="feather-grid me-2 text-primary"></i>Our Courses Featured List
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fs-11 text-uppercase fw-bold ps-4">Course Image</th>
                                    <th class="fs-11 text-uppercase fw-bold">Author Image</th>
                                    <th class="fs-11 text-uppercase fw-bold">Course Name</th>
                                    <th class="fs-11 text-uppercase fw-bold">Course Detail</th>
                                    <th class="fs-11 text-uppercase fw-bold text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Loop through the courses
                                while ($course = $courses->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="avatar-image">
                                            <img src="../uploads/index_course/<?=$course['course_image']; ?>" alt="Course" class="rounded shadow-sm border" width="80" style="height: 50px; object-fit: cover;">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="avatar-image">
                                            <img src="../uploads/index_course/<?=$course['author_image']; ?>" alt="Author" class="rounded-circle shadow-sm border" width="45" height="45" style="object-fit: cover;">
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark d-block"><?= htmlspecialchars($course['course_name']); ?></span>
                                    </td>
                                    <td>
                                        <small class="text-muted d-block" style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?=$course['course_detail']; ?>
                                        </small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="setting_header.php?action=del&id=<?=$course['id']; ?>" 
                                           class="btn btn-icon btn-soft-danger btn-sm" 
                                           onclick="return confirm('Are you sure you want to delete this course preview?')">
                                            <i class="feather-trash-2"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top py-3">
                    <p class="mb-0 text-muted fs-11">Showing all featured courses appearing on the homepage intro section.</p>
                </div>
            </div>
        </div>
    </div>
</div>

    
        
        <!--<div class="col-md-6">-->
        <!--    <form action="" method="POST" enctype="multipart/form-data">-->
        <!--        <input type="hidden" name="type" value="<?=$type?>">-->
        <!--        <div class="box box-primary">-->
        <!--            <div class="box-header">-->
        <!--                <strong>Our Course</strong>-->
        <!--            </div>-->
        <!--            <div class="box-body">-->
                       
        <!--                        <div class="form-group">-->
                            
        <!--                            <label>Course Image</label>-->
        <!--                            <input type="file" name="course" class="form-control" >-->
        <!--                        </div>-->
        <!--                         <div class="form-group">-->
                            
        <!--                            <label>Author Image</label>-->
        <!--                            <input type="file" name="author" class="form-control" >-->
        <!--                        </div>-->
                                
        <!--                        <div class="form-group">-->
        <!--                            <label>Course Name</label>-->
        <!--                            <input type="text" name="course_name" class="form-control" placeholder=" Enter Course Name">-->
        <!--                        </div>-->
        <!--                         <div class="form-group">-->
        <!--                            <label>Course Detail</label>-->
        <!--                            <input type="text" name="detail" class="form-control" placeholder=" Enter Course Detail">-->
        <!--                        </div>-->
                               
        <!--                    </div>-->
        <!--                     <div class="box-footer">-->
        <!--                <button type="submit" name="submit" value="update_course" class="btn btn-success"><i class="fa fa-save"></i> Update</button>-->

        <!--            </div>-->
        <!--                </div>-->
        <!--            </div>-->
                   
        <!--        </div>-->
        <!--    </form>-->
            
        <!--</div>-->


<?
    include 'includes/footer.php';
?>