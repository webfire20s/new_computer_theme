<?php
require_once 'includes/header.php';

// Check if the form was submitted
if (isset($_POST['status']) && $_POST['status'] == 'add_slider') {
    
    /**
     * Use your central secure function.
     * Arguments: 
     * 1. 'file' -> The name of the input field in your HTML <input type="file" name="file">
     * 2. 'sliders' -> The subfolder inside ../uploads/ where you want this saved
     */
    $upload = secure_upload('file', 'sliders'); 

    if ($upload['status'] == 1) {
        // The file is safe and moved. Now save the data to the DB.
        $image_name = $upload['file_name'];
        $content = $_POST['content'] ?? '';
        $type = $_POST['type'] ?? '';

        // Prepared Statement to prevent SQL Injection
        $stmt = $con->prepare("INSERT INTO `sliders` (`image`, `content`, `type`) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $image_name, $content, $type);
        
        if ($stmt->execute()) {
            echo '<script>alert("Slider Successfully Uploaded."); location.href="slider.php";</script>';
        } else {
            // Log database errors silently for admins, don't show to users
            error_log("Database Error: " . $con->error);
            echo '<div class="alert alert-danger">Error: Could not save to database.</div>';
        }
        $stmt->close();
    } else {
        // If the upload function failed, it returns an 'error' message
        $errorMessage = strip_tags($upload['error']);
        echo '<script>alert("Upload Failed: ' . $errorMessage . '");</script>';
    }
}
?>
<div class="row">
    <div class="col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title text-center w-100">Add Secondary Slider</h5>
            </div>
            <div class="card-body">
                <div id="Alert" style="z-index: 99999"></div>
                
                <form action="" method="post" novalidate="novalidate" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="secondary">
                    <input type="hidden" name="status" value="add_slider">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Slider Image</label>
                        <input name="file" type="file" class="form-control" required="">
                        <small class="text-muted">Recommended size: 1920x600px</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Slider Content</label>
                        <textarea class="form-control ckeditor" name="content" placeholder="Enter Slider Content" required=""></textarea>
                    </div>
                    
                    <div class="text-start">
                        <button type="submit" class="btn btn-primary">
                            <i class="feather-plus me-2"></i>Add Secondary
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stretch stretch-full">
            <div class="card-header">
                <h5 class="card-title text-center w-100">Add Primary Slider</h5>
            </div>
            <div class="card-body">
                <div id="Alert" style="z-index: 99999"></div>
                
                <form action="" method="post" novalidate="novalidate" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="main">
                    <input type="hidden" name="status" value="add_slider">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Slider Image</label>
                        <input name="file" type="file" class="form-control" required="">
                        <small class="text-muted">High resolution images preferred</small>
                    </div>
                    
                    <div class="mb-4" style="display:none;">
                        <label class="form-label fw-bold">Slider Content</label>
                        <textarea class="form-control ckeditor" name="content" placeholder="Enter Slider Content"></textarea>
                    </div>
                    
                    <div class="text-start">
                        <button type="submit" class="btn btn-info text-white">
                            <i class="feather-plus me-2"></i>Add Primary
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>                            
<?
include 'includes/footer.php';
?>
