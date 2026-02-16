<?php
include 'includes/header.php';

// 1. File Upload Logic (Student Files)
if(isset($_POST['submit']) && $_POST['submit'] == 'add'){
    $filename = '';
    
    // Use your secure upload function
    if(isset($_FILES['file']) && $_FILES['file']['name'] != ''){
        $upload = secure_upload('file', 'downloads');
        if($upload['status'] == 1){
            $filename = $upload['file_name'];
        }
    }
    
    $extra = $_POST['extra'] ?? '';
    $title = $_POST['title'] ?? '';
    $type = $_POST['type'] ?? '';
    $desc = $_POST['description'] ?? '';

    // Prepared Statement for insertion
    $stmt = $con->prepare("INSERT INTO `student_files` (`extra`, `title`, `type`, `description`, `file`) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $extra, $title, $type, $desc, $filename);
    
    if($stmt->execute()){
        echo '<script>alert("File Uploaded Successfully.");</script>';
    }
    $stmt->close();
}

// 2. Delete Logic (Secured against SQL Injection)
if(isset($_GET['action']) && $_GET['action'] == 'del'){
    $id = intval($_GET['id']); // Force ID to be an integer
    
    // First, find the file to delete it from the folder (optional but recommended)
    $find = $con->prepare("SELECT file FROM student_files WHERE id = ?");
    $find->bind_param("i", $id);
    $find->execute();
    $res = $find->get_result()->fetch_assoc();
    if($res && !empty($res['file'])) {
        @unlink("../uploads/downloads/".$res['file']);
    }

    $del = $con->prepare("DELETE FROM `student_files` WHERE `id` = ?");
    $del->bind_param("i", $id);
    $del->execute();
    
    $referer = $_SERVER['HTTP_REFERER'] ?? 'settings.php';
    echo '<script>alert("Deleted Successfully."); location.href="'.$referer.'";</script>';
    $del->close();
}

// 3. Links Logic (Preventing 'extract' vulnerability)
if(isset($_POST['type']) && !isset($_POST['submit'])){
    // NEVER use extract($_POST) on user data - it allows attackers to overwrite variables
    $type = $_POST['type'];
    $label = $_POST['label'] ?? '';
    $link = $_POST['link'] ?? '';

    $stmt = $con->prepare("INSERT INTO `links` (`type`, `label`, `link`) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $type, $label, $link);
    
    if($stmt->execute()){
        echo '<script>alert("Link Successfully saved");</script>';
    }
    $stmt->close();
}

// Sanitize the page parameter
$page = isset($_GET['page']) ? htmlspecialchars($_GET['page']) : 'default';
?>

<div class="content-wrapper">
    <div class="content-body p-4">
        
        <div class="page-header mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold text-dark mb-1">
                        <?= ucwords(str_replace('_', ' ', $page)) ?>
                    </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fs-12">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Settings</li>
                        </ol>
                    </nav>
                </div>
                <div class="header-action">
                    <span class="badge bg-soft-primary text-primary px-3 py-2">
                        <i class="feather-settings me-1"></i> Configuration Mode
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <?php 
                    $file_path = 'setting/'.$page.'.php';
                    if(file_exists($file_path)){
                        include $file_path;
                    } else {
                        echo '
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center p-5">
                                <i class="feather-alert-octagon text-danger display-4 mb-3"></i>
                                <h5>Setting Page Not Found</h5>
                                <p class="text-muted">The requested configuration file <code>'.$page.'.php</code> does not exist.</p>
                            </div>
                        </div>';
                    }
                ?>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // AJAX Delete Row Logic
    $('.deleteRow').click(function(){
        if(!confirm('Are you sure you want to delete this item?')) return false;
        
        var id = $(this).data('id');
        var table = $(this).data('table');
        var $btn = $(this);

        $.ajax({
            url:'Ajax.php',
            type:'post',
            dataType:'json',
            data:{id:id,table:table,status:'deleteRow'},
            success:function(res){
                alert(res);
                $('#row_'+id).fadeOut(400, function(){
                    $(this).remove();
                });
            }
        });
    });

    // Extra Settings AJAX (With CKEditor support)
    $('.extra_setting').submit(function(e){
        e.preventDefault();
        
        // Sync CKEditor data back to textarea
        if (window.CKEDITOR) {
            for (var instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }

        $.ajax({
            url:'Ajax.php',
            type:'post',
            dataType:'json',
            data:$(this).serialize(),
            beforeSend: function() {
                // You could add a Duralux loader here if needed
            },
            success:function(res){
                alert(res);
            }
        });
    });
</script>