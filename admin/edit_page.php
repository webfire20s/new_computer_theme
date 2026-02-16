<?php
require_once 'includes/header.php';

// 1. Get and Sanitize the ID immediately
$page_id = isset($_GET['page_id']) ? intval($_GET['page_id']) : 0;

if ($page_id === 0) {
    echo '<script>alert("Invalid Page ID."); location.href="list_page.php";</script>';
    exit;
}

// Handle Page Content Update
if (isset($_POST['status']) && $_POST['status'] == 'edit_page') {
    $page_name = $_POST['page_name'] ?? '';
    $content = $_POST['content'] ?? '';
    $redirect = $_POST['redirect'] ?? '0';
    $link = $_POST['link'] ?? '';

    // Prepared Statement for security
    $stmt = $con->prepare("UPDATE `his_page` SET `redirect` = ?, `link` = ?, `page_name` = ?, `content` = ? WHERE `id` = ?");
    $stmt->bind_param("ssssi", $redirect, $link, $page_name, $content, $page_id);
    
    if ($stmt->execute()) {
        echo '<script>alert("Page Updated successfully."); location.href="list_page.php";</script>';
    } else {
        echo '<script>alert("Error updating page.");</script>';
    }
    $stmt->close();
}

// Handle Page Header Image Update
if (isset($_POST['status']) && $_POST['status'] == 'header_page') {
    // Use your central secure upload function
    $upload = secure_upload('page_header', 'pages'); 
    
    if ($upload['status'] == 1) {
        $image_name = $upload['file_name'];
        
        $stmt = $con->prepare("UPDATE `his_page` SET `page_header` = ? WHERE `id` = ?");
        $stmt->bind_param("si", $image_name, $page_id);
        
        if ($stmt->execute()) {
            echo '<script>alert("Page Header Updated."); location.href="list_page.php";</script>';
        } else {
            echo '<script>alert("Database error.");</script>';
        }
        $stmt->close();
    } else {
        $error = strip_tags($upload['error']);
        echo '<script>alert("'.$error.'"); location.href="list_page.php";</script>';
    }
}

// 2. Securely fetch existing data to populate the form
$stmt = $con->prepare("SELECT * FROM his_page WHERE id = ?");
$stmt->bind_param("i", $page_id);
$stmt->execute();
$get = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$get) {
    echo '<script>alert("Page not found."); location.href="list_page.php";</script>';
    exit;
}
?>
 
    <!-- Main content -->
<div class="row">
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title text-center w-100">Edit Page</h5>
            </div>
            <div class="card-body">
                <form action="" method="post" novalidate="novalidate" class="AddPage">
                    <input type="hidden" name="status" value="edit_page">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Page Name</label>
                        <input name="page_name" type="text" class="form-control" placeholder="Enter Page Name" required="" value="<?=$get['page_name']?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">Link</label>
                            <input name="link" type="text" class="form-control" placeholder="Enter Link" required="" value="<?=$get['link']?>">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold d-block">Redirect</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="redirect" value="1" id="yes" <?=$get['redirect']?'checked':'';?>>
                                    <label class="form-check-label" for="yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="redirect" value="0" id="no" <?=$get['redirect']?'':'checked';?>>
                                    <label class="form-check-label" for="no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Page Content</label>
                        <textarea class="form-control ckeditor" name="content" placeholder="Enter Page Content"><?=$get['content']?></textarea>
                    </div>
                    
                    <div class="text-start">
                        <button type="submit" class="btn btn-primary">
                            <i class="feather-save me-2"></i>Update Page Details
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title">Page Header</h5>
            </div>
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data" id="headerForm">
                    <input type="hidden" name="status" value="header_page">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Header Image</label>
                        <input type="file" name="page_header" class="form-control" id="headerImageInput" onchange="previewImage()">
                        <div class="mt-3 p-2 border rounded bg-light text-center">
                            <img style="max-width:100%; height:auto; max-height:200px; border-radius: 4px;" src="../uploads/pages/<?=$get['page_header']?>" id="headerImagePreview" alt="Header Preview">
                        </div>
                    </div>
                    
                    <button class="btn btn-info text-white" type="submit">
                        <i class="feather-upload me-2"></i>Update Header Image
                    </button>
                </form>
            </div>
        </div>
    </div>
    </div>
<script>
    function previewImage() {
        var input = document.getElementById('headerImageInput');
        var preview = document.getElementById('headerImagePreview');
        
        var reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
</script>
<?
include 'includes/footer.php';
?>